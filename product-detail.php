<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$productSlug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$product = null;
if (!empty($productSlug)) {
    $product = getProductBySlug($productSlug);
}
if (!$product && $productId > 0) {
    $product = getProductById($productId);
}
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Ürün Bulunamadı (404)';
    $pageDesc = 'Aradığınız ürün katalogda bulunamadı veya adresi değişmiş olabilir.';
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
    ?>
    <main class="page-not-found">
        <div class="container">
            <div class="not-found-card">
                <span class="not-found-badge">Hata 404</span>
                <h1 class="not-found-title">Ürün Bulunamadı</h1>
                <p class="not-found-desc">
                    İncelemek istediğiniz ürün kataloğumuzda yer almamaktadır veya adresi değişmiş olabilir.
                    Dilerseniz tüm ürünlerimize göz atabilir veya WhatsApp üzerinden doğrudan danışabilirsiniz.
                </p>
                <div class="not-found-actions">
                    <a href="products.php" class="btn btn-primary">
                        <span>Tüm Kataloğu İncele</span>
                    </a>
                    <a href="<?= e(buildWhatsAppLink()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                        <span>WhatsApp'tan Yazın</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$flashMsg = null;
if (isset($_SESSION['flash_msg'])) {
    $flashMsg = $_SESSION['flash_msg'];
    unset($_SESSION['flash_msg']);
}

$formErrors = [];
$requestedTab = $_GET['tab'] ?? 'specs';
$allowedTabs = ['specs'];
if (SHOW_REVIEWS) $allowedTabs[] = 'reviews';
if (SHOW_PRODUCT_QA) $allowedTabs[] = 'qa';
$activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'specs';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (SHOW_REVIEWS || SHOW_PRODUCT_QA)) {
    $action = $_POST['action'] ?? '';
    $postedToken = $_POST['csrf_token'] ?? '';
    
    if (empty($postedToken) || !hash_equals($_SESSION['csrf_token'] ?? '', $postedToken)) {
        $formErrors[] = 'Güvenlik doğrulaması (CSRF) başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    } else {
        $db = getDB();
        if ($action === 'add_review' && SHOW_REVIEWS) {
            $activeTab = 'reviews';
            $name = trim($_POST['user_name'] ?? '');
            $rating = (int)($_POST['rating'] ?? 5);
            $comment = trim($_POST['comment'] ?? '');
            
            if (empty($name) || mb_strlen($name, 'UTF-8') < 2) {
                $formErrors[] = 'Lütfen adınızı ve soyadınızı belirtiniz.';
            }
            if ($rating < 1 || $rating > 5) {
                $rating = 5;
            }
            if (empty($comment) || mb_strlen($comment, 'UTF-8') < 5) {
                $formErrors[] = 'Lütfen en az 5 karakterden oluşan bir değerlendirme yazınız.';
            }
            
            $imagePath = null;
            if (isset($_FILES['review_image']) && $_FILES['review_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['review_image'];
                if ($file['error'] === UPLOAD_ERR_OK) {
                    if ($file['size'] > 5 * 1024 * 1024) {
                        $formErrors[] = 'Yüklenen görsel en fazla 5 MB olabilir.';
                    } else {
                        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
                        if (!in_array($ext, $allowedExts, true)) {
                            $formErrors[] = 'Yalnızca JPG, PNG veya WEBP formatında görsel yükleyebilirsiniz.';
                        } else {
                            $check = @getimagesize($file['tmp_name']);
                            if ($check === false) {
                                $formErrors[] = 'Geçersiz görsel dosyası tespit edildi.';
                            } else {
                                $filename = 'rev_' . (int)$product['id'] . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                                $targetDir = BASE_DIR . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'reviews';
                                if (!is_dir($targetDir)) {
                                    mkdir($targetDir, 0755, true);
                                }
                                $dest = $targetDir . DIRECTORY_SEPARATOR . $filename;
                                if (move_uploaded_file($file['tmp_name'], $dest)) {
                                    $imagePath = 'uploads/reviews/' . $filename;
                                }
                            }
                        }
                    }
                } else {
                    $formErrors[] = 'Görsel yüklenirken bir hata oluştu.';
                }
            }
            
            if (empty($formErrors) && $db) {
                $stmt = $db->prepare("INSERT INTO `product_reviews` (`product_id`, `user_name`, `rating`, `comment`, `image_path`, `is_approved`) VALUES (?, ?, ?, ?, ?, 1)");
                $stmt->execute([(int)$product['id'], $name, $rating, $comment, $imagePath]);
                $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Değerlendirmeniz başarıyla kaydedildi. Deneyiminizi paylaştığınız için teşekkür ederiz!'];
                header('Location: product-detail.php?id=' . (int)$product['id'] . '&tab=reviews#tab-reviews');
                exit;
            }
        } elseif ($action === 'add_question' && SHOW_PRODUCT_QA) {
            $activeTab = 'qa';
            $name = trim($_POST['user_name'] ?? '');
            $question = trim($_POST['question'] ?? '');
            
            if (empty($name) || mb_strlen($name, 'UTF-8') < 2) {
                $formErrors[] = 'Lütfen adınızı ve soyadınızı belirtiniz.';
            }
            if (empty($question) || mb_strlen($question, 'UTF-8') < 5) {
                $formErrors[] = 'Lütfen en az 5 karakterden oluşan bir soru yazınız.';
            }
            
            if (empty($formErrors) && $db) {
                $stmt = $db->prepare("INSERT INTO `product_questions` (`product_id`, `user_name`, `question`, `is_approved`) VALUES (?, ?, ?, 1)");
                $stmt->execute([(int)$product['id'], $name, $question]);
                $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Sorunuz başarıyla iletildi. En kısa sürede yanıtlanacaktır!'];
                header('Location: product-detail.php?id=' . (int)$product['id'] . '&tab=qa#tab-qa');
                exit;
            }
        }
    }
}

$reviews = SHOW_REVIEWS ? getProductReviews((int)$product['id']) : [];
$reviewStats = (SHOW_REVIEWS || SHOW_RATINGS) ? getProductReviewStats((int)$product['id']) : ['total' => 0, 'avg_rating' => 0.0];
$questions = SHOW_PRODUCT_QA ? getProductQuestions((int)$product['id']) : [];

$detailRatingScore = 0.0;
$detailReviewCount = 0;
if (SHOW_RATINGS) {
    $detailRatingScore = (float)($reviewStats['avg_rating'] ?? 0.0);
    $detailReviewCount = (int)($reviewStats['total'] ?? 0);
}

$relatedProducts = getRelatedProducts((int)$product['category_id'], (int)$product['id'], 4);
$canonicalUrl = BASE_URL . '/product-detail.php?id=' . (int)$product['id'];

$needsLightbox = true;
$pageTitle = $product['name'];
$pageDesc = !empty($product['summary']) ? e($product['summary']) : e($product['name'] . ' — ' . ($product['category_name'] ?? SITE_NAME));
$ogImage = asset($product['image']);
$mainImgAttrs = getProductResponsiveImgAttrs((string)$product['image'], '(max-width: 768px) 94vw, 520px');
$mainImgFullUrl = asset((string)$product['image']);
$lcpImagePreload = [
    'src' => $mainImgFullUrl,
    'srcset' => $mainImgAttrs['srcset'],
    'sizes' => $mainImgAttrs['sizes'],
];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<script type="application/ld+json">
<?php
$ldSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'image' => asset($product['image']),
    'description' => !empty($product['summary']) ? $product['summary'] : $product['name'],
];
if (SHOW_PRICES && $product['price'] !== null && (float)$product['price'] > 0) {
    $ldSchema['offers'] = [
        '@type' => 'Offer',
        'priceCurrency' => 'TRY',
        'price' => (string)$product['price'],
        'availability' => 'https://schema.org/InStock',
        'url' => $canonicalUrl,
    ];
}
echo json_encode($ldSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
</script>

<main id="mainContent" class="page-product-detail">
    <section class="section-detail-main">
        <div class="container">
            <div class="detail-layout">
                <div class="detail-gallery-col">
                    <div class="detail-gallery-card">
                        <div class="gallery-main-frame">
                            <?php if (SHOW_PRODUCT_BADGES && !empty($product['tag'])): ?>
                                <?php $tagType = $product['tag_type'] ?? 'best-seller'; ?>
                                <div class="gallery-badge-wrap">
                                    <div class="sticker-badge sticker-<?= e($tagType) ?>">
                                        <span class="sticker-text"><?= e($product['tag']) ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="<?= e($mainImgFullUrl) ?>" class="glightbox gallery-main-link" data-gallery="product-gallery" id="galleryLightboxLink" aria-label="Fotoğrafı Büyüt">
                                <img src="<?= e($mainImgFullUrl) ?>"<?= $mainImgAttrs['srcset'] !== '' ? ' srcset="' . e($mainImgAttrs['srcset']) . '" sizes="' . e($mainImgAttrs['sizes']) . '"' : '' ?> alt="<?= e($product['name']) ?>" id="galleryMainImg" class="gallery-main-img" width="500" height="500" fetchpriority="high" decoding="async">
                                <span class="gallery-zoom-hint" aria-hidden="true">
                                    <?= uiIcon('zoom-in') ?>
                                </span>
                            </a>
                        </div>
                        <?php if (count($product['gallery_images']) > 1): ?>
                            <div class="gallery-thumbs-row" id="galleryThumbs">
                                <?php foreach ($product['gallery_images'] as $idx => $img): ?>
                                    <button type="button" 
                                            class="gallery-thumb-btn <?= $idx === 0 ? 'is-active' : '' ?>" 
                                            data-img-src="<?= asset($img) ?>"
                                            aria-label="Ürün fotoğrafı <?= $idx + 1 ?>">
                                        <img src="<?= asset(getProductThumbRelPath((string)$img)) ?>" alt="Önizleme <?= $idx + 1 ?>" width="72" height="72" loading="lazy" decoding="async">
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <div style="display: none;" aria-hidden="true">
                            <?php foreach ($product['gallery_images'] as $idx => $gImg): ?>
                                <?php if ($idx > 0): ?>
                                    <a href="<?= asset($gImg) ?>" class="glightbox" data-gallery="product-gallery" aria-label="<?= e($product['name']) ?> - Görsel <?= $idx + 1 ?>"></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="detail-info-col">
                    <div class="detail-info-card">
                        <span class="detail-category-tag"><?= e($product['category_name']) ?></span>
                        <h1 class="detail-title"><?= e($product['name']) ?></h1>

                        <?php if (SHOW_RATINGS && $detailReviewCount > 0): ?>
                        <div class="detail-rating-row">
                            <span class="detail-rating-score"><?= number_format($detailRatingScore, 1) ?></span>
                            <div class="detail-rating-stars" aria-label="<?= number_format($detailRatingScore, 1) ?> / 5">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <?php if ($detailRatingScore >= $s): ?>
                                        <span class="star-filled">★</span>
                                    <?php elseif ($detailRatingScore >= ($s - 0.5)): ?>
                                        <span class="star-half">★</span>
                                    <?php else: ?>
                                        <span class="star-empty">★</span>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <span class="detail-rating-sep" aria-hidden="true">&middot;</span>
                            <a href="#tab-reviews" class="detail-rating-link" title="Değerlendirmelere git">
                                <?= $detailReviewCount ?> Değerlendirme
                            </a>
                            <span class="detail-rating-camera" title="Fotoğraflı Değerlendirmeler" aria-hidden="true">📷</span>
                        </div>
                        <?php endif; ?>

                        <?php if (SHOW_PRICES): $priceDisplay = formatPrice($product['price']); if (!empty($priceDisplay)): ?>
                        <div class="detail-price-box">
                            <span class="detail-price-main"><?= $priceDisplay ?></span>
                        </div>
                        <?php endif; endif; ?>
                        <div class="detail-stock-row">
                            <span class="stock-indicator"></span>
                            <span class="stock-status-text"><strong><?= e($product['stock_status']) ?></strong></span>
                        </div>

                        <?php if (!empty($product['summary'])): ?>
                        <p class="detail-summary-text">
                            <?= e($product['summary']) ?>
                        </p>
                        <?php endif; ?>

                        <div class="detail-whatsapp-action-card">
                            <h2 class="detail-wa-card-title">WhatsApp ile Bilgi Alma</h2>
                            <p class="detail-wa-card-desc">
                                Bu ürünümüz hakkında detaylı bilgi ve stok durumunu öğrenmek için WhatsApp üzerinden doğrudan bize yazabilirsiniz.
                            </p>

                            <a href="<?= e(buildWhatsAppLink($product['name'])) ?>" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="btn btn-whatsapp btn-block detail-wa-btn">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/>
                                </svg>
                                <span>WhatsApp'tan Bilgi Al</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="detail-specs-section">
                <?php if ($flashMsg): ?>
                    <div class="detail-flash-alert alert-<?= e($flashMsg['type'] ?? 'success') ?>" id="detailFlashAlert">
                        <span><?= e($flashMsg['text']) ?></span>
                        <button type="button" class="alert-dismiss-btn" aria-label="Kapat" onclick="this.parentElement.remove()">&times;</button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($formErrors)): ?>
                    <div class="detail-flash-alert alert-error">
                        <ul style="margin: 0; padding-left: 18px;">
                            <?php foreach ($formErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="detail-tabs-wrapper">
                    <div class="detail-tabs-header" role="tablist">
                        <button type="button" class="detail-tab-nav-btn <?= $activeTab === 'specs' ? 'is-active' : '' ?>" data-tab-target="tab-specs" role="tab" aria-selected="<?= $activeTab === 'specs' ? 'true' : 'false' ?>">
                            <?= uiIcon('list') ?>
                            <span>Ürün Özellikleri</span>
                        </button>
                        <?php if (SHOW_REVIEWS): ?>
                        <button type="button" class="detail-tab-nav-btn <?= $activeTab === 'reviews' ? 'is-active' : '' ?>" data-tab-target="tab-reviews" role="tab" aria-selected="<?= $activeTab === 'reviews' ? 'true' : 'false' ?>">
                            <?= uiIcon('star') ?>
                            <span>Değerlendirmeler (<?= (int)$reviewStats['total'] ?>)</span>
                        </button>
                        <?php endif; ?>
                        <?php if (SHOW_PRODUCT_QA): ?>
                        <button type="button" class="detail-tab-nav-btn <?= $activeTab === 'qa' ? 'is-active' : '' ?>" data-tab-target="tab-qa" role="tab" aria-selected="<?= $activeTab === 'qa' ? 'true' : 'false' ?>">
                            <?= uiIcon('help-circle') ?>
                            <span>Soru &amp; Cevap (<?= count($questions) ?>)</span>
                        </button>
                        <?php endif; ?>
                    </div>

                    <div class="detail-tab-content-area">
                        <div class="detail-tab-pane <?= $activeTab === 'specs' ? 'is-active' : '' ?>" id="tab-specs" role="tabpanel">
                            <div class="product-specs-card">
                                <?php if (!empty($product['description'])): ?>
                                    <div class="specs-intro-section">
                                        <h3 class="specs-card-title">
                                            <?= uiIcon('info', 'specs-title-icon') ?>
                                            <span>Ürün Açıklaması ve Detayları</span>
                                        </h3>
                                        <p class="specs-intro-text"><?= nl2br(e($product['description'])) ?></p>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($product['features'])): ?>
                                <div class="specs-features-section">
                                    <h3 class="specs-card-title">
                                        <?= uiIcon('check-circle', 'specs-title-icon') ?>
                                        <span>Öne Çıkan Ürün Özellikleri</span>
                                    </h3>
                                    <div class="specs-features-grid">
                                        <?php foreach ($product['features'] as $key => $val): ?>
                                            <div class="specs-feature-item">
                                                <span class="specs-feature-icon" aria-hidden="true">
                                                    <?= uiIcon('check', '', 'width: 15px; height: 15px;') ?>
                                                </span>
                                                <div class="specs-feature-content">
                                                    <?php if (!is_numeric($key)): ?>
                                                        <strong class="specs-feature-label"><?= e($key) ?>:</strong>
                                                    <?php endif; ?>
                                                    <span class="specs-feature-text"><?= e($val) ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php elseif (empty($product['description'])): ?>
                                <div class="specs-intro-section" style="border-bottom: none; padding-bottom: 0;">
                                    <h3 class="specs-card-title">
                                        <?= uiIcon('info', 'specs-title-icon') ?>
                                        <span>Ürün Bilgilendirmesi</span>
                                    </h3>
                                    <p class="specs-intro-text">
                                        <strong><?= e($product['name']) ?></strong> hakkında güncel stok bilgisi ve kullanım detayları için WhatsApp hattımız üzerinden doğrudan bilgi alabilirsiniz.
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (SHOW_REVIEWS): ?>
                        <div class="detail-tab-pane <?= $activeTab === 'reviews' ? 'is-active' : '' ?>" id="tab-reviews" role="tabpanel">
                            <div class="reviews-tab-wrap">
                                <div class="reviews-summary-bar">
                                    <div class="reviews-rating-overall">
                                        <div class="overall-score"><?= $reviewStats['total'] > 0 ? number_format($reviewStats['avg_rating'], 1, ',', '.') : '0.0' ?></div>
                                        <div class="overall-stars-wrap">
                                            <div class="overall-stars">
                                                <?php
                                                $score = round($reviewStats['avg_rating']);
                                                for ($s = 1; $s <= 5; $s++):
                                                ?>
                                                    <span class="star-icon <?= $s <= $score ? 'is-filled' : '' ?>">★</span>
                                                <?php endfor; ?>
                                            </div>
                                            <div class="overall-count"><?= (int)$reviewStats['total'] ?> Değerlendirme</div>
                                        </div>
                                    </div>
                                    <div class="reviews-cta-wrap">
                                        <a href="#degerlendirme-formu" class="btn btn-primary btn-sm">Değerlendirme Yap</a>
                                    </div>
                                </div>

                                <?php if (empty($reviews)): ?>
                                    <div class="empty-notice-card">
                                        <p class="empty-notice-text">Henüz bu ürün için değerlendirme yapılmamış. Deneyiminizi ilk paylaşan siz olun!</p>
                                    </div>
                                <?php else: ?>
                                    <div class="reviews-list">
                                        <?php foreach ($reviews as $rev): ?>
                                            <div class="review-item-card">
                                                <div class="review-item-head">
                                                    <div>
                                                        <div class="review-author"><?= e($rev['user_name']) ?></div>
                                                        <div class="review-stars">
                                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                                <span class="star-icon <?= $s <= (int)$rev['rating'] ? 'is-filled' : '' ?>">★</span>
                                                            <?php endfor; ?>
                                                        </div>
                                                    </div>
                                                    <div class="review-date"><?= date('d.m.Y', strtotime($rev['created_at'])) ?></div>
                                                </div>
                                                <div class="review-body">
                                                    <?= nl2br(e($rev['comment'])) ?>
                                                </div>
                                                <?php if (!empty($rev['image_path'])): ?>
                                                    <div class="review-photo-wrap">
                                                        <a href="<?= asset($rev['image_path']) ?>" class="glightbox" data-gallery="review-photos-<?= (int)$rev['id'] ?>" aria-label="Müşteri Fotoğrafı">
                                                            <img src="<?= asset($rev['image_path']) ?>" alt="Müşteri Fotoğrafı" class="review-photo-thumb" loading="lazy">
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="review-form-box" id="degerlendirme-formu">
                                    <h3 class="form-section-title">Ürünü Değerlendirin</h3>
                                    <form action="product-detail.php?id=<?= (int)$product['id'] ?>" method="POST" enctype="multipart/form-data" class="actual-review-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
                                        <input type="hidden" name="action" value="add_review">
                                        
                                        <div class="form-row-dual">
                                            <div class="form-group">
                                                <label for="rev_user_name" class="form-label">Adınız Soyadınız <span class="req-star">*</span></label>
                                                <input type="text" name="user_name" id="rev_user_name" class="form-input" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="rev_rating" class="form-label">Puanınız <span class="req-star">*</span></label>
                                                <select name="rating" id="rev_rating" class="form-select" required>
                                                    <option value="5">★★★★★</option>
                                                    <option value="4">★★★★☆</option>
                                                    <option value="3">★★★☆☆</option>
                                                    <option value="2">★★☆☆☆</option>
                                                    <option value="1">★☆☆☆☆</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group form-message-group">
                                            <label for="rev_comment" class="form-label">Değerlendirmeniz <span class="req-star">*</span></label>
                                            <textarea name="comment" id="rev_comment" rows="4" class="form-textarea" required></textarea>
                                        </div>

                                        <div class="form-group form-file-group">
                                            <label for="rev_image" class="form-label">
                                                <span>Fotoğraf Ekle</span>
                                                <span class="form-label-sub">(İsteğe bağlı &bull; JPG, PNG veya WEBP, maks 5 MB)</span>
                                            </label>
                                            <div class="custom-file-upload-box">
                                                <input type="file" name="review_image" id="rev_image" accept="image/jpeg,image/png,image/webp" class="form-file-input">
                                            </div>
                                        </div>

                                        <div class="form-action-row">
                                            <button type="submit" class="btn btn-primary form-submit-btn">Gönder</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (SHOW_PRODUCT_QA): ?>
                        <div class="detail-tab-pane <?= $activeTab === 'qa' ? 'is-active' : '' ?>" id="tab-qa" role="tabpanel">
                            <div class="qa-tab-wrap">
                                <div class="qa-header-bar">
                                    <div class="qa-header-title">Ürün Hakkında Sorular</div>
                                    <a href="#soru-formu" class="btn btn-primary btn-sm">Soru Sor</a>
                                </div>

                                <?php if (empty($questions)): ?>
                                    <div class="empty-notice-card">
                                        <p class="empty-notice-text">Henüz bu ürünle ilgili soru sorulmamış. Merak ettiğiniz bir detayı ilk siz sorun!</p>
                                    </div>
                                <?php else: ?>
                                    <div class="qa-list">
                                        <?php foreach ($questions as $q): ?>
                                            <div class="qa-item-card">
                                                <div class="qa-question-row">
                                                    <span class="qa-badge-q">Soru</span>
                                                    <div class="qa-content-box">
                                                        <div class="qa-text"><?= nl2br(e($q['question'])) ?></div>
                                                        <div class="qa-meta"><?= e($q['user_name']) ?> &bull; <?= date('d.m.Y', strtotime($q['created_at'])) ?></div>
                                                    </div>
                                                </div>
                                                <?php if (!empty($q['answer'])): ?>
                                                    <div class="qa-answer-row">
                                                        <span class="qa-badge-a">Cevap</span>
                                                        <div class="qa-content-box">
                                                            <div class="qa-text"><?= nl2br(e($q['answer'])) ?></div>
                                                            <div class="qa-meta">Sinemle Pratik Yaşam<?= !empty($q['answered_at']) ? ' &bull; ' . date('d.m.Y', strtotime($q['answered_at'])) : '' ?></div>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="qa-pending-row">
                                                        <span>Bu soru satıcı tarafından henüz yanıtlanmadı, inceleniyor.</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="qa-form-box" id="soru-formu">
                                    <h3 class="form-section-title">Ürün Hakkında Soru Sorun</h3>
                                    <form action="product-detail.php?id=<?= (int)$product['id'] ?>" method="POST" class="actual-qa-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
                                        <input type="hidden" name="action" value="add_question">

                                        <div class="form-group form-message-group">
                                            <label for="qa_user_name" class="form-label">Adınız Soyadınız <span class="req-star">*</span></label>
                                            <input type="text" name="user_name" id="qa_user_name" class="form-input" required>
                                        </div>

                                        <div class="form-group form-message-group">
                                            <label for="qa_question" class="form-label">Sorunuz <span class="req-star">*</span></label>
                                            <textarea name="question" id="qa_question" rows="3" class="form-textarea" required></textarea>
                                        </div>

                                        <div class="form-action-row">
                                            <button type="submit" class="btn btn-primary form-submit-btn">Gönder</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php if (!empty($relatedProducts)): ?>
        <section class="section-wrap">
            <div class="container">
                <div class="section-header-row">
                    <div class="section-title-wrap">
                        <h2 class="section-title">Benzer Ürünler</h2>
                    </div>
                    <a href="products.php?kategori=<?= e($product['category_slug'] ?: slugify($product['category_name'])) ?>" class="section-more-link">
                        <span>Tümünü Gör</span>
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </a>
                </div>

                <div class="product-grid">
                    <?php foreach ($relatedProducts as $rel): ?>
                        <?= renderProductCard($rel) ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

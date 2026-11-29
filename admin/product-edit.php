<?php
require_once __DIR__ . '/auth_check.php';

$id = (int)($_GET['id'] ?? 0);
$allProducts = getAllProductsAdmin();
$categories = getCatalogCategories();
$product = null;

if ($id > 0) {
    foreach ($allProducts as $p) {
        if ((int)$p['id'] === $id) {
            $product = $p;
            break;
        }
    }
}

$isEditing = ($product !== null);
$adminTitle = $isEditing ? 'Ürün Düzenle: ' . $product['name'] : 'Yeni Ürün Ekle';
$message = '';
$error = '';

$availableImages = [];
$productImageFiles = glob(BASE_DIR . '/uploads/products/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
sort($productImageFiles);
foreach ($productImageFiles as $imgFile) {
    $fname = basename($imgFile);
    $relPath = 'uploads/products/' . $fname;
    $label = ucwords(str_replace(['-', '_'], ' ', pathinfo($fname, PATHINFO_FILENAME)));
    $availableImages[$relPath] = $label;
}
if (empty($availableImages)) {
    $availableImages['assets/images/logo.jpg'] = 'Varsayılan Logo Görseli';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $price = (float)str_replace(',', '.', trim($_POST['price'] ?? '0'));
    $sourcePrice = (float)str_replace(',', '.', trim($_POST['source_price'] ?? '0'));
    $categoryId = (int)($_POST['category_id'] ?? 1);
    $stockStatus = trim($_POST['stock_status'] ?? 'in_stock');
    $summary = trim($_POST['summary'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sourceUrl = trim($_POST['source_url'] ?? '');
    $customImageUrl = trim($_POST['custom_image_url'] ?? '');
    $selectedImage = trim($_POST['image_url'] ?? '');
    
    $imageUrl = $customImageUrl !== '' ? $customImageUrl : $selectedImage;
    if (empty($imageUrl)) {
        $imageUrl = 'assets/images/logo.jpg';
    }

    if (!hash_equals(CSRF_TOKEN, $token)) {
        $error = 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    } else {
        if (!empty($_FILES['image_upload']['name']) && $_FILES['image_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['image_upload'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = 'Görsel yüklenirken bir hata oluştu.';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $error = 'Yüklenen görsel en fazla 5 MB olabilir.';
            } else {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                if (!in_array($ext, $allowed, true) || @getimagesize($file['tmp_name']) === false) {
                    $error = 'Yalnızca geçerli JPG, PNG veya WEBP görseller yükleyebilirsiniz.';
                } else {
                    $uploadDir = BASE_DIR . '/uploads/products/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $webpRel = convertUploadedProductImageToWebp($file['tmp_name'], slugify($name), $uploadDir);
                    if ($webpRel !== null) {
                        $imageUrl = $webpRel;
                    } else {
                        $filename = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                            $imageUrl = 'uploads/products/' . $filename;
                        } else {
                            $error = 'Görsel sunucuya kaydedilemedi.';
                        }
                    }
                }
            }
        }

        $categoryName = 'Genel';
        foreach ($categories as $cat) {
            if ((int)$cat['id'] === $categoryId) {
                $categoryName = $cat['name'];
                break;
            }
        }

        if ($error !== '') {
        } elseif ($name === '') {
            $error = 'Lütfen geçerli bir ürün adı giriniz.';
        } else {
            $slug = trim($_POST['slug'] ?? '');
            if ($slug === '') {
                $slug = slugify($name);
            }

            $productData = [
                'id' => $isEditing ? (int)$product['id'] : 0,
                'category_id' => $categoryId,
                'category_name' => $categoryName,
                'name' => $name,
                'slug' => $slug,
                'price' => $price > 0 ? $price : null,
                'source_price' => $sourcePrice > 0 ? $sourcePrice : null,
                'source_url' => $sourceUrl !== '' ? $sourceUrl : null,
                'image_url' => $imageUrl,
                'stock_status' => $stockStatus,
                'summary' => $summary,
                'description' => $description,
                'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
                'is_best_seller' => !empty($_POST['is_best_seller']) ? 1 : 0,
                'is_active' => !empty($_POST['is_active']) ? 1 : 0,
                'is_draft' => !empty($_POST['is_draft']) ? 1 : 0,
            ];

            $savedId = saveProductToStorage($productData);
            if ($savedId > 0) {
                header('Location: products.php?saved=1');
                exit;
            } else {
                $error = 'Ürün kaydedilirken bir hata oluştu.';
            }
        }
    }
}

require_once __DIR__ . '/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title"><?= $isEditing ? 'Ürün Düzenle' : 'Yeni Ürün Ekle' ?></h1>
        <p class="admin-page-sub">
            <?= $isEditing ? 'ID #' . (int)$product['id'] . ' nolu ürünü düzenliyorsunuz.' : 'Kataloğa yeni bir ev ve yaşam ürünü ekleyin.' ?>
        </p>
    </div>
    <div>
        <a href="products.php" class="admin-action-btn" style="min-height:40px;padding:8px 14px;">&larr; Ürün Listesine Dön</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="admin-alert-error">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="admin-card">
    <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
    <div class="admin-form-layout">
        <div>
            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-main);">Ürün Adı *</label>
                <input type="text" name="name" required value="<?= e($product['name'] ?? '') ?>" placeholder="Örn: 360° Dönebilen 2 Katlı Baharatlık" class="admin-field-ctrl" style="font-size:0.95rem;">
            </div>

            <div class="admin-form-row-2" style="margin-bottom:18px;">
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-main);">Kategori *</label>
                    <select name="category_id" class="admin-field-ctrl">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= ($isEditing && (int)($product['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-main);">URL Bağlantısı (Slug)</label>
                    <input type="text" name="slug" value="<?= e($product['slug'] ?? '') ?>" placeholder="Otomatik oluşturulur" class="admin-field-ctrl" style="font-size:0.85rem;">
                </div>
            </div>

            <div class="admin-form-row-2" style="margin-bottom:18px;">
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-brand);">Satış Fiyatı (₺) <span style="font-weight:400;color:var(--color-text-muted);">(Opsiyonel)</span></label>
                    <input type="number" step="0.01" name="price" value="<?= e(isset($product['price']) && $product['price'] !== null && (float)$product['price'] > 0 ? (string)$product['price'] : '') ?>" placeholder="Boş bırakılabilir (Örn: 449.00)" class="admin-field-ctrl" style="border-color:var(--color-brand);font-size:1.1rem;font-weight:700;color:var(--color-brand);">
                </div>
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-muted);">Kaynak / Piyasa Fiyatı (₺)</label>
                    <input type="number" step="0.01" name="source_price" value="<?= e($product['source_price'] ?? '') ?>" placeholder="Örn: 499.00" class="admin-field-ctrl" style="font-size:0.95rem;">
                </div>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-main);">Kısa Açıklama (Özet)</label>
                <textarea name="summary" rows="3" placeholder="Ürün kartında veya WhatsApp mesajında kullanılacak kısa tanıtım..." class="admin-field-ctrl" style="font-size:0.85rem;"><?= e($product['summary'] ?? '') ?></textarea>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-main);">Detaylı Açıklama</label>
                <textarea name="description" rows="6" placeholder="Ürün detay sayfasında görüntülenecek detaylı açıklama metni..." class="admin-field-ctrl" style="font-size:0.85rem;"><?= e($product['description'] ?? '') ?></textarea>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:6px;color:var(--color-text-main);">Kaynak Ürün Bağlantısı (URL)</label>
                <input type="url" name="source_url" value="<?= e($product['source_url'] ?? '') ?>" placeholder="https://..." class="admin-field-ctrl" style="font-size:0.85rem;">
            </div>
        </div>

        <div>
            <div style="background:#faf9f6;border:1px solid #e5e0d8;padding:18px;border-radius:var(--radius-sm);margin-bottom:20px;">
                <h3 style="font-size:0.9rem;font-weight:700;margin-bottom:14px;color:var(--color-text-main);">Yayın ve Durum</h3>
                
                <label style="display:flex;align-items:center;gap:10px;font-size:0.875rem;min-height:34px;margin-bottom:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$isEditing || !empty($product['is_active'])) ? 'checked' : '' ?> style="width:18px;height:18px;">
                    <span><strong>Sitede Yayında</strong> (Aktif)</span>
                </label>

                <label style="display:flex;align-items:center;gap:10px;font-size:0.875rem;min-height:34px;margin-bottom:8px;cursor:pointer;">
                    <input type="checkbox" name="is_draft" value="1" <?= (!empty($product['is_draft'])) ? 'checked' : '' ?> style="width:18px;height:18px;">
                    <span style="color:#b45309;"><strong>Taslak Olarak Beklet</strong> (Fiyat onayı bekliyor)</span>
                </label>

                <label style="display:flex;align-items:center;gap:10px;font-size:0.875rem;min-height:34px;margin-bottom:8px;cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= (!empty($product['is_featured'])) ? 'checked' : '' ?> style="width:18px;height:18px;">
                    <span>Öne Çıkan Ürünler Listesinde Göster</span>
                </label>

                <label style="display:flex;align-items:center;gap:10px;font-size:0.875rem;min-height:34px;margin-bottom:14px;cursor:pointer;">
                    <input type="checkbox" name="is_best_seller" value="1" <?= (!empty($product['is_best_seller'])) ? 'checked' : '' ?> style="width:18px;height:18px;">
                    <span>Çok Satan Rozeti Ekle</span>
                </label>

                <div style="margin-top:14px;">
                    <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Stok Durumu</label>
                    <select name="stock_status" class="admin-field-ctrl" style="padding:8px 10px;font-size:0.85rem;">
                        <option value="in_stock" <?= ($product['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>Stokta Var</option>
                        <option value="limited" <?= ($product['stock_status'] ?? '') === 'limited' ? 'selected' : '' ?>>Tükenmek Üzere</option>
                        <option value="out_of_stock" <?= ($product['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Stokta Yok</option>
                    </select>
                </div>
            </div>

            <div style="background:#faf9f6;border:1px solid #e5e0d8;padding:18px;border-radius:var(--radius-sm);margin-bottom:20px;">
                <h3 style="font-size:0.9rem;font-weight:700;margin-bottom:14px;color:var(--color-text-main);">Ürün Görseli</h3>
                
                <?php $currentImg = $product['image_url'] ?? 'assets/images/logo.jpg'; ?>
                <div style="text-align:center;margin-bottom:14px;background:#ffffff;padding:12px;border:1px solid #e5e0d8;border-radius:var(--radius-sm);">
                    <img src="../<?= e(ltrim($currentImg, '/')) ?>" alt="" style="max-height:140px;max-width:100%;object-fit:contain;margin-inline:auto;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Hazır Görsellerden Seç</label>
                    <select name="image_url" class="admin-field-ctrl" style="padding:8px 10px;font-size:0.85rem;">
                        <?php foreach ($availableImages as $path => $label): ?>
                            <option value="<?= e($path) ?>" <?= ($currentImg === $path) ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Veya Görsel Yükle</label>
                    <input type="file" name="image_upload" accept="image/*" style="width:100%;font-size:0.85rem;padding:6px 0;">
                </div>

                <div>
                    <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Veya Özel Görsel Yolu</label>
                    <input type="text" name="custom_image_url" value="<?= (!array_key_exists($currentImg, $availableImages) && $isEditing) ? e($currentImg) : '' ?>" placeholder="assets/images/..." class="admin-field-ctrl" style="padding:8px 10px;font-size:0.85rem;">
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;">
                <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;font-size:0.95rem;font-weight:600;min-height:44px;">
                    <?= $isEditing ? 'Değişiklikleri Kaydet' : 'Ürünü Kataloğa Ekle' ?>
                </button>
                <a href="products.php" class="btn btn-outline" style="width:100%;text-align:center;padding:10px;font-size:0.85rem;min-height:42px;">İptal</a>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>


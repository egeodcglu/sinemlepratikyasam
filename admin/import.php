<?php
require_once __DIR__ . '/auth_check.php';
$adminTitle = 'Taslak Ürün İçe Aktarma & Fiyat Onayı';
$categories = getCatalogCategories();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';

    if (!hash_equals(CSRF_TOKEN, $token)) {
        $error = 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    } elseif ($action === 'create_draft') {
        $name = trim($_POST['name'] ?? '');
        $sourcePrice = (float)str_replace(',', '.', trim($_POST['source_price'] ?? '0'));
        $salePrice = (float)str_replace(',', '.', trim($_POST['sale_price'] ?? '0'));
        $sourceUrl = trim($_POST['source_url'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 1);
        $summary = trim($_POST['summary'] ?? '');
        $imageUrl = trim($_POST['image_url'] ?? 'assets/images/logo.jpg');
        if ($imageUrl === '') {
            $imageUrl = 'assets/images/logo.jpg';
        }
        $publishDirectly = !empty($_POST['publish_directly']);

        if ($name === '') {
            $error = 'Lütfen ürün adını belirtiniz.';
        } elseif ($salePrice <= 0 && $publishDirectly) {
            $error = 'Ürünü doğrudan yayına almak için kesin satış fiyatı girmelisiniz.';
        } else {
            $categoryName = 'Genel';
            foreach ($categories as $cat) {
                if ((int)$cat['id'] === $categoryId) {
                    $categoryName = $cat['name'];
                    break;
                }
            }

            $productData = [
                'id' => 0,
                'category_id' => $categoryId,
                'category_name' => $categoryName,
                'name' => $name,
                'slug' => slugify($name),
                'price' => $salePrice > 0 ? $salePrice : ($sourcePrice > 0 ? $sourcePrice : 349.00),
                'source_price' => $sourcePrice > 0 ? $sourcePrice : null,
                'source_url' => $sourceUrl !== '' ? $sourceUrl : null,
                'image_url' => $imageUrl,
                'stock_status' => 'in_stock',
                'summary' => $summary,
                'description' => $summary,
                'is_featured' => 0,
                'is_best_seller' => 0,
                'is_active' => $publishDirectly ? 1 : 0,
                'is_draft' => $publishDirectly ? 0 : 1,
            ];

            $savedId = saveProductToStorage($productData);
            if ($savedId > 0) {
                $message = $publishDirectly 
                    ? 'Ürün onaylanarak doğrudan kataloğa eklendi ve yayına alındı.' 
                    : 'Ürün taslak olarak kaydedildi. Fiyat ve detay kontrolünden sonra tek tıkla yayına alabilirsiniz.';
            } else {
                $error = 'Ürün taslağı kaydedilirken hata oluştu.';
            }
        }
    } elseif ($action === 'approve_draft') {
        $id = (int)($_POST['id'] ?? 0);
        $finalPrice = (float)str_replace(',', '.', trim($_POST['final_price'] ?? '0'));
        $products = getAllProductsAdmin();
        $target = null;
        foreach ($products as $p) {
            if ((int)$p['id'] === $id) {
                $target = $p;
                break;
            }
        }
        if ($target) {
            if ($finalPrice > 0) {
                $target['price'] = $finalPrice;
            }
            $target['is_draft'] = 0;
            $target['is_active'] = 1;
            saveProductToStorage($target);
            $message = '"' . $target['name'] . '" ürünü onaylandı ve vitrinde yayına alındı.';
        }
    }
}

$allProducts = getAllProductsAdmin();
$draftProducts = array_filter($allProducts, function($p) {
    return !empty($p['is_draft']);
});

require_once __DIR__ . '/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Taslak Ürün İçe Aktarma &amp; Fiyat Onayı</h1>
        <p class="admin-page-sub">
            Dış kaynaklardan tedarik edilecek ürünlerin kontrollü girişi, piyasa fiyatı karşılaştırması ve vitrin onayı.
        </p>
    </div>
</div>

<?php if ($message): ?>
    <div class="admin-alert-success"><?= e($message) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="admin-alert-error">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="admin-card admin-info-banner">
    <div class="admin-info-banner-inner">
        <span style="font-size:1.3rem;flex-shrink:0;">ℹ️</span>
        <div style="font-size:0.85rem;line-height:1.6;color:var(--color-text-main);">
            <strong>Dış Kaynak Durumu Bilgilendirmesi:</strong><br>
            Harici referans adresi (<code>https://pratikurunlerim.com</code>) kontrol edildiğinde alan adının genel web erişimine kapalı olduğu (DNS / Host aktif değil) doğrulanmıştır.
            Güvenli çalışma prensibimiz gereğince, dış kaynaklardaki tedarikçi fiyatları doğrudan vitrine yansıtılmaz; aşağıdaki form ile taslak olarak kaydedilir, kâr marjı belirlendikten sonra tek tıkla onaylanarak yayına alınır.
        </div>
    </div>
</div>

<div class="admin-card">
    <h2 style="font-size:1.1rem;font-weight:700;color:var(--color-text-main);margin-bottom:16px;">+ Yeni Taslak Ürün Ekle</h2>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
        <input type="hidden" name="action" value="create_draft">
        <div class="admin-form-layout" style="gap:20px;">
            <div>
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Ürün Adı *</label>
                    <input type="text" name="name" required placeholder="Örn: 4 Katlı Tekerlekli Mutfak Rafı" class="admin-field-ctrl">
                </div>

                <div class="admin-form-row-2" style="gap:14px;margin-bottom:14px;">
                    <div>
                        <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Kategori</label>
                        <select name="category_id" class="admin-field-ctrl" style="font-size:0.85rem;">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Kaynak Bağlantısı (URL)</label>
                        <input type="url" name="source_url" placeholder="https://..." class="admin-field-ctrl" style="font-size:0.85rem;">
                    </div>
                </div>

                <div style="margin-bottom:4px;">
                    <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:4px;color:var(--color-text-main);">Kısa Açıklama / Özellik Notu</label>
                    <textarea name="summary" rows="3" placeholder="Ürünün boyutları, rengi veya tedarik notları..." class="admin-field-ctrl" style="font-size:0.85rem;"></textarea>
                </div>
            </div>

            <div style="background:#faf9f6;border:1px solid #e5e0d8;padding:16px;border-radius:var(--radius-sm);display:flex;flex-direction:column;justify-content:space-between;">
                <div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:4px;color:var(--color-text-muted);">Kaynak / Tedarikçi Fiyatı (₺)</label>
                        <input type="number" step="0.01" name="source_price" placeholder="Örn: 280.00" class="admin-field-ctrl" style="padding:8px 10px;">
                    </div>

                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:4px;color:var(--color-brand);">Öngörülen Satış Fiyatı (₺)</label>
                        <input type="number" step="0.01" name="sale_price" placeholder="Örn: 399.00" class="admin-field-ctrl" style="padding:8px 10px;border-color:var(--color-brand);font-size:1rem;font-weight:700;color:var(--color-brand);">
                    </div>

                    <div style="margin-bottom:16px;">
                        <label style="display:flex;align-items:center;gap:10px;font-size:0.85rem;min-height:36px;cursor:pointer;">
                            <input type="checkbox" name="publish_directly" value="1" style="width:18px;height:18px;">
                            <span>Taslakta bekletmeden hemen yayına al</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;padding:10px;font-size:0.9rem;min-height:44px;">
                    Taslağı Kaydet
                </button>
            </div>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 style="font-size:1.1rem;font-weight:700;color:var(--color-text-main);">Onay Bekleyen Taslak Ürünler (<?= count($draftProducts) ?>)</h2>
    </div>

    <?php if (empty($draftProducts)): ?>
        <p style="text-align:center;padding:28px;color:var(--color-text-muted);font-size:0.9rem;">
            Şu anda onay bekleyen taslak ürün bulunmuyor. Tüm ürünler vitrinde yayında.
        </p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table admin-table-cards">
                <thead>
                    <tr>
                        <th style="width:60px;">Görsel</th>
                        <th>Ürün Adı</th>
                        <th>Kategori</th>
                        <th>Kaynak Fiyatı</th>
                        <th>Önerilen Satış Fiyatı</th>
                        <th style="text-align:right;">Fiyat Onayı &amp; Yayın</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($draftProducts as $dp): ?>
                        <tr>
                            <td class="col-thumb">
                                <img src="../<?= e(ltrim($dp['image_url'] ?? 'assets/images/logo.jpg', '/')) ?>" alt="" class="admin-thumb">
                            </td>
                            <td class="col-main">
                                <div style="font-weight:600;color:var(--color-text-main);"><?= e($dp['name']) ?></div>
                                <div style="font-size:0.75rem;color:var(--color-text-muted);">
                                    <?php if (!empty($dp['source_url'])): ?>
                                        <a href="<?= e($dp['source_url']) ?>" target="_blank" rel="noopener" style="color:var(--color-brand);text-decoration:none;">Tedarikçi Sayfası &rarr;</a>
                                    <?php else: ?>
                                        Manuel Giriş
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-meta" data-label="Kategori">
                                <span style="font-size:0.8rem;color:#4a544e;"><?= e($dp['category_name'] ?? 'Genel') ?></span>
                            </td>
                            <td class="col-meta" data-label="Kaynak Fiyatı">
                                <span style="font-size:0.85rem;color:var(--color-text-muted);"><?= !empty($dp['source_price']) ? formatPrice($dp['source_price']) : '-' ?></span>
                            </td>
                            <td class="col-approval" data-label="Önerilen Satış Fiyatı">
                                <form method="POST" class="admin-approve-form">
                                    <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
                                    <input type="hidden" name="action" value="approve_draft">
                                    <input type="hidden" name="id" value="<?= (int)$dp['id'] ?>">
                                    <input type="number" step="0.01" name="final_price" value="<?= e($dp['price'] ?? 0) ?>" class="admin-approve-input">
                                    <span>₺</span>
                                    <button type="submit" class="btn btn-primary" style="padding:5px 12px;font-size:0.775rem;white-space:nowrap;">Onayla &amp; Yayına Al</button>
                                </form>
                            </td>
                            <td class="col-actions" style="text-align:right;">
                                <a href="product-edit.php?id=<?= (int)$dp['id'] ?>" class="admin-action-btn">Düzenle</a>
                                <a href="products.php?action=delete&id=<?= (int)$dp['id'] ?>" class="admin-action-btn danger" onclick="return confirm('Bu taslağı silmek istediğinize emin misiniz?');">Sil</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


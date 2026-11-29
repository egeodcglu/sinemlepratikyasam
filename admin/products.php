<?php
require_once __DIR__ . '/auth_check.php';
$adminTitle = 'Ürün Kataloğu Yönetimi';
$message = '';

if (isset($_GET['saved'])) {
    $message = 'Ürün başarıyla kaydedildi.';
}

if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action === 'delete') {
        if (deleteProductFromStorage($id)) {
            $message = 'Ürün başarıyla silindi.';
        }
    } elseif ($action === 'toggle_active') {
        toggleProductFlag($id, 'is_active');
        $message = 'Ürünün yayın durumu güncellendi.';
    } elseif ($action === 'toggle_draft') {
        toggleProductFlag($id, 'is_draft');
        $message = 'Ürünün taslak durumu güncellendi.';
    } elseif ($action === 'toggle_featured') {
        toggleProductFlag($id, 'is_featured');
        $message = 'Ürünün vitrin öne çıkarma durumu güncellendi.';
    }
}

$allProducts = getAllProductsAdmin();
$categories = getCatalogCategories();

$search = trim($_GET['search'] ?? '');
$catFilter = (int)($_GET['category'] ?? 0);
$statusFilter = $_GET['status'] ?? 'all';

$filteredProducts = array_filter($allProducts, function($p) use ($search, $catFilter, $statusFilter) {
    if ($search !== '') {
        $term = mb_strtolower($search, 'UTF-8');
        $nameMatch = mb_stripos($p['name'] ?? '', $term, 0, 'UTF-8') !== false;
        $catMatch = mb_stripos($p['category_name'] ?? '', $term, 0, 'UTF-8') !== false;
        if (!$nameMatch && !$catMatch) {
            return false;
        }
    }
    if ($catFilter > 0 && (int)($p['category_id'] ?? 0) !== $catFilter) {
        return false;
    }
    if ($statusFilter === 'active' && (empty($p['is_active']) || !empty($p['is_draft']))) {
        return false;
    }
    if ($statusFilter === 'draft' && empty($p['is_draft'])) {
        return false;
    }
    if ($statusFilter === 'no_price' && isset($p['price']) && (float)$p['price'] > 0) {
        return false;
    }
    if ($statusFilter === 'featured' && empty($p['is_featured'])) {
        return false;
    }
    return true;
});

require_once __DIR__ . '/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Ürün Kataloğu</h1>
        <p class="admin-page-sub">Toplam <?= count($allProducts) ?> ürün kayıtlı. Satış fiyatlarını, vitrin rozetlerini ve yayın durumlarını buradan yönetebilirsiniz.</p>
    </div>
    <div class="admin-page-actions">
        <a href="product-edit.php" class="btn btn-primary" style="font-size:0.85rem;padding:9px 18px;">+ Yeni Ürün Ekle</a>
        <a href="import.php" class="btn btn-outline" style="font-size:0.85rem;padding:9px 18px;">Taslak İçe Aktarma</a>
    </div>
</div>

<?php if ($message): ?>
    <div class="admin-alert-success"><?= e($message) ?></div>
<?php endif; ?>

<div class="admin-card" style="padding:16px 20px;margin-bottom:20px;">
    <form method="GET" action="products.php" class="admin-filter-form">
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Ürün adı veya anahtar kelime..." class="admin-filter-search">
        
        <select name="category" class="admin-filter-select">
            <option value="0">Tüm Kategoriler</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= $catFilter === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="status" class="admin-filter-select">
            <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>Tüm Durumlar</option>
            <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Yalnızca Yayındakiler</option>
            <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Onay Bekleyen Taslaklar</option>
            <option value="no_price" <?= $statusFilter === 'no_price' ? 'selected' : '' ?>>Fiyatı Girilmemiş</option>
            <option value="featured" <?= $statusFilter === 'featured' ? 'selected' : '' ?>>Öne Çıkarılanlar</option>
        </select>

        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary" style="padding:8px 16px;font-size:0.85rem;">Filtrele</button>
            <?php if ($search !== '' || $catFilter > 0 || $statusFilter !== 'all'): ?>
                <a href="products.php" class="admin-action-btn" style="padding:8px 14px;">Sıfırla</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="admin-card admin-card-table-shell" style="padding:0;overflow:hidden;">
    <div class="admin-table-wrap">
        <table class="admin-table admin-table-cards">
            <thead>
                <tr>
                    <th style="width:60px;">Görsel</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Satış Fiyatı</th>
                    <th>Rozetler</th>
                    <th>Yayın Durumu</th>
                    <th style="text-align:right;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($filteredProducts)): ?>
                    <tr class="admin-empty-row">
                        <td colspan="7" style="text-align:center;padding:36px;color:var(--color-text-muted);">Arama kriterlerine uygun ürün bulunamadı.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filteredProducts as $prod): ?>
                        <tr>
                            <td class="col-thumb">
                                <img src="../<?= e(ltrim($prod['image_url'] ?? 'assets/images/logo.jpg', '/')) ?>" alt="" class="admin-thumb" loading="lazy" decoding="async">
                            </td>
                            <td class="col-main">
                                <div style="font-weight:600;color:var(--color-text-main);font-size:0.9rem;"><?= e($prod['name']) ?></div>
                                <div style="font-size:0.75rem;color:var(--color-text-muted);margin-top:2px;">
                                    Kod: #<?= (int)$prod['id'] ?> &bull; <?= e($prod['slug'] ?? '') ?>
                                    <?php if (!empty($prod['source_url'])): ?>
                                        &bull; <a href="<?= e($prod['source_url']) ?>" target="_blank" rel="noopener" style="color:var(--color-brand);text-decoration:none;">Kaynak Linki</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-meta" data-label="Kategori">
                                <span style="font-size:0.8rem;color:#4a544e;"><?= e($prod['category_name'] ?? 'Genel') ?></span>
                            </td>
                            <td class="col-meta" data-label="Satış Fiyatı">
                                <div>
                                    <?php $pText = formatPrice($prod['price'] ?? null); ?>
                                    <strong style="color:var(--color-brand);font-size:0.95rem;"><?= $pText !== '' ? $pText : '—' ?></strong>
                                    <?php if (SHOW_PRICES && !empty($prod['source_price']) && (float)$prod['source_price'] > 0): ?>
                                        <div style="font-size:0.7rem;color:var(--color-text-muted);">Kaynak: <?= formatPrice($prod['source_price']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-meta" data-label="Rozetler">
                                <div style="display:flex;gap:4px;flex-wrap:wrap;justify-content:flex-end;">
                                    <?php if (!empty($prod['is_featured'])): ?>
                                        <a href="products.php?action=toggle_featured&id=<?= (int)$prod['id'] ?>" class="admin-badge" style="background:#fef3c7;color:#92400e;text-decoration:none;" title="Tıklayarak kaldır">Öne Çıkan</a>
                                    <?php else: ?>
                                        <a href="products.php?action=toggle_featured&id=<?= (int)$prod['id'] ?>" class="admin-badge" style="background:#f3f4f6;color:#9ca3af;text-decoration:none;" title="Tıklayarak ekle">+ Öne Çıkar</a>
                                    <?php endif; ?>

                                    <?php if (!empty($prod['is_best_seller'])): ?>
                                        <span class="admin-badge" style="background:#fce7f3;color:#9d174d;">Çok Satan</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-meta" data-label="Yayın Durumu">
                                <?php if (!empty($prod['is_draft'])): ?>
                                    <a href="products.php?action=toggle_draft&id=<?= (int)$prod['id'] ?>" class="admin-badge admin-badge-warning" style="text-decoration:none;" title="Tıkla ve yayına al">Taslak (Yayına Al)</a>
                                <?php elseif (!empty($prod['is_active'])): ?>
                                    <a href="products.php?action=toggle_active&id=<?= (int)$prod['id'] ?>" class="admin-badge admin-badge-success" style="text-decoration:none;" title="Tıkla ve pasife al">Yayında</a>
                                <?php else: ?>
                                    <a href="products.php?action=toggle_active&id=<?= (int)$prod['id'] ?>" class="admin-badge admin-badge-muted" style="text-decoration:none;" title="Tıkla ve aktif et">Pasif</a>
                                <?php endif; ?>
                            </td>
                            <td class="col-actions" style="text-align:right;white-space:nowrap;">
                                <a href="product-edit.php?id=<?= (int)$prod['id'] ?>" class="admin-action-btn">Düzenle</a>
                                <a href="../product-detail.php?id=<?= (int)$prod['id'] ?>" target="_blank" class="admin-action-btn">Gör</a>
                                <a href="products.php?action=delete&id=<?= (int)$prod['id'] ?>" class="admin-action-btn danger" onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?');">Sil</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


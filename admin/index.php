<?php
require_once __DIR__ . '/auth_check.php';
$adminTitle = 'Genel Bakış';
$allProducts = getAllProductsAdmin();
$totalProducts = count($allProducts);
$publishedCount = 0;
$draftCount = 0;
$featuredCount = 0;
foreach ($allProducts as $p) {
    if (!empty($p['is_active']) && empty($p['is_draft'])) {
        $publishedCount++;
    }
    if (!empty($p['is_draft'])) {
        $draftCount++;
    }
    if (!empty($p['is_featured'])) {
        $featuredCount++;
    }
}
$categories = getCatalogCategories();
$recentProducts = array_slice($allProducts, 0, 8);
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Yönetim Paneli</h1>
        <p class="admin-page-sub">Sinemle Pratik Yaşam ürün kataloğu, fiyatlar ve vitrin durumları.</p>
    </div>
    <div class="admin-page-actions">
        <a href="product-edit.php" class="btn btn-primary" style="font-size:0.85rem;padding:9px 18px;">+ Yeni Ürün Ekle</a>
        <a href="import.php" class="btn btn-outline" style="font-size:0.85rem;padding:9px 18px;">Taslak İçe Aktarma</a>
    </div>
</div>

<div class="admin-grid-stats">
    <div class="stat-card">
        <div class="stat-val"><?= $totalProducts ?></div>
        <div class="stat-label">Toplam Ürün</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:var(--color-brand);"><?= $publishedCount ?></div>
        <div class="stat-label">Yayındaki Ürünler</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#d97706;"><?= $draftCount ?></div>
        <div class="stat-label">Onay Bekleyen Taslak</div>
    </div>
    <div class="stat-card">
        <div class="stat-val"><?= count($categories) ?></div>
        <div class="stat-label">Aktif Kategori</div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 style="font-size:1.1rem;font-weight:700;color:var(--color-text-main);">Son Eklenen / Düzenlenen Ürünler</h2>
        <a href="products.php" class="admin-action-btn">Tümünü Yönet (<?= $totalProducts ?>) &rarr;</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table admin-table-cards">
            <thead>
                <tr>
                    <th style="width:60px;">Görsel</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Satış Fiyatı</th>
                    <th>Durum</th>
                    <th style="text-align:right;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentProducts)): ?>
                    <tr class="admin-empty-row">
                        <td colspan="6" style="text-align:center;padding:32px;color:var(--color-text-muted);">Henüz eklenmiş ürün bulunmuyor.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentProducts as $prod): ?>
                        <tr>
                            <td class="col-thumb">
                                <img src="../<?= e(ltrim($prod['image_url'] ?? 'assets/images/logo.jpg', '/')) ?>" alt="" class="admin-thumb">
                            </td>
                            <td class="col-main">
                                <div style="font-weight:600;color:var(--color-text-main);"><?= e($prod['name']) ?></div>
                                <div style="font-size:0.75rem;color:var(--color-text-muted);">ID: #<?= (int)$prod['id'] ?></div>
                            </td>
                            <td class="col-meta" data-label="Kategori">
                                <span style="font-size:0.8rem;color:#4a544e;"><?= e($prod['category_name'] ?? 'Genel') ?></span>
                            </td>
                            <td class="col-meta" data-label="Satış Fiyatı">
                                <?php $pText = formatPrice($prod['price'] ?? null); ?>
                                <strong style="color:var(--color-brand);font-size:0.95rem;"><?= $pText !== '' ? $pText : '—' ?></strong>
                            </td>
                            <td class="col-meta" data-label="Durum">
                                <?php if (!empty($prod['is_draft'])): ?>
                                    <span class="admin-badge admin-badge-warning">Taslak / Beklemede</span>
                                <?php elseif (!empty($prod['is_active'])): ?>
                                    <span class="admin-badge admin-badge-success">Yayında</span>
                                <?php else: ?>
                                    <span class="admin-badge admin-badge-muted">Pasif</span>
                                <?php endif; ?>
                            </td>
                            <td class="col-actions" style="text-align:right;">
                                <a href="product-edit.php?id=<?= (int)$prod['id'] ?>" class="admin-action-btn">Düzenle</a>
                                <a href="../product-detail.php?id=<?= (int)$prod['id'] ?>" target="_blank" class="admin-action-btn">Önizle</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$searchQuery = trim($_GET['q'] ?? '');
$activeCategorySlug = trim($_GET['kategori'] ?? '');
$sortBy = trim($_GET['sira'] ?? 'onerilen');
if (!SHOW_PRICES && in_array($sortBy, ['fiyat_artan', 'fiyat_azalan'], true)) {
    $sortBy = 'onerilen';
}
$activeFilter = trim($_GET['filtre'] ?? '');
$currentPage = max(1, (int)($_GET['sayfa'] ?? 1));
$perPage = 16;

$allCategories = getCatalogCategories();
$products = getCatalogProducts();

function buildCatalogUrl(array $overrides = []): string {
    $params = $_GET;
    foreach ($overrides as $k => $v) {
        if ($v === null || $v === '') {
            unset($params[$k]);
        } else {
            $params[$k] = $v;
        }
    }
    if (!isset($overrides['sayfa'])) {
        unset($params['sayfa']);
    }
    $qs = http_build_query($params);
    return 'products.php' . ($qs ? '?' . $qs : '');
}

$activeCategoryName = 'Tüm Ürünler';
$activeCategory = null;

if (!empty($activeCategorySlug)) {
    $activeCategory = getCategoryBySlug($activeCategorySlug);
    if ($activeCategory) {
        $activeCategoryName = $activeCategory['name'];
        $products = filterProductsByCategoryHierarchy($products, (int)$activeCategory['id'], $allCategories);
    } else {
        $products = [];
    }
}

if ($activeFilter === 'cok-satanlar') {
    $products = array_values(array_filter($products, fn($p) => !empty($p['is_best_seller'])));
    $activeCategoryName = $activeCategory ? ($activeCategory['name'] . ' — Çok Satanlar') : 'Çok Satanlar';
} elseif ($activeFilter === 'one-cikanlar') {
    $products = array_values(array_filter($products, fn($p) => !empty($p['is_featured'])));
    $activeCategoryName = $activeCategory ? ($activeCategory['name'] . ' — Öne Çıkanlar') : 'Öne Çıkanlar';
} elseif ($activeFilter === 'yeni') {
    $products = array_values(array_filter($products, fn($p) => !empty($p['is_new'])));
    $activeCategoryName = $activeCategory ? ($activeCategory['name'] . ' — Yeni Eklenenler') : 'Yeni Eklenenler';
}

if (!empty($searchQuery)) {
    $qLower = mb_strtolower($searchQuery, 'UTF-8');
    $qNorm = normalizeTurkishSearch($searchQuery);
    $products = array_values(array_filter($products, function($p) use ($qLower, $qNorm) {
        $nameLower = mb_strtolower($p['name'] ?? '', 'UTF-8');
        $nameNorm = normalizeTurkishSearch($p['name'] ?? '');
        $summaryNorm = normalizeTurkishSearch($p['summary'] ?? '');

        return str_contains($nameLower, $qLower)
            || str_contains($nameNorm, $qNorm)
            || ($summaryNorm !== '' && str_contains($summaryNorm, $qNorm));
    }));
}

if (SHOW_PRICES && $sortBy === 'fiyat_artan') {
    usort($products, fn($a, $b) => ((float)($a['price'] ?? 0)) <=> ((float)($b['price'] ?? 0)));
} elseif (SHOW_PRICES && $sortBy === 'fiyat_azalan') {
    usort($products, fn($a, $b) => ((float)($b['price'] ?? 0)) <=> ((float)($a['price'] ?? 0)));
} elseif ($sortBy === 'yeni') {
    usort($products, fn($a, $b) => ($b['is_new'] ? 1 : 0) <=> ($a['is_new'] ? 1 : 0));
} elseif ($sortBy === 'ad_az') {
    usort($products, fn($a, $b) => strcmp(normalizeTurkishSearch($a['name'] ?? ''), normalizeTurkishSearch($b['name'] ?? '')));
} elseif ($sortBy === 'ad_za') {
    usort($products, fn($a, $b) => strcmp(normalizeTurkishSearch($b['name'] ?? ''), normalizeTurkishSearch($a['name'] ?? '')));
}

$totalProducts = count($products);
$totalPages = max(1, (int)ceil($totalProducts / $perPage));
if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}
$offset = ($currentPage - 1) * $perPage;
$paginatedProducts = array_slice($products, $offset, $perPage);

$pageTitle = $activeCategoryName . ' Kataloğu';
$pageDesc = SHOW_PRICES
    ? 'Sinemle Pratik Yaşam — ' . $activeCategoryName . ' ürünleri, fiyatları ve özellikleri.'
    : 'Sinemle Pratik Yaşam — ' . $activeCategoryName . ' ürünleri ve özellikleri.';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="mainContent" class="page-products-catalog">
    <section class="section-catalog-header">
        <div class="container">
            <div class="catalog-header-wrap">
                <div>
                    <h1 class="catalog-main-title"><?= e($activeCategoryName) ?></h1>
                    <span class="catalog-count-badge" style="font-size: 0.825rem; color: var(--color-text-muted);">
                        <?= $totalProducts ?> ürün listeleniyor
                    </span>
                </div>

                <div class="catalog-controls-row">
                    <form action="products.php" method="GET" class="catalog-search-form" role="search" autocomplete="off">
                        <?php if (!empty($activeCategorySlug)): ?>
                            <input type="hidden" name="kategori" value="<?= e($activeCategorySlug) ?>">
                        <?php endif; ?>
                        <?php if (!empty($activeFilter)): ?>
                            <input type="hidden" name="filtre" value="<?= e($activeFilter) ?>">
                        <?php endif; ?>
                        <?php if (!empty($sortBy) && $sortBy !== 'onerilen'): ?>
                            <input type="hidden" name="sira" value="<?= e($sortBy) ?>">
                        <?php endif; ?>
                        <div class="nav-search-input-group catalog-search-group">
                            <span class="nav-search-icon-left" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input type="text" name="q" value="<?= e($searchQuery) ?>" class="nav-search-input catalog-search-input" placeholder="<?= !empty($activeCategoryName) && $activeCategoryName !== 'Tüm Ürünler' ? e($activeCategoryName) . ' içinde ara...' : 'Katalogda ürün ara...' ?>" aria-label="Katalogda Ara" autocomplete="off" spellcheck="false">
                            <?php if (!empty($searchQuery)): ?>
                                <a href="<?= e(buildCatalogUrl(['q' => null])) ?>" class="nav-search-clear-btn" aria-label="Aramayı Temizle" title="Aramayı Temizle" style="display: flex;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </a>
                            <?php else: ?>
                                <button type="button" class="nav-search-clear-btn" aria-label="Aramayı Temizle" title="Temizle" style="display: none;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            <?php endif; ?>
                            <button type="submit" class="nav-search-submit-btn" aria-label="Ara" title="Ara">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                                <span class="submit-btn-text">Ara</span>
                            </button>
                        </div>
                        <div class="nav-search-dropdown" style="display: none;"></div>
                    </form>

                    <form action="products.php" method="GET" class="catalog-filter-select-form">
                        <?php if (!empty($activeFilter)): ?>
                            <input type="hidden" name="filtre" value="<?= e($activeFilter) ?>">
                        <?php endif; ?>
                        <?php if (!empty($searchQuery)): ?>
                            <input type="hidden" name="q" value="<?= e($searchQuery) ?>">
                        <?php endif; ?>
                        <?php if (!empty($sortBy) && $sortBy !== 'onerilen'): ?>
                            <input type="hidden" name="sira" value="<?= e($sortBy) ?>">
                        <?php endif; ?>
                        <select name="kategori" class="catalog-sort-select" onchange="this.form.submit()" aria-label="Kategori Filtresi">
                            <option value="">Tüm Kategoriler</option>
                            <?php foreach ($allCategories as $catOpt): ?>
                                <option value="<?= e($catOpt['slug']) ?>" <?= $activeCategorySlug === $catOpt['slug'] ? 'selected' : '' ?>>
                                    <?= e($catOpt['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <form action="products.php" method="GET" class="catalog-sort-form">
                        <?php if (!empty($activeCategorySlug)): ?>
                            <input type="hidden" name="kategori" value="<?= e($activeCategorySlug) ?>">
                        <?php endif; ?>
                        <?php if (!empty($activeFilter)): ?>
                            <input type="hidden" name="filtre" value="<?= e($activeFilter) ?>">
                        <?php endif; ?>
                        <?php if (!empty($searchQuery)): ?>
                            <input type="hidden" name="q" value="<?= e($searchQuery) ?>">
                        <?php endif; ?>
                        <select name="sira" class="catalog-sort-select" onchange="this.form.submit()" aria-label="Sıralama Seçeneği">
                            <option value="onerilen" <?= $sortBy === 'onerilen' ? 'selected' : '' ?>>Önerilen Sıralama</option>
                            <?php if (SHOW_PRICES): ?>
                                <option value="fiyat_artan" <?= $sortBy === 'fiyat_artan' ? 'selected' : '' ?>>Fiyat: Düşükten Yükseğe</option>
                                <option value="fiyat_azalan" <?= $sortBy === 'fiyat_azalan' ? 'selected' : '' ?>>Fiyat: Yüksekten Düşüğe</option>
                            <?php endif; ?>
                            <option value="yeni" <?= $sortBy === 'yeni' ? 'selected' : '' ?>>En Yeniler</option>
                            <option value="ad_az" <?= $sortBy === 'ad_az' ? 'selected' : '' ?>>İsim: A &rarr; Z</option>
                            <option value="ad_za" <?= $sortBy === 'ad_za' ? 'selected' : '' ?>>İsim: Z &rarr; A</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section-wrap" style="padding-top: 16px;">
        <div class="container">
            <?php if ($totalProducts > 0): ?>
                <h2 class="visually-hidden">Ürün Listesi</h2>
                <div class="product-grid">
                    <?php foreach ($paginatedProducts as $idx => $item): ?>
                        <?= renderProductCard($item, $idx === 0, $idx < 4) ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <?php
                        $pageWindow = [];
                        $pageWindow[] = 1;
                        for ($i = max(2, $currentPage - 2); $i <= min($totalPages - 1, $currentPage + 2); $i++) {
                            $pageWindow[] = $i;
                        }
                        if ($totalPages > 1) {
                            $pageWindow[] = $totalPages;
                        }
                        $pageWindow = array_values(array_unique($pageWindow));
                        sort($pageWindow);
                    ?>
                    <nav class="catalog-pagination" aria-label="Sayfalama">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= e(buildCatalogUrl(['sayfa' => $currentPage - 1])) ?>" class="page-link" aria-label="Önceki Sayfa">
                                &laquo; Önceki
                            </a>
                        <?php else: ?>
                            <span class="page-link disabled" aria-disabled="true">&laquo; Önceki</span>
                        <?php endif; ?>

                        <?php $prevShown = 0; foreach ($pageWindow as $p): ?>
                            <?php if ($prevShown > 0 && ($p - $prevShown) > 1): ?>
                                <span class="page-link page-ellipsis" aria-hidden="true">&hellip;</span>
                            <?php endif; ?>
                            <?php if ($p === $currentPage): ?>
                                <span class="page-link is-active" aria-current="page"><?= $p ?></span>
                            <?php else: ?>
                                <a href="<?= e(buildCatalogUrl(['sayfa' => $p])) ?>" class="page-link"><?= $p ?></a>
                            <?php endif; ?>
                            <?php $prevShown = $p; ?>
                        <?php endforeach; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= e(buildCatalogUrl(['sayfa' => $currentPage + 1])) ?>" class="page-link" aria-label="Sonraki Sayfa">
                                Sonraki &raquo;
                            </a>
                        <?php else: ?>
                            <span class="page-link disabled" aria-disabled="true">Sonraki &raquo;</span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>

            <?php else: ?>
                <div class="catalog-empty-box">
                    <h2 class="empty-title">
                        <?= (!empty($activeCategorySlug) && !empty($searchQuery)) ? 'Bu kategoride aramanıza uygun ürün bulunamadı.' : 'Aramanıza Uygun Ürün Bulunamadı' ?>
                    </h2>
                    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin-top: 8px;">
                        <?php if (!empty($activeCategorySlug) && !empty($searchQuery)): ?>
                            <strong><?= e($activeCategoryName) ?></strong> kategorisinde <strong>"<?= e($searchQuery) ?>"</strong> için sonuç bulunamadı. Arama kelimesini temizleyebilir veya tüm kataloğa göz atabilirsiniz.
                        <?php elseif (!empty($searchQuery)): ?>
                            <strong>"<?= e($searchQuery) ?>"</strong> aramasıyla eşleşen ürün bulunamadı.
                        <?php else: ?>
                            Seçilen kriterde henüz ürün bulunmuyor.
                        <?php endif; ?>
                    </p>
                    <div style="margin-top: 18px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <?php if (!empty($activeCategorySlug) && !empty($searchQuery)): ?>
                            <a href="<?= e(buildCatalogUrl(['q' => null])) ?>" class="btn btn-primary">
                                <?= e($activeCategory['name'] ?? $activeCategoryName) ?> Ürünlerini Listele
                            </a>
                            <a href="products.php?q=<?= urlencode($searchQuery) ?>" class="btn btn-secondary">
                                Tüm Kategorilerde Ara
                            </a>
                        <?php else: ?>
                            <a href="products.php" class="btn btn-primary">
                                Tüm Kataloğu Göster
                            </a>
                        <?php endif; ?>
                        <a href="<?= e(buildWhatsAppLink()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                            WhatsApp ile Sor
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
if (!defined('APP_INIT')) {
    exit('Doğrudan erişim engellendi.');
}
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$searchVal = isset($_GET['q']) ? trim($_GET['q']) : '';
$navCategories = getCatalogCategories();
$currentFilter = trim($_GET['filtre'] ?? '');
$currentCatSlug = trim($_GET['kategori'] ?? '');
$preserveSearchInCatNav = ($currentScript === 'products.php' && $searchVal !== '');
if (!file_exists(BASE_DIR . '/assets/js/search-data.js')) {
    syncStaticSearchBundles();
}
$siteConfigData = [
    'whatsappPhone' => WHATSAPP_PHONE,
    'whatsappDisplay' => WHATSAPP_DISPLAY,
    'showPrices' => SHOW_PRICES,
    'showReviews' => SHOW_REVIEWS,
    'showRatings' => SHOW_RATINGS,
    'showProductQA' => SHOW_PRODUCT_QA,
    'showContactSection' => SHOW_CONTACT_SECTION,
    'showEmail' => SHOW_EMAIL,
    'showProductBadges' => SHOW_PRODUCT_BADGES,
    'categories' => array_map(fn($c) => [
        'id' => (int)$c['id'],
        'parent_id' => $c['parent_id'] ?? null,
        'name' => $c['name'],
        'slug' => $c['slug'],
    ], $navCategories),
];
$logoImg = file_exists(BASE_DIR . '/assets/images/logo-sm.webp') ? asset('images/logo-sm.webp') : asset('images/logo.jpg');
?>
<script>
    window.SITE_CONFIG = <?= json_encode($siteConfigData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<header class="site-header">
    <div class="container">
        <nav class="navbar-main" aria-label="Ana Menü">
            <a href="index.php" class="brand-logo-wrap" title="<?= e(SITE_NAME) ?>">
                <img src="<?= e($logoImg) ?>" alt="<?= e(SITE_NAME) ?>" class="brand-logo-img" width="44" height="44">
                <span class="brand-logo-text">Sinem'le Pratik Yaşam</span>
            </a>
            <ul class="nav-links-desktop">
                <li><a href="index.php" class="nav-link <?= ($currentScript === 'index.php' || $currentScript === '') ? 'active' : '' ?>">Ana Sayfa</a></li>
                
                <li class="nav-item-dropdown">
                    <a href="products.php" class="nav-link nav-dropdown-toggle <?= ($currentScript === 'products.php' && empty($currentCatSlug) && empty($currentFilter)) || $currentScript === 'product-detail.php' || !empty($currentFilter) ? 'active' : '' ?>">
                        <span>Ürünler</span>
                        <svg class="dropdown-chevron-icon" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                    <ul class="nav-dropdown-menu">
                        <li><a href="products.php?filtre=cok-satanlar" class="nav-dropdown-item <?= ($currentFilter === 'cok-satanlar') ? 'active' : '' ?>">Çok Satanlar</a></li>
                        <li><a href="products.php?filtre=one-cikanlar" class="nav-dropdown-item <?= ($currentFilter === 'one-cikanlar') ? 'active' : '' ?>">Öne Çıkanlar</a></li>
                        <li><a href="products.php?filtre=yeni" class="nav-dropdown-item <?= ($currentFilter === 'yeni') ? 'active' : '' ?>">Yeni Eklenenler</a></li>
                    </ul>
                </li>

                <li class="nav-item-dropdown">
                    <a href="products.php" class="nav-link nav-dropdown-toggle <?= (!empty($currentCatSlug)) ? 'active' : '' ?>">
                        <span>Kategoriler</span>
                        <svg class="dropdown-chevron-icon" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                    <ul class="nav-dropdown-menu">
                        <?php foreach ($navCategories as $cat): ?>
                            <?php $catHref = 'products.php?kategori=' . urlencode($cat['slug']) . ($preserveSearchInCatNav ? '&q=' . urlencode($searchVal) : ''); ?>
                            <li>
                                <a href="<?= e($catHref) ?>" class="nav-dropdown-item <?= ($currentCatSlug === $cat['slug']) ? 'active' : '' ?>" data-cat-slug="<?= e($cat['slug']) ?>">
                                    <?= e($cat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>

                <?php if (SHOW_CONTACT_SECTION): ?>
                <li><a href="contact.php" class="nav-link <?= ($currentScript === 'contact.php') ? 'active' : '' ?>">İletişim</a></li>
                <?php endif; ?>
            </ul>

            <div class="nav-search-wrap" id="desktopNavSearch">
                <form action="products.php" method="GET" class="nav-search-form" role="search" autocomplete="off">
                    <?php if ($currentScript === 'products.php' && !empty($currentCatSlug)): ?>
                        <input type="hidden" name="kategori" value="<?= e($currentCatSlug) ?>">
                    <?php endif; ?>
                    <div class="nav-search-input-group">
                        <span class="nav-search-icon-left" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <input type="text" name="q" class="nav-search-input" placeholder="<?= ($currentScript === 'products.php' && !empty($currentCatSlug)) ? 'Bu kategoride ara...' : 'Ürün veya kategori ara...' ?>" aria-label="Ürün veya kategori ara" autocomplete="off" spellcheck="false" value="<?= e($searchVal) ?>">
                        <button type="button" class="nav-search-clear-btn" aria-label="Aramayı Temizle" title="Temizle" style="display: none;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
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
            </div>

            <button class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Menüyü Aç" aria-expanded="false">
                <?= uiIcon('menu') ?>
            </button>
        </nav>
    </div>

    <div class="mobile-header-search-bar">
        <div class="container">
            <form action="products.php" method="GET" class="mobile-search-form-element" role="search" autocomplete="off">
                <?php if ($currentScript === 'products.php' && !empty($currentCatSlug)): ?>
                    <input type="hidden" name="kategori" value="<?= e($currentCatSlug) ?>">
                <?php endif; ?>
                <div class="nav-search-input-group">
                    <span class="nav-search-icon-left" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input type="text" name="q" class="nav-search-input mobile-search-input" placeholder="<?= ($currentScript === 'products.php' && !empty($currentCatSlug)) ? 'Bu kategoride ara...' : 'Ürün Ara...' ?>" aria-label="Ürün Ara" autocomplete="off" spellcheck="false" value="<?= e($searchVal) ?>">
                    <button type="button" class="nav-search-clear-btn" aria-label="Aramayı Temizle" title="Temizle" style="display: none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <button type="submit" class="nav-search-submit-btn" aria-label="Ara">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>
                <div class="nav-search-dropdown" style="display: none;"></div>
            </form>
        </div>
    </div>

    <div class="mobile-menu-drawer" id="mobileMenuDrawer">
        <ul class="mobile-nav-list">
            <li><a href="index.php" class="mobile-nav-link <?= ($currentScript === 'index.php' || $currentScript === '') ? 'active' : '' ?>">Ana Sayfa</a></li>
            
            <li class="mobile-nav-group">
                <div class="mobile-nav-row">
                    <a href="products.php" class="mobile-nav-link <?= ($currentScript === 'products.php' && empty($currentCatSlug)) ? 'active' : '' ?>">Tüm Ürünler</a>
                    <button type="button" class="mobile-subnav-toggle-btn" aria-label="Tüm Ürünler Alt Menüsü" aria-expanded="false">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                </div>
                <ul class="mobile-subnav-list">
                    <li><a href="products.php" class="mobile-subnav-link">Tüm Kataloğu Görüntüle</a></li>
                    <li><a href="products.php?filtre=cok-satanlar" class="mobile-subnav-link">Çok Satanlar</a></li>
                    <li><a href="products.php?filtre=one-cikanlar" class="mobile-subnav-link">Öne Çıkanlar</a></li>
                    <li><a href="products.php?filtre=yeni" class="mobile-subnav-link">Yeni Eklenenler</a></li>
                </ul>
            </li>

            <li class="mobile-nav-group">
                <div class="mobile-nav-row">
                    <a href="products.php" class="mobile-nav-link <?= (!empty($currentCatSlug)) ? 'active' : '' ?>">Kategoriler</a>
                    <button type="button" class="mobile-subnav-toggle-btn" aria-label="Kategoriler Alt Menüsü" aria-expanded="false">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                </div>
                <ul class="mobile-subnav-list">
                    <?php foreach ($navCategories as $cat): ?>
                        <?php $mCatHref = 'products.php?kategori=' . urlencode($cat['slug']) . ($preserveSearchInCatNav ? '&q=' . urlencode($searchVal) : ''); ?>
                        <li><a href="<?= e($mCatHref) ?>" class="mobile-subnav-link <?= ($currentCatSlug === $cat['slug']) ? 'active' : '' ?>" data-cat-slug="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>

            <?php if (SHOW_CONTACT_SECTION): ?>
            <li><a href="contact.php" class="mobile-nav-link <?= ($currentScript === 'contact.php') ? 'active' : '' ?>">İletişim</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>

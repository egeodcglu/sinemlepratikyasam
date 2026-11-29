<?php
declare(strict_types=1);
define('APP_ACCESS', true);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$ghPagesBaseUrl = 'https://egeodcglu.github.io/sinemlepratikyasam';
$assetVer = date('YmdHis');

$staticPages = [
    'index.php'          => ['dst' => 'index.html', 'type' => 'index'],
    'products.php'       => ['dst' => 'products.html', 'type' => 'products'],
    'product-detail.php' => ['dst' => 'product-detail.html', 'type' => 'detail'],
    'privacy.php'        => ['dst' => 'privacy.html', 'type' => 'legal'],
    'terms.php'          => ['dst' => 'terms.html', 'type' => 'legal'],
];
if (SHOW_CONTACT_SECTION) {
    $staticPages['contact.php'] = ['dst' => 'contact.html', 'type' => 'contact'];
} else {
    @unlink(__DIR__ . '/contact.html');
}

// Stale dev preview HTML cleanup
foreach (['preview.html', 'products_preview.html', 'detail_preview.html', 'contact_preview.html', 'privacy_preview.html', 'terms_preview.html'] as $staleFile) {
    if (file_exists(__DIR__ . '/' . $staleFile)) {
        @unlink(__DIR__ . '/' . $staleFile);
    }
}

function renderPhpToHtml(string $src, bool $asLoggedInAdmin = false): string {
    $sessionSetup = $asLoggedInAdmin ? "
        \$_SESSION['admin_logged_in'] = true;
        \$_SESSION['admin_id'] = 1;
        \$_SESSION['admin_username'] = 'admin';
        \$_SESSION['admin_name'] = 'Sinem Yönetici';
        \$_SESSION['csrf_token'] = 'static-preview';
    " : "";

    $script = "
        \$_SERVER['HTTP_HOST'] = 'localhost';
        \$_SERVER['SCRIPT_NAME'] = '/sinemlepratikyasam/{$src}';
        \$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/{$src}';
        \$_SERVER['REQUEST_METHOD'] = 'GET';
        if ('{$src}' === 'product-detail.php') {
            \$_GET['id'] = 1;
        }
        require_once __DIR__ . '/config/config.php';
        {$sessionSetup}
        ob_start();
        require __DIR__ . '/{$src}';
        echo ob_get_clean();
    ";

    $tmpScript = __DIR__ . "/render_single_temp.php";
    file_put_contents($tmpScript, "<?php\n" . $script);
    $cmd = '"' . PHP_BINARY . '" "' . $tmpScript . '"';
    $html = shell_exec($cmd) ?? '';
    @unlink($tmpScript);
    return $html;
}

// 1. Export external static search & config JS (reused cleanly across all HTML pages)
$cats = getCatalogCategories();
$rawProducts = getCatalogProducts();
$siteConfigData = [
    'whatsappPhone'      => WHATSAPP_PHONE,
    'whatsappDisplay'    => WHATSAPP_DISPLAY,
    'showPrices'         => SHOW_PRICES,
    'showReviews'        => SHOW_REVIEWS,
    'showRatings'        => SHOW_RATINGS,
    'showProductQA'      => SHOW_PRODUCT_QA,
    'showContactSection' => SHOW_CONTACT_SECTION,
    'showEmail'          => SHOW_EMAIL,
    'showProductBadges'  => SHOW_PRODUCT_BADGES,
    'categories'         => array_map(fn($c) => [
        'id'        => (int)$c['id'],
        'parent_id' => $c['parent_id'] !== null ? (int)$c['parent_id'] : null,
        'name'      => $c['name'],
        'slug'      => $c['slug'],
    ], $cats),
];
$searchDataJs = "window.SITE_CONFIG = window.SITE_CONFIG || " . json_encode($siteConfigData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n"
    . "window.CATALOG_PRODUCTS = " . getCatalogProductsJson(true, true) . ";\n";
file_put_contents(__DIR__ . '/assets/js/search-data.js', $searchDataJs);
echo "Generated assets/js/search-data.js (" . round(strlen($searchDataJs) / 1024, 1) . " KB)\n";

// 2. Export external static catalog JSON for catalog & detail pages (strictly respecting feature flags)
$prods = array_map(function($p) {
    $ep = enrichProductDetails($p);
    $pid = (int)$ep['id'];
    $gallery = array_map(fn($img) => ltrim(str_replace('http://localhost/sinemlepratikyasam/', '', (string)$img), '/'), $ep['gallery_images'] ?? [$ep['image']]);
    $gallery = array_values(array_unique(array_filter(array_map(function($img) {
        if ($img === '') return '';
        if (!str_starts_with($img, 'uploads/') && !str_starts_with($img, 'assets/')) {
            return 'assets/' . ltrim($img, '/');
        }
        return $img;
    }, $gallery))));

    $item = [
        'id'             => $pid,
        'category_id'    => (int)$ep['category_id'],
        'category'       => $ep['category_name'] ?? '',
        'category_slug'  => $ep['category_slug'] ?? '',
        'name'           => $ep['name'],
        'slug'           => $ep['slug'] ?? '',
        'image'          => $gallery[0] ?? 'assets/images/no-image-product.svg',
        'gallery_images' => !empty($gallery) ? $gallery : ['assets/images/no-image-product.svg'],
        'summary'        => $ep['summary'] ?? '',
        'description'    => $ep['description'] ?? '',
        'features'       => array_values($ep['features'] ?? []),
        'stock_status'   => $ep['stock_status'] ?? 'Stokta Var',
        'is_featured'    => !empty($ep['is_featured']),
        'is_best_seller' => !empty($ep['is_best_seller']),
        'is_new'         => !empty($ep['is_new']),
        'tag'            => SHOW_PRODUCT_BADGES ? ($ep['tag'] ?? '') : '',
        'tag_type'       => SHOW_PRODUCT_BADGES ? ($ep['tag_type'] ?? '') : '',
    ];
    if (SHOW_PRICES && isset($ep['price']) && (float)$ep['price'] > 0) {
        $item['price'] = (float)$ep['price'];
        $item['formatted_price'] = formatPrice($ep['price']);
    }
    return $item;
}, $rawProducts);

$catalogDataJs = "window.STATIC_CATALOG_DATA = " . json_encode(['categories' => $cats, 'products' => $prods], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n";
file_put_contents(__DIR__ . '/assets/js/catalog-data.js', $catalogDataJs);
echo "Generated assets/js/catalog-data.js (" . round(strlen($catalogDataJs) / 1024, 1) . " KB)\n";

// 3. Render public static HTML pages
foreach ($staticPages as $src => $meta) {
    $dst = $meta['dst'];
    $type = $meta['type'];
    $html = renderPhpToHtml($src);

    // Keep OG/Twitter/Canonical/LD-JSON on public GitHub Pages URL while making all asset/upload URLs relative (including srcset & imagesrcset)
    $html = preg_replace_callback(
        '#(?:<meta\b[^>]*>|<link\b[^>]*rel=["\']canonical["\'][^>]*>|<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>.*?</script>)#is',
        fn($m) => str_replace(
            ['http://localhost/sinemlepratikyasam', 'http:\\/\\/localhost\\/sinemlepratikyasam'],
            [$ghPagesBaseUrl, str_replace('/', '\\/', $ghPagesBaseUrl)],
            $m[0]
        ),
        $html
    );
    $html = str_replace('http://localhost/sinemlepratikyasam/assets/', 'assets/', $html);
    $html = str_replace('http://localhost/sinemlepratikyasam/uploads/', 'uploads/', $html);
    $html = str_replace('http://localhost/sinemlepratikyasam/sinemlepratikyasam/', $ghPagesBaseUrl . '/', $html);
    $html = str_replace('http://localhost/sinemlepratikyasam', $ghPagesBaseUrl, $html);
    $html = str_replace('http:\\/\\/localhost\\/sinemlepratikyasam\\/', str_replace('/', '\\/', $ghPagesBaseUrl) . '\\/', $html);
    $html = str_replace(rawurlencode('http://localhost/sinemlepratikyasam'), rawurlencode($ghPagesBaseUrl), $html);
    $html = str_replace('./uploads/', 'uploads/', $html);

    $html = str_replace([
        'index.php',
        'products.php',
        'product-detail.php',
        'contact.php',
        'privacy.php',
        'terms.php',
    ], [
        'index.html',
        'products.html',
        'product-detail.html',
        'contact.html',
        'privacy.html',
        'terms.html',
    ], $html);

    $inject = "<script>\nwindow.STATIC_PREVIEW_MODE = true;\nwindow.STATIC_PAGE_TYPE = " . json_encode($type) . ";\n</script>\n";
    if ($type === 'products' || $type === 'detail') {
        $inject .= '<script src="assets/js/catalog-data.js?v=' . $assetVer . '" defer></script>' . "\n";
    }

    $html = preg_replace('#(<script src="assets/js/main(?:\.min)?\.js)#', $inject . '$1', $html, 1);
    file_put_contents(__DIR__ . '/' . $dst, $html);
    echo "Generated {$dst} (" . round(strlen($html) / 1024, 1) . " KB)\n";
}

// 4. Generate Admin Static Preview + sanitized admin-data.js
$adminPages = [
    'admin/index.php'        => ['dst' => 'admin/index.html', 'type' => 'index', 'auth' => true],
    'admin/login.php'        => ['dst' => 'admin/login.html', 'type' => 'login', 'auth' => false],
    'admin/products.php'     => ['dst' => 'admin/products.html', 'type' => 'products', 'auth' => true],
    'admin/product-edit.php' => ['dst' => 'admin/product-edit.html', 'type' => 'product-edit', 'auth' => true],
    'admin/import.php'       => ['dst' => 'admin/import.html', 'type' => 'import', 'auth' => true],
];

$sanitizedAdminProds = array_map(function($p) {
    $p['source_price'] = null;
    $p['source_url'] = '';
    if (!SHOW_PRICES) {
        $p['price'] = null;
    }
    return $p;
}, getAllProductsAdmin());
$adminDataJs = "window.STATIC_ADMIN_PRODUCTS = " . json_encode($sanitizedAdminProds, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n";
file_put_contents(__DIR__ . '/assets/js/admin-data.js', $adminDataJs);

foreach ($adminPages as $src => $meta) {
    $dst = $meta['dst'];
    $type = $meta['type'];
    $html = renderPhpToHtml($src, $meta['auth']);

    $html = str_replace('http://localhost/sinemlepratikyasam/assets/', '../assets/', $html);
    $html = str_replace('http://localhost/sinemlepratikyasam/uploads/', '../uploads/', $html);
    $html = str_replace('http://localhost/sinemlepratikyasam', $ghPagesBaseUrl, $html);
    // Remove external wholesale supplier links from public static admin preview
    $html = preg_replace('#\s*&bull;\s*<a [^>]*>Kaynak Linki</a>#i', '', $html);

    $html = str_replace([
        '../index.php',
        '../product-detail.php',
        'index.php',
        'products.php',
        'product-edit.php',
        'import.php',
        'login.php',
        'logout.php',
    ], [
        '../index.html',
        '../product-detail.html',
        'index.html',
        'products.html',
        'product-edit.html',
        'import.html',
        'login.html',
        'login.html',
    ], $html);

    $adminInject = "<script>\nwindow.STATIC_ADMIN_PAGE = " . json_encode($type) . ";\n</script>\n";
    if ($type === 'products' || $type === 'product-edit') {
        $adminInject .= '<script src="../assets/js/admin-data.js?v=' . $assetVer . '" defer></script>' . "\n";
    }
    $adminPrevFile = file_exists(__DIR__ . '/assets/js/admin-preview.min.js') ? 'admin-preview.min.js' : 'admin-preview.js';
    $adminInject .= '<script src="../assets/js/' . $adminPrevFile . '?v=' . $assetVer . '" defer></script>' . "\n";

    $html = str_replace('</body>', $adminInject . '</body>', $html);
    file_put_contents(__DIR__ . '/' . $dst, $html);
    echo "Generated {$dst}\n";
}

// 5. Generate clean sitemap.xml
$xmlUrls = [
    ['loc' => $ghPagesBaseUrl . '/index.html', 'freq' => 'daily', 'prio' => '1.0'],
    ['loc' => $ghPagesBaseUrl . '/products.html', 'freq' => 'daily', 'prio' => '0.9'],
];
foreach ($cats as $c) {
    $xmlUrls[] = [
        'loc'  => $ghPagesBaseUrl . '/products.html?kategori=' . rawurlencode((string)$c['slug']),
        'freq' => 'weekly',
        'prio' => '0.8',
    ];
}
foreach ($prods as $p) {
    $xmlUrls[] = [
        'loc'  => $ghPagesBaseUrl . '/product-detail.html?id=' . (int)$p['id'],
        'freq' => 'weekly',
        'prio' => '0.7',
    ];
}
$xmlUrls[] = ['loc' => $ghPagesBaseUrl . '/privacy.html', 'freq' => 'monthly', 'prio' => '0.4'];
$xmlUrls[] = ['loc' => $ghPagesBaseUrl . '/terms.html', 'freq' => 'monthly', 'prio' => '0.4'];

$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($xmlUrls as $u) {
    $loc = htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $xml .= "  <url>\n    <loc>{$loc}</loc>\n    <changefreq>{$u['freq']}</changefreq>\n    <priority>{$u['prio']}</priority>\n  </url>\n";
}
$xml .= "</urlset>\n";
file_put_contents(__DIR__ . '/sitemap.xml', $xml);
echo "Generated sitemap.xml (" . count($xmlUrls) . " URLs)\n";

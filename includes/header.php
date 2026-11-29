<?php
if (!defined('APP_INIT')) {
    exit('Doğrudan erişim engellendi.');
}
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDesc = isset($pageDesc) ? $pageDesc : SITE_DESCRIPTION;
$basePathPrefix = rtrim((string)(parse_url(BASE_URL, PHP_URL_PATH) ?? ''), '/');
$scriptRelPath = '/' . ltrim($_SERVER['SCRIPT_NAME'] ?? '', '/');
if ($basePathPrefix !== '' && str_starts_with($scriptRelPath, $basePathPrefix . '/')) {
    $scriptRelPath = substr($scriptRelPath, strlen($basePathPrefix));
}
$canonicalUrl = isset($canonicalUrl) ? $canonicalUrl : BASE_URL . '/' . ltrim($scriptRelPath, '/');
$ogImage = isset($ogImage) ? $ogImage : asset('images/logo.jpg');
$needsSlider = $needsSlider ?? false;
$needsLightbox = $needsLightbox ?? false;

$styleMinPath = BASE_DIR . '/assets/css/style.min.css';
$styleSrcPath = BASE_DIR . '/assets/css/style.css';
$mainCssUrl = file_exists($styleMinPath)
    ? asset('css/style.min.css') . '?v=' . filemtime($styleMinPath)
    : asset('css/style.css') . '?v=' . filemtime($styleSrcPath);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="theme-color" content="#2b5640">
    <link rel="icon" type="image/png" href="<?= asset('images/favicon.png') ?>">
    <link rel="shortcut icon" href="<?= asset('images/favicon.ico') ?>">
<?php if (!empty($lcpImagePreload['src'])): ?>
    <link rel="preload" as="image" href="<?= e($lcpImagePreload['src']) ?>"<?= !empty($lcpImagePreload['srcset']) ? ' imagesrcset="' . e($lcpImagePreload['srcset']) . '" imagesizes="' . e($lcpImagePreload['sizes']) . '"' : '' ?> fetchpriority="high">
<?php endif; ?>
    <style id="critical-css">
        :root{--font-sans:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;--color-canvas:#fff;--color-surface:#fff;--color-surface-soft:#f8fafc;--color-border:#e2e8f0;--color-border-subtle:#f1f5f9;--color-text-main:#181b19;--color-text-muted:#535b56;--color-text-light:#57605a;--color-brand:#2b5640;--color-brand-hover:#1f402f;--color-brand-soft:#edf4f0;--color-brand-dark:#193829;--color-wa:#126b37;--radius-sm:4px;--radius-md:6px;--radius-pill:20px;--container-max:1240px}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{font-size:16px;-webkit-font-smoothing:antialiased;overflow-x:hidden}
        body{font-family:var(--font-sans);background:var(--color-canvas);color:var(--color-text-main);line-height:1.5;min-height:100vh;display:flex;flex-direction:column;overflow-x:hidden;width:100%}
        main{flex:1}
        a{color:inherit;text-decoration:none}
        ul,ol{list-style:none}
        img{max-width:100%;display:block;height:auto}
        .skip-link{position:fixed;top:-100px;left:16px;z-index:9999;background:var(--color-brand);color:#fff;padding:10px 16px;border-radius:var(--radius-sm);font-weight:600;font-size:.875rem}
        .skip-link:focus{top:12px}
        .container{width:100%;max-width:var(--container-max);margin:0 auto;padding:0 20px}
        .site-header{position:sticky;top:0;z-index:1000;background:#fff;border-bottom:1px solid var(--color-border)}
        .navbar-main{display:flex;align-items:center;justify-content:space-between;height:70px;gap:20px}
        .brand-logo-wrap{display:flex;align-items:center;gap:10px;flex-shrink:0;min-width:170px}
        .brand-logo-img{height:44px;width:44px;border-radius:50%;object-fit:cover;display:block}
        .brand-logo-text{display:flex;flex-direction:column;line-height:1.15}
        .nav-links-desktop{display:flex;align-items:center;justify-content:center;gap:28px;flex:1 1 auto;margin:0;padding:0}
        .nav-link{display:inline-flex;align-items:center;gap:4px;font-size:.875rem;font-weight:500;color:var(--color-text-muted);padding:6px 0;position:relative;white-space:nowrap}
        .nav-link.active{color:var(--color-text-main)}
        .nav-link.active::after{content:'';position:absolute;bottom:-2px;left:0;width:100%;height:2px;background-color:var(--color-brand)}
        .nav-item-dropdown{position:relative}
        .nav-dropdown-menu{position:absolute;top:100%;left:50%;transform:translateX(-50%);min-width:190px;background:#fff;border:1px solid var(--color-border);border-radius:var(--radius-sm);padding:6px 0;display:none;z-index:100}
        .nav-search-wrap{position:relative;flex:0 1 290px;max-width:310px;min-width:180px;margin:0}
        .nav-search-form,.catalog-search-form{width:100%;position:relative}
        .nav-search-input-group{position:relative;display:flex;align-items:center;width:100%;background:#fff;border:1px solid var(--color-border);border-radius:var(--radius-pill)}
        .nav-search-icon-left{position:absolute;left:14px;top:50%;transform:translateY(-50%);display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;color:var(--color-text-light);pointer-events:none;z-index:1}
        .nav-search-icon-left svg{width:16px;height:16px}
        .nav-search-input{width:100%;height:40px;padding:0 84px 0 40px;border:none;font-size:.88rem;font-family:inherit;color:var(--color-text-main);background:transparent;border-radius:var(--radius-pill);outline:none}
        .nav-search-clear-btn{position:absolute;right:76px;top:50%;transform:translateY(-50%);width:20px;height:20px;border-radius:50%;background:#f1f5f9;color:var(--color-text-muted);border:none;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
        .nav-search-submit-btn{position:absolute;right:3px;top:50%;transform:translateY(-50%);height:34px;padding:0 14px;background:var(--color-brand);border:1px solid var(--color-brand);color:#fff;border-radius:var(--radius-pill);font-size:.82rem;font-weight:500;display:inline-flex;align-items:center;justify-content:center;gap:5px;cursor:pointer}
        .nav-search-submit-btn svg{width:14px;height:14px}
        .nav-search-dropdown{display:none;position:absolute;top:calc(100% + 6px);left:0;right:0;background:#fff;border:1px solid var(--color-border);border-radius:var(--radius-md);z-index:1100}
        .mobile-nav-toggle{display:none;background:transparent;border:1px solid var(--color-border);border-radius:var(--radius-sm);color:var(--color-text-main);width:40px;height:40px;align-items:center;justify-content:center;cursor:pointer}
        .mobile-header-search-bar{display:none}
        .mobile-menu-drawer{display:none}
        .hero-banner-section{padding:0 0 24px;background:#fff;width:100%;overflow:hidden}
        .hero-splide{position:relative;width:100%}
        .splide__track{overflow:hidden;position:relative;z-index:0}
        .splide__list{display:flex;height:100%;margin:0;padding:0;list-style:none}
        .splide__slide{flex:0 0 100%;flex-shrink:0;width:100%;list-style:none;box-sizing:border-box}
        .hero-splide{visibility:visible!important}
        .splide__arrows,.splide__pagination{list-style:none;margin:0;padding:0}
        .splide__arrow,.hero-splide .splide__arrow{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,.94);border:1px solid rgba(255,255,255,.6);display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:10;padding:0}
        .hero-splide .splide__arrow--prev{left:20px}
        .hero-splide .splide__arrow--next{right:20px}
        .hero-splide .splide__arrow svg{width:18px;height:18px;fill:#1e4635}
        .hero-splide .splide__pagination{display:flex;align-items:center;justify-content:center;position:absolute;left:0;right:0;bottom:6px;gap:2px;z-index:5}
        .hero-splide .splide__pagination__page{box-sizing:content-box;width:8px;height:8px;padding:8px;background:rgba(255,255,255,.45);background-clip:content-box;border:none;border-radius:999px;margin:0;cursor:pointer}
        .hero-splide .splide__pagination__page.is-active{background:#fff;background-clip:content-box;width:22px}
        .hero-banner-slide{background:linear-gradient(135deg,#1b3d2c 0%,#244c37 50%,#2d5a43 100%);width:100%;color:#fff;min-height:310px;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center}
        .hero-banner-inner{width:100%;max-width:1200px;margin:0 auto;padding:38px 76px;display:grid;grid-template-columns:1fr 210px;align-items:center;gap:36px}
        .hero-banner-info{display:flex;flex-direction:column;gap:12px}
        .hero-banner-title{font-size:clamp(1.45rem,2.5vw,2.05rem);font-weight:700;color:#fff;margin:0;line-height:1.25;letter-spacing:-.3px}
        .hero-banner-bullets{display:flex;flex-direction:column;gap:7px;margin:4px 0 8px}
        .hero-bullet-line{font-size:.86rem;color:rgba(255,255,255,.95);line-height:1.5}
        .hero-bullet-line strong{font-weight:700;color:#fff;margin-right:4px}
        .hero-banner-trust-row{display:flex;align-items:center;flex-wrap:wrap;gap:12px;margin-top:6px}
        .hero-trust-pill{display:inline-flex;align-items:center;gap:7px;font-size:.8rem;font-weight:600;color:#fff;background:rgba(255,255,255,.12);padding:5px 12px;border-radius:var(--radius-pill);border:1px solid rgba(255,255,255,.18)}
        .hero-trust-pill svg{width:15px;height:15px}
        .hero-banner-logo-wrap{display:flex;align-items:center;justify-content:center}
        .hero-banner-logo-card{background:#fff;border-radius:14px;padding:14px;width:175px;height:175px;display:flex;align-items:center;justify-content:center}
        .hero-banner-logo-img{max-width:100%;max-height:100%;object-fit:contain;border-radius:10px}
        .section-wrap{padding:34px 0}
        .section-header-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:16px}
        .section-title{font-size:1.3rem;font-weight:600;color:var(--color-text-main);letter-spacing:-.3px}
        .product-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
        .product-card{display:flex;flex-direction:column;background:#fff;border:1px solid var(--color-border);border-radius:var(--radius-sm);overflow:hidden}
        .product-img-box{position:relative;aspect-ratio:1/1;background:#fff;border-bottom:1px solid var(--color-border-subtle);overflow:hidden}
        .product-img-link{display:block;width:100%;height:100%}
        .product-img-link img{width:100%;height:100%;object-fit:contain;padding:8px}
        .product-content{padding:14px;flex:1;display:flex;flex-direction:column}
        .product-name{font-size:.9rem;font-weight:600;line-height:1.38;color:var(--color-text-main)}
        .product-badge-wrap{position:absolute;top:8px;left:8px;z-index:4;pointer-events:none}
        .sticker-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 9px;border-radius:9px;color:#fff;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px}
        .sticker-featured{background:linear-gradient(135deg,#6d28d9,#4c1d95)}
        .sticker-best-seller{background:linear-gradient(135deg,#be123c,#881337)}
        .sticker-new{background:linear-gradient(135deg,#0369a1,#0c4a6e)}
        .catalog-header-wrap{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px 20px;margin-bottom:18px}
        .detail-layout{display:grid;grid-template-columns:1fr 1fr;gap:36px;align-items:start}
        @media(max-width:1024px){.product-grid{grid-template-columns:repeat(3,1fr);gap:16px}}
        @media(max-width:900px){.nav-links-desktop,.nav-search-wrap{display:none!important}.mobile-nav-toggle{display:inline-flex}.mobile-header-search-bar{display:block;padding:8px 0 12px;background:#fff;border-top:1px solid var(--color-border-subtle)}.detail-layout{grid-template-columns:1fr}}
        @media(max-width:768px){.hero-banner-inner{grid-template-columns:1fr;padding:22px 18px 48px;gap:14px;text-align:center}.hero-banner-info{align-items:center}.hero-banner-logo-card{width:104px;height:104px;padding:10px}.hero-banner-trust-row{justify-content:center}}
        @media(max-width:640px){.container{padding:0 14px}.product-grid{grid-template-columns:repeat(2,1fr);gap:10px}.section-wrap{padding:24px 0}}
    </style>
<?php if ($needsSlider): ?>
    <link rel="preload" as="style" href="<?= asset('vendor/splide/splide.min.css') ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= asset('vendor/splide/splide.min.css') ?>"></noscript>
<?php endif; ?>
<?php if ($needsLightbox): ?>
    <link rel="preload" as="style" href="<?= asset('vendor/glightbox/glightbox.min.css') ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= asset('vendor/glightbox/glightbox.min.css') ?>"></noscript>
<?php endif; ?>
    <link rel="preload" as="style" href="<?= e($mainCssUrl) ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= e($mainCssUrl) ?>"></noscript>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "name": "Sinemle Pratik Yaşam",
          "url": "<?= BASE_URL ?>",
          "logo": "<?= asset('images/logo.jpg') ?>",
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+<?= e(WHATSAPP_PHONE) ?>",
            "contactType": "customer service",
            "availableLanguage": "Turkish"
          }
        },
        {
          "@type": "WebSite",
          "name": "Sinemle Pratik Yaşam",
          "url": "<?= BASE_URL ?>",
          "potentialAction": {
            "@type": "SearchAction",
            "target": "<?= BASE_URL ?>/products.php?q={search_term_string}",
            "query-input": "required name=search_term_string"
          }
        }
      ]
    }
    </script>
</head>
<body>
<a href="#mainContent" class="skip-link">Ana içeriğe atla</a>

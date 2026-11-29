<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Ana Sayfa';
$pageDesc = 'Sinemle Pratik Yaşam — Ev, mutfak ve banyo düzenini kolaylaştıran, özenle seçilmiş pratik ürünler kataloğu.';
$needsSlider = true;

$allProducts = getCatalogProducts();

$homeAllProducts = array_slice($allProducts, 0, 8);
$bestSellers = array_slice(array_values(array_filter($allProducts, fn($p) => !empty($p['is_best_seller']))), 0, 4);
$featuredProducts = array_slice(array_values(array_filter($allProducts, fn($p) => !empty($p['is_featured']))), 0, 4);
$newProducts = array_slice(array_values(array_filter($allProducts, fn($p) => !empty($p['is_new']))), 0, 4);

if (!empty($homeAllProducts[0]['image'])) {
    $lcpImagePreload = getProductResponsiveImgAttrs($homeAllProducts[0]['image']);
}
$heroLogoSrc = file_exists(BASE_DIR . '/assets/images/logo.webp') ? asset('images/logo.webp') : asset('images/logo.jpg');

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="mainContent">
    <section class="hero-banner-section" aria-label="Sinemle Pratik Yaşam Vitrini">
        <div id="heroSplide" class="splide hero-splide" aria-label="Sinemle Pratik Yaşam Bilgilendirme Vitrini">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide">
                        <div class="hero-banner-slide">
                            <div class="hero-banner-inner">
                                <div class="hero-banner-info">
                                    <h1 class="hero-banner-title">Sinemle Pratik Yaşam'a Hoş Geldiniz</h1>
                                    <div class="hero-banner-bullets">
                                       
                                        <div class="hero-bullet-line"><strong> Ödeme Sistemi:</strong>Sitemizde online alışveriş ve sanal pos ile ödeme bulunmamaktadır. Sadece nakit veya Havale / EFT ile kolay ödeme.</div>
                                        <div class="hero-bullet-line"><strong>Sipariş ve Danışma:</strong> Tüm bilgi ve siparişler doğrudan WhatsApp üzerinden yürütülür.</div>
                                        <div class="hero-bullet-line"><strong>Fonksiyonel Düzen:</strong> Günlük yaşam ve mutfak düzenini kolaylaştıran seçkin ürünler.</div>
                                    </div>
                                    <div class="hero-banner-trust-row">
                                        <span class="hero-trust-pill"><?= uiIcon('truck') ?> Elden Teslimat</span>
                                        <span class="hero-trust-pill"><?= uiIcon('shield-check') ?> Güvenli Alışveriş</span>
                                        <?php if (SHOW_PRICES): ?>
                                            <span class="hero-trust-pill"><?= uiIcon('tag') ?> Uygun Fiyatlar</span>
                                        <?php else: ?>
                                            <span class="hero-trust-pill"><?= uiIcon('check-circle') ?> Özenle Seçilmiş</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="hero-banner-logo-wrap">
                                    <div class="hero-banner-logo-card">
                                        <img src="<?= e($heroLogoSrc) ?>" alt="Sinemle Pratik Yaşam" class="hero-banner-logo-img" width="145" height="145" decoding="async">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="splide__slide">
                        <div class="hero-banner-slide">
                            <div class="hero-banner-inner">
                                <div class="hero-banner-info">
                                    <h2 class="hero-banner-title">Eviniz ve Mutfağınız İçin Pratik Çözümler</h2>
                                    <div class="hero-banner-bullets">
                                        <div class="hero-bullet-line"><strong>Fonksiyonel Çözümler:</strong> Dolap, çekmece ve banyo için akıllı düzenleyici ürünler.</div>
                                        <div class="hero-bullet-line"><strong>Küçük Dokunuşlar, Büyük Rahatlık:</strong> Evinize şıklık ve ferah bir düzen kazandırın.</div>
                                        <div class="hero-bullet-line"><strong>Birebir İletişim:</strong> Her ürün için WhatsApp üzerinden samimi ve doğrudan danışma.</div>
                                       
                                    </div>
                                    <div class="hero-banner-trust-row">
                                        <span class="hero-trust-pill"><?= uiIcon('sparkles') ?> Pratik Çözümler</span>
                                        <span class="hero-trust-pill"><?= uiIcon('message-circle') ?> WhatsApp Sipariş</span>
                                        <span class="hero-trust-pill"><?= uiIcon('check-circle') ?> Özenli Seçim</span>
                                    </div>
                                </div>
                                <div class="hero-banner-logo-wrap">
                                    <div class="hero-banner-logo-card">
                                        <img src="<?= e($heroLogoSrc) ?>" alt="Sinemle Pratik Yaşam" class="hero-banner-logo-img" width="145" height="145" loading="lazy" decoding="async">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </section>
    <section class="section-wrap" id="tum-urunler">
        <div class="container">
            <div class="section-header-row">
                <div class="section-title-wrap">
                    <h2 class="section-title">Tüm Ürünlerimiz</h2>
                </div>
                <a href="products.php" class="section-more-link">
                    <span>Tümünü Gör</span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="product-grid">
                <?php foreach ($homeAllProducts as $idx => $item): ?>
                    <?= renderProductCard($item, $idx === 0, $idx < 4) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($featuredProducts)): ?>
    <section class="section-wrap" id="one-cikanlar">
        <div class="container">
            <div class="section-header-row">
                <div class="section-title-wrap">
                    <h2 class="section-title">Öne Çıkanlar</h2>
                </div>
                <a href="products.php?filtre=one-cikanlar" class="section-more-link">
                    <span>Tümünü Gör</span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="product-grid">
                <?php foreach ($featuredProducts as $item): ?>
                    <?= renderProductCard($item) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($bestSellers)): ?>
    <section class="section-wrap" id="cok-satanlar">
        <div class="container">
            <div class="section-header-row">
                <div class="section-title-wrap">
                    <h2 class="section-title">Çok Satanlar</h2>
                </div>
                <a href="products.php?filtre=cok-satanlar" class="section-more-link">
                    <span>Tümünü Gör</span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="product-grid">
                <?php foreach ($bestSellers as $item): ?>
                    <?= renderProductCard($item) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($newProducts)): ?>
    <section class="section-wrap" id="yeni-eklenenler">
        <div class="container">
            <div class="section-header-row">
                <div class="section-title-wrap">
                    <h2 class="section-title">Yeni Eklenenler</h2>
                </div>
                <a href="products.php?filtre=yeni" class="section-more-link">
                    <span>Tümünü Gör</span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="product-grid">
                <?php foreach ($newProducts as $item): ?>
                    <?= renderProductCard($item) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <section class="section-wrap" id="whatsapp-bilgi">
        <div class="container">
            <div class="boutique-contact-banner">
                <div class="boutique-contact-content">
                    <h2 class="boutique-contact-title">Aklınıza takılan bir ürün mü var?</h2>
                    <p class="boutique-contact-desc">
                        Ürünlerimiz hakkında merak ettiklerinizi danışmak, güncel stok durumunu öğrenmek ya da doğrudan sipariş vermek için WhatsApp üzerinden bize dilediğiniz zaman yazabilirsiniz.
                    </p>
                    <div class="boutique-contact-actions">
                        <a href="<?= e(buildWhatsAppLink()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/>
                            </svg>
                            <span>WhatsApp'tan Bize Yazın</span>
                        </a>
                        <span class="boutique-contact-phone"><?= e(WHATSAPP_DISPLAY) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

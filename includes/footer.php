<?php
if (!defined('APP_INIT')) {
    exit('Doğrudan erişim engellendi.');
}
$footerCategories = getCatalogCategories();
$showContactCol = defined('SHOW_CONTACT_SECTION') ? SHOW_CONTACT_SECTION : false;
$showEmail = defined('SHOW_EMAIL') ? SHOW_EMAIL : false;
?>
<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid <?= $showContactCol ? 'footer-grid--5cols' : '' ?>">
                <div class="footer-brand-col">
<?php
$footerLogoImg = file_exists(BASE_DIR . '/assets/images/logo-sm.webp') ? asset('images/logo-sm.webp') : asset('images/logo.jpg');
?>
                    <a href="index.php" class="footer-brand-header" title="<?= e(SITE_NAME) ?>">
                        <img src="<?= e($footerLogoImg) ?>" alt="<?= e(SITE_NAME) ?>" class="footer-logo-img" width="36" height="36" loading="lazy" decoding="async">
                        <span class="footer-brand-title"><?= e(SITE_NAME) ?></span>
                    </a>
                    <p class="footer-about-text">
                        Evinizde ve mutfağınızda düzeni pratikleştiren, özenle seçilmiş fonksiyonel ürünler. WhatsApp üzerinden doğrudan ve samimi iletişim.
                    </p>
                </div>

                <div class="footer-links-col">
                    <h3 class="footer-col-title">Katalog</h3>
                    <ul class="footer-links-list">
                        <li class="footer-link-item"><a href="products.php">Tüm Ürünler</a></li>
                        <li class="footer-link-item"><a href="products.php?filtre=one-cikanlar">Öne Çıkanlar</a></li>
                        <li class="footer-link-item"><a href="products.php?filtre=cok-satanlar">Çok Satanlar</a></li>
                        <li class="footer-link-item"><a href="products.php?filtre=yeni">Yeni Eklenenler</a></li>
                    </ul>
                </div>

                <div class="footer-links-col">
                    <h3 class="footer-col-title">Kategoriler</h3>
                    <ul class="footer-links-list">
                        <?php foreach ($footerCategories as $fcat): ?>
                            <li class="footer-link-item"><a href="products.php?kategori=<?= e($fcat['slug']) ?>"><?= e($fcat['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="footer-links-col">
                    <h3 class="footer-col-title">Hızlı Erişim</h3>
                    <ul class="footer-links-list">
                        <li class="footer-link-item"><a href="index.php">Ana Sayfa</a></li>
                        <?php if ($showContactCol): ?>
                            <li class="footer-link-item"><a href="contact.php">İletişim</a></li>
                        <?php else: ?>
                            <li class="footer-link-item"><a href="<?= e(buildWhatsAppLink()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Bilgi Hattı</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <?php if ($showContactCol): ?>
                <div class="footer-links-col">
                    <h3 class="footer-col-title">İletişim</h3>
                    <div class="footer-contact-info">
                        <div class="contact-row">
                            <?= uiIcon('phone', 'contact-icon-phone') ?>
                            <div>
                                <a href="<?= e(buildWhatsAppLink()) ?>" target="_blank" rel="noopener noreferrer" class="contact-link-highlight">
                                    <?= e(WHATSAPP_DISPLAY) ?>
                                </a>
                            </div>
                        </div>

                        <?php if ($showEmail): ?>
                        <div class="contact-row">
                            <?= uiIcon('mail', 'contact-icon-email') ?>
                            <div>
                                <a href="mailto:<?= e(CONTACT_EMAIL) ?>" class="contact-link-highlight">
                                    <?= e(CONTACT_EMAIL) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="footer-middle-bar">
        <div class="container">
            <div class="footer-middle-grid">
                <div class="footer-social-wrapper">
                    <span class="footer-social-title">Bizi Takip Edin</span>
                    <div class="footer-social-links">
                        <a href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer" class="social-circle-btn" aria-label="Instagram" title="Instagram">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                       
                        <a href="https://pratikurunlerim.com.tr" target="_blank" rel="noopener noreferrer" class="social-circle-btn" aria-label="Sponsorumuz Pratik Ürünlerim" title="Sponsorumuz Pratik Ürünlerim">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="footer-developer-credit">
                    Bu site <a href="https://www.linkedin.com/in/yusufodcglu/" target="_blank" rel="noopener noreferrer" class="developer-link">Yusuf Ege Odacıoğlu</a> tarafından yapılmıştır.
                </div>

                <div class="footer-legal-links">
                    <a href="terms.php" class="footer-legal-link">Çerez Tercihleri</a>
                    <a href="terms.php" class="footer-legal-link">Kullanım Koşulları</a>
                    <a href="privacy.php" class="footer-legal-link">Gizlilik Politikası</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="footer-copyright-center">
                &copy; 2026 Sinemle Pratik Yaşam. Her Hakkı Saklıdır.
            </div>
        </div>
    </div>
</footer>
<?php
$searchDataFile = BASE_DIR . '/assets/js/search-data.js';
$searchDataVer = file_exists($searchDataFile) ? filemtime($searchDataFile) : time();
$mainMinFile = BASE_DIR . '/assets/js/main.min.js';
$mainSrcFile = BASE_DIR . '/assets/js/main.js';
$mainJsUrl = file_exists($mainMinFile)
    ? asset('js/main.min.js') . '?v=' . filemtime($mainMinFile)
    : asset('js/main.js') . '?v=' . filemtime($mainSrcFile);
?>
<script src="<?= asset('js/search-data.js') ?>?v=<?= $searchDataVer ?>" defer></script>
<?php if (!empty($needsSlider)): ?>
<script src="<?= asset('vendor/splide/splide.min.js') ?>" defer></script>
<?php endif; ?>
<?php if (!empty($needsLightbox)): ?>
<script src="<?= asset('vendor/glightbox/glightbox.min.js') ?>" defer></script>
<?php endif; ?>
<script src="<?= e($mainJsUrl) ?>" defer></script>
</body>
</html>

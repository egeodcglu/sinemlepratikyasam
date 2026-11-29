<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Teslimat & Kullanım Koşulları';
$pageDesc = 'Sinemle Pratik Yaşam şehir içi elden teslimat süreci ve vitrin ürün kataloğu kullanım bilgilendirmesi.';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="mainContent" class="page-legal">
    <section class="section-catalog-header">
        <div class="container">
            <h1 class="catalog-main-title">Teslimat ve Kullanım Bilgilendirmesi</h1>
            <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 6px;">
                Son Güncelleme: Kasım 2026
            </p>
        </div>
    </section>

    <section class="section-wrap">
        <div class="container">
            <div class="legal-content-card">
                <section class="legal-block">
                    <h2 class="legal-block-title">1. Vitrin Kataloğu Niteliği</h2>
                    <p class="legal-text">
                        Sinemle Pratik Yaşam web sitesi, ev ve mutfak düzenleme ürünlerinin sergilendiği bir dijital ürün vitrin kataloğudur. Sitemizde sanal alışveriş sepeti veya doğrudan online ödeme alma modülü bulunmamaktadır.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">2. Ürün ve Stok Sorgulama</h2>
                    <p class="legal-text">
                        Kataloğumuzda yer alan ürünlerin stok durumları düzenli olarak güncellenmektedir. Güncel stok bilgisi ve ürün detayları için ürün sayfalarında yer alan WhatsApp butonu üzerinden doğrudan bizimle iletişime geçebilirsiniz.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">3. Şehir İçi Elden Teslimat Modeli</h2>
                    <p class="legal-text">
                        İşletmemiz, tüm ürünleri yerel ölçekte doğrudan kendi depomuzdan randevulu elden teslim etme prensibiyle sunmaktadır:
                    </p>
                    <ul class="legal-list">
                        <li>WhatsApp üzerinden ürün mutabakatı sağlandıktan sonra alıcı ve satıcı için uygun bir gün ve saat belirlenir.</li>
                        <li>Alıcı, ürünü teslim alırken fiziki olarak inceleme, malzeme kalitesini ve sağlamlığını kontrol etme hakkına sahiptir.</li>
                        <li>Ürünün kontrol edilip onaylanmasının ardından teslimat tamamlanır.</li>
                    </ul>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">4. İptal ve Değişim Esasları</h2>
                    <p class="legal-text">
                        Elden teslimat esnasında ürünü beğenmemeniz veya dolabınıza uymadığını fark etmeniz durumunda teslimatı hiçbir yükümlülük olmaksızın iptal edebilirsiniz. Teslim sonrasında ise kullanılmamış ve hasar görmemiş ürünler için WhatsApp hattımız üzerinden ivedilikle görüşerek değişim imkânı sağlanabilmektedir.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">5. Bilgi Hattı</h2>
                    <p class="legal-text">
                        Teslimat randevunuz veya ürünlerle ilgili her türlü sorunuz için <strong><?= e(WHATSAPP_DISPLAY) ?></strong> numaralı WhatsApp hattımızdan<?php if (SHOW_EMAIL): ?> veya <strong><?= e(CONTACT_EMAIL) ?></strong> adresimizden<?php endif; ?> bize ulaşabilirsiniz.
                    </p>
                </section>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';

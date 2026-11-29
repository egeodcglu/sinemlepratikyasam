<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Gizlilik Politikası & KVKK';
$pageDesc = 'Sinemle Pratik Yaşam gizlilik ve kişisel verilerin korunması aydınlatma metni.';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="mainContent" class="page-legal">
    <section class="section-catalog-header">
        <div class="container">
            <h1 class="catalog-main-title">Gizlilik Politikası ve Kişisel Verilerin Korunması</h1>
            <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 6px;">
                Son Güncelleme: Kasım 2026
            </p>
        </div>
    </section>

    <section class="section-wrap">
        <div class="container">
            <div class="legal-content-card">
                <section class="legal-block">
                    <h2 class="legal-block-title">1. Genel Bilgilendirme</h2>
                    <p class="legal-text">
                        Sinemle Pratik Yaşam olarak ziyaretçilerimizin ve müşterilerimizin mahremiyetine ve kişisel verilerinin güvenliğine en üst düzeyde önem veriyoruz. Bu metin, web sitemizi ziyaret ettiğinizde veya bizimle iletişim kurduğunuzda hangi verilerin nasıl işlendiğini açıklamak amacıyla hazırlanmıştır.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">2. Ödeme ve Kart Bilgileri Güvencesi</h2>
                    <p class="legal-text">
                        Web sitemiz bir çevrim içi ödeme platformu veya sanal pos altyapısı barındırmamaktadır. Sitemiz üzerinden hiçbir şekilde kredi kartı, banka kartı veya finansal hesap bilgisi talep edilmez ve sistemlerimizde bu tür veriler kesinlikle saklanmaz.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">3. İşlenen Kişisel Veriler</h2>
                    <p class="legal-text">
                        Doğrudan WhatsApp hattımız aracılığıyla bizimle paylaştığınız iletişim bilgileri yalnızca aşağıdaki amaçlarla işlenir:
                    </p>
                    <ul class="legal-list">
                        <li>Talep ettiğiniz ürün hakkında güncel stok bilgisi iletmek,</li>
                        <li>Ürün özellikleri, kullanım detayları ve danışmanlık desteği sağlamak,</li>
                        <li>Teslimat planlamasını yapmak ve teyit etmek,</li>
                        <li>İlettiğiniz soru ve önerilere geri dönüş sağlamak.</li>
                    </ul>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">4. Verilerin Üçüncü Kişilerle Paylaşımı</h2>
                    <p class="legal-text">
                        Bizimle paylaştığınız iletişim verileri hiçbir koşulda ticari amaçlarla üçüncü şahıslara, reklam ağlarına veya aracı kurumlara satılmaz veya devredilmez. Yalnızca yasal bir zorunluluk doğması durumunda yetkili adli mercilerle kanun çerçevesinde paylaşılabilir.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">5. Çerezler ve Tarayıcı Verileri</h2>
                    <p class="legal-text">
                        Web sitemiz, yalnızca temel oturum güvenliği (CSRF koruması) ve kullanıcı deneyimini kesintisiz kılmak için zorunlu teknik çerezleri kullanır. Takip veya reklam hedeflemesi amacıyla üçüncü taraf profilleme çerezleri kullanılmaz.
                    </p>
                </section>

                <section class="legal-block">
                    <h2 class="legal-block-title">6. İletişim &amp; Haklarınız</h2>
                    <p class="legal-text">
                        6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) kapsamındaki haklarınız ve verilerinizin silinmesi talepleri için bize dilediğiniz zaman<?php if (SHOW_EMAIL): ?> <strong><?= e(CONTACT_EMAIL) ?></strong> e-posta adresimizden veya<?php endif; ?> WhatsApp hattımızdan (<strong><?= e(WHATSAPP_DISPLAY) ?></strong>) ulaşabilirsiniz.
                    </p>
                </section>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';


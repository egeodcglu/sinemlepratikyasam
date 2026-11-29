<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = SHOW_CONTACT_SECTION ? 'İletişim' : 'WhatsApp Bilgi Hattı';
$pageDesc = SHOW_CONTACT_SECTION
    ? 'Sinemle Pratik Yaşam ile iletişime geçin. WhatsApp, e-posta veya mesaj formumuz üzerinden doğrudan bize ulaşabilir, dilediğiniz zaman yazabilirsiniz.'
    : 'Sinemle Pratik Yaşam ürün kataloğu hakkında WhatsApp üzerinden doğrudan bilgi alabilirsiniz.';

$errors = [];
$formSuccess = false;
$formData = [
    'name' => '',
    'phone' => '',
    'email' => '',
    'subject' => '',
    'message' => ''
];

if (isset($_SESSION['contact_success'])) {
    $formSuccess = true;
    unset($_SESSION['contact_success']);
}

if (SHOW_CONTACT_SECTION && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (empty($submittedToken) || !hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $errors[] = 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    }

    if (!empty($_POST['hp_field'])) {
        $errors[] = 'İşlem engellendi.';
    }

    $formData['name'] = trim((string)($_POST['name'] ?? ''));
    $formData['phone'] = trim((string)($_POST['phone'] ?? ''));
    $formData['email'] = trim((string)($_POST['email'] ?? ''));
    $formData['subject'] = trim((string)($_POST['subject'] ?? ''));
    $formData['message'] = trim((string)($_POST['message'] ?? ''));

    if (empty($formData['name']) || mb_strlen($formData['name'], 'UTF-8') < 2) {
        $errors[] = 'Lütfen geçerli bir isim ve soyisim giriniz.';
    }

    $cleanedPhone = preg_replace('/\D/', '', $formData['phone']);
    if (empty($cleanedPhone) || strlen($cleanedPhone) < 7) {
        $errors[] = 'Hızlı geri dönüş sağlayabilmemiz için lütfen telefon numaranızı belirtiniz.';
    }

    if (!empty($formData['email']) && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Lütfen geçerli bir e-posta adresi yazınız veya bu alanı boş bırakınız.';
    }

    if (empty($formData['subject'])) {
        $errors[] = 'Lütfen bir konu başlığı seçiniz.';
    }

    if (empty($errors)) {
        try {
            $pdo = getDbConnection();
            if ($pdo) {
                $pdo->exec("CREATE TABLE IF NOT EXISTS `contact_messages` (
                    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `sender_name` VARCHAR(120) NOT NULL,
                    `sender_email` VARCHAR(140) NOT NULL,
                    `sender_phone` VARCHAR(40) NULL,
                    `subject` VARCHAR(200) NOT NULL,
                    `message` TEXT NOT NULL,
                    `ip_address` VARCHAR(45) NULL,
                    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX `idx_messages_read` (`is_read`),
                    INDEX `idx_messages_created` (`created_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

                $stmt = $pdo->prepare("INSERT INTO `contact_messages` 
                    (`sender_name`, `sender_email`, `sender_phone`, `subject`, `message`, `ip_address`) 
                    VALUES (?, ?, ?, ?, ?, ?)");
                
                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $stmt->execute([
                    $formData['name'],
                    $formData['email'],
                    $formData['phone'],
                    $formData['subject'],
                    $formData['message'],
                    $ip
                ]);
            }
        } catch (Throwable $t) {
        }

        $_SESSION['contact_success'] = true;
        header('Location: contact.php?status=success');
        exit;
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'success') {
    $formSuccess = true;
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="mainContent" class="page-contact">
    <?php if (!SHOW_CONTACT_SECTION): ?>
    <section class="section-catalog-header">
        <div class="container">
            <div class="contact-header-wrap" style="text-align: center;">
                <h1 class="catalog-main-title">WhatsApp Bilgi Hattı</h1>
            </div>
        </div>
    </section>

    <section class="section-wrap">
        <div class="container">
            <div class="boutique-contact-banner">
                <div class="boutique-contact-content">
                    <h2 class="boutique-contact-title">WhatsApp Üzerinden Doğrudan Bilgi Alın</h2>
                    <p class="boutique-contact-desc">
                        Ürünlerimiz hakkında bilgi almak ve detaylı görüşme yapmak için yalnızca WhatsApp hattımız üzerinden bize yazabilirsiniz.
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
    <?php else: ?>
    <section class="section-catalog-header">
        <div class="container">
            <div class="contact-header-wrap" style="text-align: center;">
                <h1 class="catalog-main-title">İletişim</h1>
            </div>
        </div>
    </section>

    <section class="section-wrap">
        <div class="container">
            <div class="contact-layout-grid">
                <div class="contact-cards-col">
                    <div class="contact-direct-card contact-card-featured">
                        <h2 class="contact-card-title">En Hızlı İletişim Kanalımız</h2>
                        <p class="contact-card-desc">
                            Ürün detayları, kullanım kolaylığı, ek fotoğraflar ve sipariş için doğrudan WhatsApp hattımızdan bize dilediğiniz zaman yazabilirsiniz.
                        </p>
                        <a href="<?= e(buildWhatsAppLink()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-block" style="padding: 13px 20px; font-weight: 600; justify-content: center; min-height: 48px; border-radius: 6px;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/>
                            </svg>
                            <span>WhatsApp ile Yazın: <?= e(WHATSAPP_DISPLAY) ?></span>
                        </a>
                    </div>

                    <div class="contact-info-list-card">
                        <h2 class="contact-card-title" style="margin-bottom: 20px;">İletişim Bilgileri</h2>

                        <div class="contact-info-entry">
                            <div class="contact-icon-bubble">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-entry-label">Telefon &amp; WhatsApp</div>
                                <div class="contact-entry-val">
                                    <a href="tel:<?= e(str_replace([' ', '(', ')', '-'], '', WHATSAPP_DISPLAY)) ?>"><?= e(WHATSAPP_DISPLAY) ?></a>
                                </div>
                            </div>
                        </div>

                        <div class="contact-info-entry">
                            <div class="contact-icon-bubble">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-entry-label">E-Posta Adresi</div>
                                <div class="contact-entry-val"><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></div>
                            </div>
                        </div>

                        <div class="contact-info-entry">
                            <div class="contact-icon-bubble">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-entry-label">Teslimat Notu</div>
                                <div class="contact-entry-val" style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.45;">
                                    Sipariş ve ürün teslimatları, WhatsApp üzerinden karşılıklı teyit edilen randevu saatine göre elden teslim edilmektedir.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-form-col">
                    <div class="contact-form-card">
                        <div class="contact-form-head">
                            <h2 class="contact-card-title">Bize Mesaj Gönderin</h2>
                            <p class="contact-card-desc">
                                İletişim formu üzerinden gönderdiğiniz mesajlar doğrudan veritabanımıza kaydedilir. En kısa sürede sizinle iletişime geçeriz.
                            </p>
                        </div>

                        <?php if ($formSuccess): ?>
                            <div class="form-feedback-alert alert-success" id="contactSuccessAlert" role="alert">
                                <div class="alert-icon">✓</div>
                                <div style="flex: 1;">
                                    <div class="alert-title">Mesajınız Alındı</div>
                                    <div class="alert-body">
                                        Mesajınız başarıyla iletildi. En kısa sürede size geri dönüş yapacağız.
                                    </div>
                                </div>
                                <button type="button" class="alert-dismiss-btn" aria-label="Kapat" onclick="this.parentElement.remove()">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form action="contact.php" method="POST" class="contact-actual-form">
                            <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
                            <div style="display: none;" aria-hidden="true">
                                <label for="hp_field">Bu alanı boş bırakın</label>
                                <input type="text" name="hp_field" id="hp_field" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-row-dual">
                                <div class="form-group">
                                    <label for="contact_name" class="form-label">Adınız Soyadınız <span class="req-star">*</span></label>
                                    <input type="text" name="name" id="contact_name" class="form-input" required minlength="2" value="<?= e($formData['name']) ?>">
                                </div>

                                <div class="form-group">
                                    <label for="contact_phone" class="form-label">Telefon Numaranız <span class="req-star">*</span></label>
                                    <input type="tel" name="phone" id="contact_phone" class="form-input" required inputmode="numeric" maxlength="14" placeholder="--- --- -- --" value="" autocomplete="tel">
                                </div>
                            </div>

                            <div class="form-row-dual">
                                <div class="form-group">
                                    <label for="contact_email" class="form-label">E-Posta Adresiniz</label>
                                    <input type="email" name="email" id="contact_email" class="form-input" placeholder="ornek@alanadi.com" value="">
                                </div>

                                <div class="form-group">
                                    <label for="contact_subject" class="form-label">Konu Başlığı <span class="req-star">*</span></label>
                                    <select name="subject" id="contact_subject" class="form-select" required>
                                        <option value="">Lütfen seçiniz...</option>
                                        <option value="Fiyat ve Stok Bilgisi" <?= $formData['subject'] === 'Fiyat ve Stok Bilgisi' ? 'selected' : '' ?>>Fiyat ve Stok Bilgisi</option>
                                        <option value="Ürün ve Kullanım Danışmanlığı" <?= $formData['subject'] === 'Ürün ve Kullanım Danışmanlığı' ? 'selected' : '' ?>>Ürün ve Kullanım Danışmanlığı</option>
                                        <option value="Sipariş ve Teslimat" <?= $formData['subject'] === 'Sipariş ve Teslimat' ? 'selected' : '' ?>>Sipariş ve Teslimat</option>
                                        <option value="Diğer Sorular" <?= $formData['subject'] === 'Diğer Sorular' ? 'selected' : '' ?>>Diğer Sorular</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="contact_message" class="form-label">Mesajınız <span style="font-weight: 400; color: var(--color-text-muted); font-size: 0.775rem;">(İsteğe bağlı)</span></label>
                                <textarea name="message" id="contact_message" rows="5" class="form-textarea"><?= e($formData['message']) ?></textarea>
                            </div>

                            <div class="form-submit-row">
                                <button type="submit" class="btn btn-primary">Gönder</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';

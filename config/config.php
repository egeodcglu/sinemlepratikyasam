<?php
if (!defined('APP_INIT')) {
    define('APP_INIT', true);
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

define('SITE_NAME', 'Sinemle Pratik Yaşam');
define('SITE_TAGLINE', 'Ev, Mutfak ve Pratik Yaşam Çözümleri');
define('SITE_DESCRIPTION', 'Ev ve mutfağınız için hayatı kolaylaştıran, kaliteli ve fonksiyonel düzenleyiciler. Doğrudan stoktan hızlı teslimat.');

define('WHATSAPP_PHONE', '905301783454');
define('WHATSAPP_DISPLAY', '+90 530 178 34 54');
define('WHATSAPP_URL', 'https://wa.me/' . WHATSAPP_PHONE);
define('CONTACT_EMAIL', 'bilgi@sinemlepratikyasam.com');
define('INSTAGRAM_HANDLE', '@ayse_sinem_odacioglu');
define('INSTAGRAM_URL', 'https://instagram.com/ayse_sinem_odacioglu');
define('WORKING_HOURS', 'Pazartesi - Cumartesi: 09:30 - 18:30');
define('SHIPPING_INFO', 'Şehir İçi Elden Teslimat');

// Geçici Yayın Özellik Yönetimi (Kalıcı yayında true yapılabilir)
if (!defined('SHOW_PRICES')) define('SHOW_PRICES', false);
if (!defined('SHOW_REVIEWS')) define('SHOW_REVIEWS', false);
if (!defined('SHOW_RATINGS')) define('SHOW_RATINGS', false);
if (!defined('SHOW_PRODUCT_QA')) define('SHOW_PRODUCT_QA', false);
if (!defined('SHOW_CONTACT_SECTION')) define('SHOW_CONTACT_SECTION', false);
if (!defined('SHOW_EMAIL')) define('SHOW_EMAIL', false);
if (!defined('SHOW_PRODUCT_BADGES')) define('SHOW_PRODUCT_BADGES', false);

define('BASE_DIR', dirname(__DIR__));
define('UPLOADS_DIR', BASE_DIR . DIRECTORY_SEPARATOR . 'uploads');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (php_sapi_name() === 'cli' || empty($_SERVER['SCRIPT_NAME'])) {
    $baseUrl = 'http://localhost/sinemlepratikyasam';
} else {
    $relPath = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $scriptDirReal = isset($_SERVER['SCRIPT_FILENAME']) ? realpath(dirname($_SERVER['SCRIPT_FILENAME'])) : false;
    $adminDirReal = realpath(BASE_DIR . DIRECTORY_SEPARATOR . 'admin');
    if ($scriptDirReal && $adminDirReal && strcasecmp($scriptDirReal, $adminDirReal) === 0) {
        if ($relPath === 'admin') {
            $relPath = '';
        } elseif (str_ends_with($relPath, '/admin')) {
            $relPath = substr($relPath, 0, -6);
        }
    }
    $baseUrl = rtrim($protocol . $host . ($relPath === '' ? '' : '/' . $relPath), '/');
}
define('BASE_URL', $baseUrl);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
define('CSRF_TOKEN', $_SESSION['csrf_token']);

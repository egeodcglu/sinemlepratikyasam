<?php
if (!defined('APP_INIT')) {
    exit('Doğrudan erişim engellendi.');
}

// Bu dosyayı config/database.php olarak kopyalayıp yerel veritabanı bilgilerinizi giriniz.
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'sinemlepratikyasam_db';
$dbUser = getenv('DB_USER') ?: 'YOUR_DB_USER';
$dbPass = getenv('DB_PASS') ?: '';
$dbCharset = 'utf8mb4';

$pdo = null;

try {
    if (extension_loaded('pdo_mysql')) {
        $dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ];
        if (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
            $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET NAMES {$dbCharset} COLLATE {$dbCharset}_unicode_ci";
        }
        $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
    }
} catch (PDOException $e) {
    $pdo = null;
    error_log("Veritabanı bağlantı notu: " . $e->getMessage());
}

function getDB(): ?PDO {
    global $pdo;
    return $pdo;
}

function getDbConnection(): ?PDO {
    return getDB();
}

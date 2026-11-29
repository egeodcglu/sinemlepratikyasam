<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$error = '';
if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(CSRF_TOKEN, $token)) {
        $error = 'Güvenlik doğrulaması başarısız oldu.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        if (adminLogin($username, $password)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli Girişi | <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <style>
        .admin-login-body {
            background-color: #f6f4ee;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .admin-login-card {
            background: #ffffff;
            border: 1px solid #e2ddd4;
            border-radius: var(--radius-md);
            padding: 36px 32px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }
        .admin-login-head {
            text-align: center;
            margin-bottom: 24px;
        }
        .admin-login-head img {
            height: 38px;
            margin-bottom: 12px;
        }
        .admin-login-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--color-text-main);
        }
        .admin-login-sub {
            font-size: 0.8rem;
            color: var(--color-text-muted);
            margin-top: 4px;
        }
        .admin-field {
            margin-bottom: 16px;
        }
        .admin-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--color-text-main);
            margin-bottom: 6px;
        }
        .admin-input {
            width: 100%;
            height: 40px;
            border: 1px solid #d5cfc4;
            border-radius: var(--radius-sm);
            padding: 0 12px;
            font-size: 0.875rem;
            color: var(--color-text-main);
            outline: none;
            transition: border-color 0.16s ease;
        }
        .admin-input:focus {
            border-color: var(--color-brand);
            box-shadow: 0 0 0 2px rgba(45,90,67,0.1);
        }
        .admin-error-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            margin-bottom: 16px;
        }
        .admin-hint {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #f0ede8;
            font-size: 0.75rem;
            color: #717a74;
            text-align: center;
        }
        @media (max-width: 480px) {
            .admin-login-body {
                padding: 16px;
            }
            .admin-login-card {
                padding: 28px 20px;
            }
            .admin-input {
                height: 44px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body class="admin-login-body">
    <div class="admin-login-card">
        <div class="admin-login-head">
            <img src="<?= asset('images/logo.svg') ?>" alt="<?= e(SITE_NAME) ?>">
            <h1 class="admin-login-title">Yönetim Paneli Girişi</h1>
            <p class="admin-login-sub">Ürün ve katalog yönetimi</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="admin-error-box"><?= e($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF_TOKEN) ?>">
            
            <div class="admin-field">
                <label class="admin-label" for="username">Kullanıcı Adı</label>
                <input type="text" id="username" name="username" class="admin-input" required autofocus autocomplete="username" placeholder="admin">
            </div>

            <div class="admin-field">
                <label class="admin-label" for="password">Şifre</label>
                <input type="password" id="password" name="password" class="admin-input" required autocomplete="current-password" placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="width: 100%; height: 42px; margin-top: 8px;">
                Giriş Yap
            </button>
        </form>

        <div class="admin-hint">
            Yönetici hesabınızla güvenli giriş yapınız.
            <div style="margin-top: 6px;">
                <a href="../index.php" style="color: var(--color-brand); text-decoration: none;">&larr; Siteye Geri Dön</a>
            </div>
        </div>
    </div>
</body>
</html>


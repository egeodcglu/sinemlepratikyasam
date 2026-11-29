<?php
require_once __DIR__ . '/auth_check.php';
$adminCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($adminTitle) ? e($adminTitle) . ' | Yönetim Paneli' : 'Yönetim Paneli | ' . e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <style>
        .admin-layout {
            background-color: #f7f6f2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-nav-bar {
            background: #ffffff;
            border-bottom: 1px solid #e5e0d8;
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .admin-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .admin-nav-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .admin-logo-link {
            display: inline-flex;
            align-items: center;
        }
        .admin-logo-img {
            height: 32px;
            width: auto;
        }
        .admin-mobile-controls {
            display: none;
            align-items: center;
            gap: 8px;
        }
        .admin-menu-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid #d5cfc4;
            border-radius: var(--radius-sm);
            background: #ffffff;
            color: var(--color-text-main);
            cursor: pointer;
        }
        .admin-nav-menu {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
            gap: 16px;
        }
        .admin-links {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
        }
        .admin-link {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #4a544e;
            text-decoration: none;
            border-radius: var(--radius-sm);
            transition: all 0.16s ease;
            white-space: nowrap;
        }
        .admin-link:hover, .admin-link.active {
            background-color: var(--color-brand-soft);
            color: var(--color-brand);
        }
        .admin-nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .admin-user-pill {
            font-size: 0.8rem;
            color: #555e59;
            background: #f0eee8;
            padding: 5px 11px;
            border-radius: 20px;
            white-space: nowrap;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .admin-body-wrap {
            padding: 28px 0 40px;
            flex: 1;
        }
        .admin-page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .admin-page-title {
            font-size: clamp(1.3rem, 3.5vw, 1.6rem);
            font-weight: 700;
            color: var(--color-text-main);
            margin-bottom: 4px;
            line-height: 1.25;
        }
        .admin-page-sub {
            font-size: 0.875rem;
            color: var(--color-text-muted);
            line-height: 1.5;
        }
        .admin-page-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .admin-card {
            background: #ffffff;
            border: 1px solid #e5e0d8;
            border-radius: var(--radius-md);
            padding: 24px 28px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.02);
            margin-bottom: 24px;
        }
        .admin-card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .admin-form-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 28px;
            align-items: start;
        }
        .admin-form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .admin-filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }
        .admin-filter-search {
            flex: 1;
            min-width: 220px;
            padding: 9px 14px;
            border: 1px solid #d5cfc4;
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            outline: none;
            min-height: 40px;
        }
        .admin-filter-select {
            padding: 9px 12px;
            border: 1px solid #d5cfc4;
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            background: #ffffff;
            outline: none;
            min-height: 40px;
        }
        .admin-filter-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .admin-field-ctrl {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d5cfc4;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            background: #ffffff;
            outline: none;
            font-family: inherit;
        }
        .admin-field-ctrl:focus,
        .admin-filter-search:focus,
        .admin-filter-select:focus {
            border-color: var(--color-brand);
        }
        .admin-table-wrap {
            overflow-x: auto;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .admin-table th {
            text-align: left;
            padding: 12px 14px;
            background: #fbfaf7;
            border-bottom: 2px solid #e8e3d9;
            color: var(--color-text-main);
            font-weight: 700;
            font-size: 0.775rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .admin-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #f0ede6;
            vertical-align: middle;
        }
        .admin-table tr:hover td {
            background-color: #faf9f6;
        }
        .admin-thumb {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #f4f2ec;
            border-radius: var(--radius-sm);
            border: 1px solid #e5e0d8;
            padding: 4px;
        }
        .admin-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 4px;
            line-height: 1.4;
        }
        .admin-badge-success { background: #dcfce7; color: #166534; }
        .admin-badge-warning { background: #fef3c7; color: #92400e; }
        .admin-badge-muted { background: #f3f4f6; color: #4b5563; }
        .admin-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 0.775rem;
            font-weight: 600;
            padding: 6px 11px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            border: 1px solid #d5cfc4;
            color: var(--color-text-main);
            background: #ffffff;
            transition: all 0.16s ease;
            white-space: nowrap;
        }
        .admin-action-btn:hover {
            border-color: var(--color-brand);
            color: var(--color-brand);
            background: #f7f5f0;
        }
        .admin-action-btn.danger:hover {
            border-color: #dc2626;
            color: #dc2626;
            background: #fef2f2;
        }
        .btn-outline {
            background: #ffffff;
            color: var(--color-text-main);
            border: 1px solid #d5cfc4;
        }
        .btn-outline:hover {
            border-color: var(--color-brand);
            color: var(--color-brand);
            background: #f7f5f0;
        }
        .admin-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            font-size: 0.85rem;
        }
        .admin-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            font-size: 0.85rem;
        }
        .admin-grid-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e0d8;
            border-radius: var(--radius-md);
            padding: 20px;
        }
        .stat-val {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--color-text-main);
            margin-bottom: 4px;
            line-height: 1.15;
        }
        .stat-label {
            font-size: 0.8rem;
            color: var(--color-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .admin-approve-form {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .admin-approve-input {
            width: 92px;
            padding: 6px 8px;
            border: 1px solid var(--color-brand);
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--color-brand);
            min-height: 36px;
        }
        .admin-info-banner {
            border-left: 4px solid var(--color-brand);
            background: #fcfbf8;
        }
        .admin-info-banner-inner {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        @media (max-width: 960px) {
            .admin-nav-bar {
                padding: 8px 0;
            }
            .admin-nav-inner {
                flex-direction: column;
                align-items: stretch;
                gap: 0;
            }
            .admin-nav-top {
                width: 100%;
                min-height: 44px;
            }
            .admin-logo-img {
                height: 28px;
            }
            .admin-mobile-controls {
                display: flex;
            }
            .admin-nav-menu {
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                padding-top: 12px;
                margin-top: 10px;
                border-top: 1px solid #ede9e0;
            }
            .admin-nav-menu.is-open {
                display: flex;
            }
            .admin-links {
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }
            .admin-link {
                width: 100%;
                min-height: 42px;
                padding: 10px 12px;
                font-size: 0.9rem;
            }
            .admin-user-pill-desktop {
                display: none;
            }
            .admin-nav-right {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                padding-top: 10px;
                border-top: 1px solid #f0ede6;
            }
            .admin-nav-right .admin-action-btn {
                min-height: 42px;
                font-size: 0.85rem;
            }
            .admin-grid-stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .admin-form-layout {
                grid-template-columns: 1fr;
                gap: 18px;
            }
        }

        @media (max-width: 768px) {
            .admin-body-wrap {
                padding: 18px 0 32px;
            }
            .admin-card {
                padding: 16px;
                margin-bottom: 16px;
            }
            .admin-card-table-shell {
                background: transparent;
                border: none;
                box-shadow: none;
                padding: 0;
            }
            .admin-table-wrap {
                overflow: visible;
            }
            .admin-table.admin-table-cards thead {
                display: none;
            }
            .admin-table.admin-table-cards tbody {
                display: block;
                width: 100%;
            }
            .admin-table.admin-table-cards tr:not(.admin-empty-row) {
                display: grid;
                grid-template-columns: 56px minmax(0, 1fr);
                gap: 10px 12px;
                align-items: start;
                background: #ffffff;
                border: 1px solid #e5e0d8;
                border-radius: var(--radius-md);
                padding: 14px;
                margin-bottom: 12px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            }
            .admin-table.admin-table-cards tr:not(.admin-empty-row):last-child {
                margin-bottom: 0;
            }
            .admin-table.admin-table-cards tr:hover td {
                background-color: transparent;
            }
            .admin-table.admin-table-cards td {
                padding: 0;
                border-bottom: none;
                min-width: 0;
            }
            .admin-table.admin-table-cards td.col-thumb {
                grid-column: 1;
                grid-row: 1;
            }
            .admin-table.admin-table-cards td.col-thumb .admin-thumb {
                width: 56px;
                height: 56px;
            }
            .admin-table.admin-table-cards td.col-main {
                grid-column: 2;
                grid-row: 1;
                word-break: break-word;
            }
            .admin-table.admin-table-cards td.col-meta {
                grid-column: 1 / -1;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding-top: 9px;
                border-top: 1px solid #f0ede6;
            }
            .admin-table.admin-table-cards td.col-meta::before {
                content: attr(data-label);
                font-size: 0.72rem;
                font-weight: 700;
                color: var(--color-text-muted);
                text-transform: uppercase;
                letter-spacing: 0.4px;
                flex-shrink: 0;
            }
            .admin-table.admin-table-cards td.col-meta > * {
                text-align: right;
            }
            .admin-table.admin-table-cards td.col-approval {
                grid-column: 1 / -1;
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
                padding-top: 10px;
                border-top: 1px solid #f0ede6;
            }
            .admin-table.admin-table-cards td.col-approval::before {
                content: attr(data-label);
                font-size: 0.72rem;
                font-weight: 700;
                color: var(--color-text-muted);
                text-transform: uppercase;
                letter-spacing: 0.4px;
            }
            .admin-table.admin-table-cards td.col-approval .admin-approve-form {
                display: flex;
                width: 100%;
                gap: 8px;
            }
            .admin-table.admin-table-cards td.col-approval .admin-approve-input {
                flex: 1;
                min-width: 0;
                min-height: 40px;
                font-size: 1rem;
            }
            .admin-table.admin-table-cards td.col-approval .btn {
                min-height: 40px;
            }
            .admin-table.admin-table-cards td.col-actions {
                grid-column: 1 / -1;
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                padding-top: 10px;
                border-top: 1px solid #f0ede6;
                text-align: left !important;
                white-space: normal !important;
            }
            .admin-table.admin-table-cards td.col-actions .admin-action-btn {
                flex: 1;
                min-width: 82px;
                min-height: 38px;
                padding: 8px 10px;
            }
            .admin-table.admin-table-cards tr.admin-empty-row {
                display: block;
                background: #ffffff;
                border: 1px solid #e5e0d8;
                border-radius: var(--radius-md);
            }
            .admin-table.admin-table-cards tr.admin-empty-row td {
                display: block;
                width: 100%;
            }
            .admin-filter-form {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            .admin-filter-search {
                grid-column: 1 / -1;
                min-width: 0;
                width: 100%;
                min-height: 42px;
                font-size: 16px;
            }
            .admin-filter-select {
                min-width: 0;
                width: 100%;
                min-height: 42px;
                font-size: 14px;
            }
            .admin-filter-actions {
                grid-column: 1 / -1;
                width: 100%;
            }
            .admin-filter-actions .btn,
            .admin-filter-actions .admin-action-btn {
                flex: 1;
                min-height: 42px;
            }
        }

        @media (max-width: 640px) {
            .admin-page-head {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 18px;
            }
            .admin-page-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .admin-page-actions .btn {
                width: 100%;
                min-height: 42px;
                padding: 8px 10px !important;
                font-size: 0.82rem !important;
            }
            .admin-grid-stats {
                gap: 10px;
                margin-bottom: 16px;
            }
            .stat-card {
                padding: 14px;
            }
            .stat-val {
                font-size: 1.45rem;
            }
            .stat-label {
                font-size: 0.72rem;
            }
            .admin-form-row-2 {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .admin-field-ctrl {
                font-size: 16px;
                min-height: 42px;
            }
            .admin-info-banner-inner {
                gap: 10px;
            }
        }

        @media (max-width: 380px) {
            .admin-page-actions,
            .admin-filter-form {
                grid-template-columns: 1fr;
            }
            .admin-user-pill {
                max-width: 115px;
                font-size: 0.74rem;
                padding: 4px 8px;
            }
        }
    </style>
</head>
<body class="admin-layout">
    <header class="admin-nav-bar">
        <div class="container">
            <div class="admin-nav-inner">
                <div class="admin-nav-top">
                    <a href="index.php" class="admin-logo-link">
                        <img src="<?= asset('images/logo.svg') ?>" alt="<?= e(SITE_NAME) ?>" class="admin-logo-img">
                    </a>
                    <div class="admin-mobile-controls">
                        <span class="admin-user-pill"><?= e($_SESSION['admin_name'] ?? 'Yönetici') ?></span>
                        <button type="button" class="admin-menu-toggle" id="adminNavToggle" aria-label="Yönetim Menüsünü Aç" aria-expanded="false">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="admin-nav-menu" id="adminNavMenu">
                    <ul class="admin-links">
                        <li><a href="index.php" class="admin-link <?= $adminCurrentPage === 'index.php' ? 'active' : '' ?>">Genel Bakış</a></li>
                        <li><a href="products.php" class="admin-link <?= $adminCurrentPage === 'products.php' ? 'active' : '' ?>">Ürün Kataloğu</a></li>
                        <li><a href="product-edit.php" class="admin-link <?= $adminCurrentPage === 'product-edit.php' ? 'active' : '' ?>">+ Yeni Ürün Ekle</a></li>
                        <li><a href="import.php" class="admin-link <?= $adminCurrentPage === 'import.php' ? 'active' : '' ?>">Ürün İçe Aktarma / Taslaklar</a></li>
                    </ul>
                    <div class="admin-nav-right">
                        <span class="admin-user-pill admin-user-pill-desktop"><?= e($_SESSION['admin_name'] ?? 'Yönetici') ?></span>
                        <a href="../index.php" target="_blank" class="admin-action-btn">Siteyi Gör &rarr;</a>
                        <a href="logout.php" class="admin-action-btn danger">Çıkış</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="admin-body-wrap">
        <div class="container">


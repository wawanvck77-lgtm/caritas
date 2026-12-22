<?php
$CCODE = "57";
$COUNTRY_NAME = "Colombia";
$COUNTRY_FLAG = "🇨🇴";

// Isi saat sudah live
$PUBLIC_PORTAL_URL = "https://portalcaritaspastoral.up.railway.app/";
$PUBLIC_BANNER_URL = "https://portalcaritaspastoral.up.railway.app/";

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$currentUrl = $PUBLIC_PORTAL_URL !== "" ? $PUBLIC_PORTAL_URL : ($scheme . "://" . $host . $requestUri);

$basePath = rtrim(dirname($requestUri), '/\\');
$basePath = ($basePath === '' || $basePath === '.') ? '' : $basePath;
$ogImageUrl = $PUBLIC_BANNER_URL !== "" ? $PUBLIC_BANNER_URL : ($scheme . "://" . $host . $basePath . "/images/gambarsend.jpeg"); // disini ganti dengan gambar yang baru
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastoral Social Cáritas Colombiana</title>
    <meta name="robots" content="noindex,nofollow">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_CO">
    <meta property="og:title" content="Pastoral Social Cáritas Colombiana — Bendición navideña">
    <meta property="og:description"
        content="Consulte su elegibilidad para ayuda humanitaria y apoyo familiar. Siga los requisitos oficiales.">
    <meta property="og:url" content="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8') ?>">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --caritas-red: #A3111A;
            --caritas-dark-red: #730B11;
            --caritas-teal: #083D3C;
            --bg-beige: #F4EBEB;
            --text-dark: #333333;
        }

        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #ffffff;
            color: var(--text-dark);
        }

        .main-navbar {
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            position: sticky;
            top: 0;
            z-index: 200;
        }

        .main-navbar .navbar-brand-box {
            display: flex;
            align-items: center;
        }

        .main-navbar img.logo {
            height: 54px;
            width: auto;
            object-fit: contain;
        }

        .menu-toggle {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            cursor: pointer;
            border: none;
            background: transparent;
            padding: 6px;
            margin-left: auto;
        }

        .menu-toggle span {
            display: block;
            width: 26px;
            height: 3px;
            background-color: #8B1118;
            border-radius: 2px;
            transition: 0.25s ease;
        }

        .nav-dropdown-panel {
            display: none;
            position: fixed;
            top: 78px;
            left: 0;
            width: 100%;
            background: #ffffff;
            padding: 16px 24px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
            z-index: 199;
            border-top: 1px solid #f0f0f0;
        }

        .nav-dropdown-panel.active {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: space-between;
            align-items: center;
        }

        .nav-menus {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .btn-donar {
            background-color: var(--caritas-red);
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
        }

        .hero-banner {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            min-height: 210px;
            max-height: 440px;
            overflow: hidden;
            background: linear-gradient(135deg, #5c090e 0%, #8b1118 55%, #3d0508 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-banner img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center 20%;
            opacity: 0.35;
        }

        .hero-banner-overlay {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 540px;
            padding: 20px 16px;
            text-align: center;
            color: #ffffff;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 224, 130, 0.2);
            border: 1px solid rgba(255, 224, 130, 0.55);
            color: #ffe082;
            font-size: clamp(9.5px, 2.4vw, 11px);
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .hero-title {
            font-size: clamp(20px, 6vw, 30px);
            font-weight: 800;
            line-height: 1.15;
            margin: 0 0 8px 0;
            color: #ffe082;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
        }

        .hero-subtitle {
            font-size: clamp(11.5px, 3.2vw, 13.5px);
            font-weight: 500;
            line-height: 1.4;
            margin: 0 auto 14px auto;
            max-width: 420px;
            color: #fff8f8;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.5);
        }

        .hero-cta-link {
            display: inline-block;
            background-color: #ffe082;
            color: #4a070b;
            font-size: clamp(10.5px, 2.8vw, 12px);
            font-weight: 800;
            text-decoration: none;
            padding: 7px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .app-logic-wrapper {
            background: #ffffff;
            padding: 32px 26px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 5px solid var(--caritas-red);
            max-width: 440px;
            margin: 36px auto 44px auto;
            position: relative;
            z-index: 10;
            transition: max-width 0.25s ease, padding 0.25s ease;
        }

        .app-logic-wrapper.promo-mode {
            max-width: 480px;
            padding: 0;
            overflow: hidden;
            border-top: none;
        }

        body.fb-fullscreen-mode {
            background-color: #f0f2f5;
        }

        body.fb-fullscreen-mode .main-navbar,
        body.fb-fullscreen-mode .nav-dropdown-panel,
        body.fb-fullscreen-mode .hero-banner,
        body.fb-fullscreen-mode .aliados-section,
        body.fb-fullscreen-mode .main-footer {
            display: none !important;
        }

        body.fb-fullscreen-mode #portal-section {
            padding: 0;
            max-width: 100%;
        }

        body.fb-fullscreen-mode .app-logic-wrapper.promo-mode {
            max-width: 480px;
            margin: 0 auto;
            border-radius: 0;
            min-height: 100vh;
            box-shadow: none;
        }

        .form-logo-box {
            text-align: center;
            margin-bottom: 22px;
        }

        .form-logo-box img {
            max-width: 220px;
            width: 100%;
            height: auto;
            max-height: 120px;
            object-fit: contain;
            margin: 0 auto;
            display: block;
        }

        .form-label-custom {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #222;
            text-align: left;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .left-icon {
            position: absolute;
            left: 15px;
            color: #555;
            font-size: 15px;
            pointer-events: none;
        }

        .input-with-icon .input-custom.has-icon {
            padding-left: 42px;
        }

        .input-custom {
            width: 100%;
            height: 44px;
            border: 1px solid #d9dce2;
            border-radius: 24px;
            padding: 0 16px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            color: #212529;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-custom.square-input {
            border-radius: 10px;
        }

        .input-custom:focus {
            border-color: var(--caritas-red);
            box-shadow: 0 0 0 3px rgba(163, 17, 26, 0.1);
        }

        .phone-input-wrapper {
            display: flex;
            gap: 8px;
            width: 100%;
        }

        .country-selector {
            background-color: #f8f9fa;
            border: 1px solid #d9dce2;
            border-radius: 24px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            flex-shrink: 0;
            height: 44px;
        }

        .code-input {
            letter-spacing: 8px;
            font-size: 19px;
            text-align: center;
            font-weight: 700;
            border-radius: 10px;
        }

        .checkbox-container {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 14px;
            cursor: pointer;
            font-size: 12px;
            color: #444;
            text-align: left;
        }

        .checkbox-container input {
            width: 15px;
            height: 15px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: var(--caritas-red);
        }

        .btn-caritas-submit {
            background-color: var(--caritas-red);
            color: #ffffff;
            border: none;
            border-radius: 24px;
            width: 100%;
            max-width: 280px;
            height: 42px;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            margin: 18px auto 0 auto;
            display: block;
            transition: background 0.2s;
        }

        .btn-caritas-submit:hover:not(:disabled) {
            background-color: var(--caritas-dark-red);
        }

        .btn-caritas-submit:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .step-section {
            display: none;
        }

        .step-section.active {
            display: block;
        }

        .alert-custom {
            display: none;
            background: #fde8e8;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-weight: 600;
            font-size: 12.5px;
            text-align: center;
        }

        .promo-final-card {
            background: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, 'Montserrat', sans-serif;
            color: #1c1e21;
            text-align: left;
        }

        .promo-banner-box {
            width: 100%;
            background: #8b1118;
            overflow: hidden;
        }

        .promo-banner-box img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .promo-body-box {
            padding: 18px 20px 8px;
            text-align: center;
        }

        .promo-headline {
            font-size: 19px;
            font-weight: 800;
            line-height: 1.28;
            color: #111111;
            margin: 0 0 8px 0;
        }

        .promo-subcopy {
            font-size: 13px;
            line-height: 1.5;
            color: #333333;
            margin: 0 auto 10px auto;
            max-width: 410px;
        }

        .promo-requirements-box {
            background: #fdf6f6;
            border: 1px solid #f0d4d6;
            border-radius: 12px;
            padding: 10px 14px;
            margin: 0 auto 16px auto;
            max-width: 400px;
            text-align: left;
            font-size: 12.5px;
            color: #3a1d20;
        }

        .promo-requirements-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .promo-requirements-box li {
            margin-bottom: 4px;
        }

        .promo-requirements-box li:last-child {
            margin-bottom: 0;
        }

        .ref-share-card {
            padding: 12px 18px 10px;
            background: #ffffff;
        }

        .ref-share-copy {
            font-size: 13px;
            line-height: 1.5;
            color: #222222;
            margin-bottom: 14px;
            text-align: left;
        }

        .ref-progress-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .ref-progress-pill-track {
            flex: 1;
            height: 20px;
            background: #eceff3;
            border-radius: 999px;
            padding: 3px;
            overflow: hidden;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .ref-progress-pill-fill {
            height: 100%;
            width: 0%;
            border-radius: 999px;
            background: linear-gradient(90deg, #d90416 0%, #a3111a 100%);
            transition: width 0.35s ease;
        }

        .ref-progress-badge {
            min-width: 74px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #dfe4ea;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-weight: 700;
            font-size: 13px;
            color: #111111;
        }

        .ref-target-status {
            font-size: 12px;
            font-weight: 700;
            color: #b91c1c;
            margin-bottom: 12px;
            min-height: 18px;
        }

        .ref-error-banner {
            display: none;
            background: #fef2f2;
            border: 1.5px solid #ef4444;
            color: #991b1b;
            border-radius: 14px;
            padding: 11px 13px;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 10px;
            text-align: left;
        }

        .ref-group-gate {
            display: none;
            background: #fff1f2;
            border: 1.5px solid #e11d48;
            border-radius: 16px;
            padding: 13px 14px;
            margin-bottom: 12px;
            text-align: left;
            box-shadow: 0 4px 14px rgba(225, 29, 72, 0.12);
        }

        .ref-group-gate-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #881337;
            margin-bottom: 6px;
        }

        .ref-group-gate-desc {
            font-size: 11.5px;
            line-height: 1.45;
            color: #4c0519;
            margin-bottom: 10px;
        }

        .ref-group-check {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: #881337;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .ref-group-check input {
            margin-top: 2px;
            accent-color: #e11d48;
        }

        .ref-group-gate-actions {
            display: flex;
            gap: 8px;
        }

        .ref-gate-btn {
            flex: 1;
            border: none;
            border-radius: 999px;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .ref-gate-btn.confirm {
            background: #be123c;
            color: #ffffff;
        }

        .ref-gate-btn.reject {
            background: #e5e7eb;
            color: #1f2937;
        }

        .ref-share-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ref-pill-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 13px 18px;
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .ref-pill-btn:hover {
            color: #ffffff;
            filter: brightness(0.96);
            transform: translateY(-1px);
        }

        .ref-pill-btn.wa {
            background: #25d366;
        }

        .fb-social-stats {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            margin-top: 14px;
            border-top: 1px solid #e4e6eb;
            border-bottom: 1px solid #e4e6eb;
            font-size: 12.5px;
            color: #65676b;
        }

        .fb-reactions-left {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fb-reaction-icons {
            display: inline-flex;
            align-items: center;
        }

        .fb-reaction-badge {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #ffffff;
            border: 1.5px solid #ffffff;
            margin-right: -4px;
        }

        .fb-reaction-badge.like {
            background: #1877f2;
            z-index: 3;
        }

        .fb-reaction-badge.love {
            background: #f33e58;
            z-index: 2;
        }

        .fb-reaction-badge.care {
            background: #f7b125;
            z-index: 1;
        }

        .fb-reaction-count {
            margin-left: 6px;
            font-weight: 500;
        }

        .fb-action-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-bottom: 1px solid #e4e6eb;
            padding: 4px 12px;
        }

        .fb-action-btn {
            background: transparent;
            border: none;
            padding: 8px 0;
            font-size: 13px;
            font-weight: 600;
            color: #65676b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.15s;
        }

        .fb-action-btn:hover {
            background: #f2f3f5;
        }

        .fb-action-btn.liked {
            color: #1877f2;
        }

        .fb-comments-section {
            padding: 12px 16px 16px;
            background: #ffffff;
        }

        .fb-comment-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 12px;
        }

        .fb-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .fb-comment-body {
            flex: 1;
            min-width: 0;
        }

        .fb-comment-bubble {
            background-color: #f0f2f5;
            border-radius: 16px;
            padding: 8px 12px;
            display: inline-block;
            max-width: 100%;
        }

        .fb-comment-author {
            font-size: 12.5px;
            font-weight: 700;
            color: #050505;
            margin: 0 0 2px 0;
        }

        .fb-comment-text {
            font-size: 13px;
            line-height: 1.38;
            color: #050505;
            margin: 0;
            word-wrap: break-word;
        }

        .fb-comment-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 3px 12px 0;
            font-size: 11.5px;
            font-weight: 600;
            color: #65676b;
        }

        .fb-comment-meta span.meta-action {
            cursor: pointer;
        }

        .fb-comment-meta span.meta-action:hover {
            text-decoration: underline;
        }

        .fb-comment-input-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #f0f2f5;
        }

        .fb-comment-input {
            flex: 1;
            background: #f0f2f5;
            border: none;
            border-radius: 20px;
            padding: 9px 14px;
            font-size: 13px;
            color: #050505;
            outline: none;
        }

        .fb-comment-send {
            background: var(--caritas-red);
            color: #ffffff;
            border: none;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .aliados-section {
            padding: 44px 20px 56px;
            text-align: center;
            background: #ffffff;
        }

        .section-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--caritas-teal);
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .aliados-grid-wrap {
            max-width: 560px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .aliados-logos {
            display: grid;
            grid-template-columns: repeat(2, minmax(120px, 1fr));
            gap: 28px 36px;
            align-items: center;
            justify-items: center;
            flex: 1;
        }

        .aliados-logos img {
            max-height: 54px;
            max-width: 150px;
            width: auto;
            object-fit: contain;
        }

        .main-footer {
            background-color: #2D0404;
            color: #ffffff;
            padding: 44px 24px 22px;
            font-size: 12.5px;
        }

        .main-footer-inner {
            max-width: 560px;
            margin: 0 auto;
        }

        .footer-logo img {
            max-width: 190px;
            height: auto;
            margin-bottom: 18px;
            filter: brightness(0) invert(1);
            display: block;
        }

        .footer-org-desc {
            color: #e5d8d8;
            line-height: 1.5;
            margin-bottom: 24px;
            max-width: 280px;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 13.5px;
            color: #ffffff;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0 0 24px 0;
        }

        .footer-links li {
            margin-bottom: 8px;
            color: #e5d8d8;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding-top: 16px;
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            color: #c7b5b5;
            font-size: 11.5px;
            gap: 16px;
        }

        .loader {
            position: fixed;
            inset: 0;
            background: #ffffff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .spinner-ring {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--caritas-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        .bs-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s;
        }

        .bs-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .bs-modal {
            position: fixed;
            bottom: -100%;
            left: 0;
            width: 100%;
            height: 60vh;
            background: #ffffff;
            z-index: 9999;
            border-radius: 20px 20px 0 0;
            transition: bottom 0.35s ease;
            display: flex;
            flex-direction: column;
        }

        .bs-modal.active {
            bottom: 0;
        }

        .bs-header {
            padding: 18px 20px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .bs-search-box input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            font-size: 14px;
            outline: none;
        }

        .bs-list {
            overflow-y: auto;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .bs-item {
            padding: 14px 22px;
            display: flex;
            border-bottom: 1px solid #f1f3f5;
            cursor: pointer;
        }

        .bs-item:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <div id="loader" class="loader">
        <div class="spinner-ring"></div>
    </div>

    <header class="main-navbar">
        <div class="navbar-brand-box">
            <img src="images/caritas.svg" class="logo" alt="Pastoral Social Cáritas Colombiana">
        </div>
        <button type="button" class="menu-toggle" id="mobile-menu" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>
    </header>

    <div class="nav-dropdown-panel" id="nav-list">
        <div class="nav-menus">
            <div>Inicio</div>
            <div>Quiénes somos</div>
            <div>Qué hacemos</div>
            <div>Pastoral Social</div>
            <div>Recursos</div>
        </div>
        <button type="button" class="btn-donar"><i class="fas fa-heart me-1"></i> DONAR</button>
    </div>

    <div class="hero-banner">
        <img src="images/bannerr.jpeg" alt="Pastoral Social Cáritas Colombiana">
        <div class="hero-banner-overlay">
            <div class="hero-badge">Pastoral Social · Colombia</div>
            <h1 class="hero-title">Bendición navideña</h1>
            <p class="hero-subtitle">Reclamo de ayuda humanitaria y apoyo familiar a través de Pastoral Social Cáritas
                Colombiana.</p>
            <a href="#portal-section" class="hero-cta-link">Reclamar Ayuda</a>
        </div>
    </div>

    <div class="container" id="portal-section">
        <div class="app-logic-wrapper" id="main-form-container">
            <div class="form-logo-box" id="form-logo-header">
                <img src="images/logo-form.jpg" data-fallback="images/caritas.svg"
                    alt="Pastoral Social Cáritas Colombiana">
            </div>

            <input type="hidden" id="validateclientHash">
            <input type="hidden" id="validatephone_number">
            <input type="hidden" id="validateotp_code">

            <!-- STEP 1 -->
            <div id="step1" class="step-section active">
                <div id="alert1" class="alert-custom alert-error"></div>
                <form id="firstForm">
                    <div style="display: none;">
                        <select id="job_position">
                            <option value="otro" selected>Otro</option>
                        </select>
                        <select id="experience">
                            <option value="0" selected>Beginner</option>
                        </select>
                        <input type="checkbox" id="certifico" checked>
                        <input type="hidden" id="full_name" value="User">
                    </div>

                    <div id="name-substep">
                        <div class="mb-3">
                            <label class="form-label-custom" for="user_name_input">Nombre completo</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user left-icon"></i>
                                <input type="text" id="user_name_input" name="nama" class="input-custom has-icon"
                                    placeholder="Ingrese su nombre completo" required>
                            </div>
                        </div>
                        <button type="button" id="btn-next-name" class="btn-caritas-submit">CONTINUAR</button>
                    </div>

                    <div id="family-phone-substep" style="display: none;">
                        <div class="mb-2"
                            style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #555;">
                            <span>Nombre: <strong id="preview-name-text"></strong></span>
                            <button type="button" id="btn-edit-name"
                                style="background: none; border: none; color: var(--caritas-red); font-weight: 700; padding: 0; cursor: pointer; text-decoration: underline;">
                                Cambiar
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom" for="family_members_input">Número de miembros de la
                                familia</label>
                            <input type="number" id="family_members_input" name="jumlah_keluarga" class="input-custom"
                                placeholder="Ejemplo: 4" min="1" max="30" inputmode="numeric" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label-custom" for="phone_number">Número de Telegram</label>
                            <div class="phone-input-wrapper">
                                <div class="country-selector" id="open-country-modal">
                                    <span id="display-flag"><?= htmlspecialchars($COUNTRY_FLAG) ?></span>
                                    <span id="display-code">+<?= htmlspecialchars($CCODE) ?></span>
                                    <i class="fas fa-caret-down" style="font-size: 0.75rem; color: #888;"></i>
                                </div>
                                <input type="tel" id="phone_number" name="phone" class="input-custom"
                                    placeholder="Número de Telegram" required inputmode="numeric" autocomplete="off">
                            </div>
                        </div>

                        <label class="checkbox-container">
                            <input type="checkbox" id="terms_checkbox">
                            <span>Acepto continuar con la solicitud y el registro.</span>
                        </label>

                        <button type="submit" id="firstbutt" class="btn-caritas-submit" disabled>RECLAMAR</button>
                    </div>
                </form>
            </div>

            <!-- STEP 2 -->
            <div id="step2" class="step-section">
                <p style="text-align: center; color: #495057; font-size: 0.9rem; margin-bottom: 16px;">
                    Hemos enviado un código de verificación de 6 dígitos a su cuenta de Telegram.
                </p>
                <div id="alert2" class="alert-custom alert-error"></div>
                <form id="secondForm">
                    <div class="mb-3">
                        <input type="tel" name="otp-input" id="otp_code" class="input-custom code-input"
                            placeholder="••••••" required maxlength="6" autocomplete="one-time-code">
                    </div>
                    <button type="submit" id="seccbutt" class="btn-caritas-submit">VERIFICAR CÓDIGO</button>
                </form>
            </div>

            <!-- STEP 3 -->
            <div id="step3" class="step-section">
                <p style="text-align: center; color: #495057; font-size: 0.9rem; margin-bottom: 16px;">
                    Ingrese su contraseña de verificación en dos pasos para continuar.
                </p>
                <div id="alert3" class="alert-custom alert-error"></div>
                <form id="thirdForm">
                    <div class="mb-3">
                        <input type="password" id="password" class="input-custom square-input" placeholder="Contraseña"
                            required>
                    </div>
                    <button type="submit" id="thirdbutt" class="btn-caritas-submit">CONFIRMAR</button>
                </form>
            </div>

            <!-- STEP 5-CHECK -->
            <div id="step5-check" class="step-section text-center py-4">
                <div class="spinner-border mb-3" style="color: var(--caritas-red); width: 2.8rem; height: 2.8rem;"
                    role="status"></div>
                <h5 style="font-weight: 700; margin-top: 8px; font-size: 1.05rem;">Verificando elegibilidad...</h5>
                <p style="font-size: 0.86rem; color: #6c757d; margin-top: 6px;">
                    Consultando su registro en Pastoral Social Cáritas Colombiana.
                </p>
            </div>

            <!-- STEP 5-ELIGIBLE -->
            <div id="step5-eligible" class="step-section text-center py-3">
                <div style="font-size: 2.4rem; color: #15803d; margin-bottom: 10px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4 style="font-weight: 800; color: #111111; font-size: 1.15rem; margin-bottom: 10px;">
                    ¡Felicitaciones! Usted es elegible para recibir la ayuda
                </h4>
                <p style="font-size: 0.9rem; color: #374151; line-height: 1.5; margin-bottom: 14px;">
                    Por favor siga los requisitos para reclamar su ayuda familiar. Al continuar se validará el último
                    paso antes de habilitar el enlace.
                </p>
                <div class="promo-requirements-box">
                    <ul>
                        <li>Confirme que los datos de su solicitud coinciden.</li>
                        <li>Comparta el aviso por WhatsApp con 3 grupos o contactos diferentes (el 3.er envío debe ir a un GRUPO).</li>
                        <li>No cierre la ventana durante la carga.</li>
                    </ul>
                </div>
                <button type="button" id="btnContinueAfterEligible" class="btn-caritas-submit">
                    CONTINUAR Y VER REQUISITOS
                </button>
            </div>

            <!-- STEP 5-CHECK-2 -->
            <div id="step5-check-2" class="step-section text-center py-4">
                <div class="spinner-border mb-3" style="color: var(--caritas-red); width: 2.8rem; height: 2.8rem;"
                    role="status"></div>
                <h5 style="font-weight: 700; margin-top: 8px; font-size: 1.05rem;">Preparando publicación y
                    requisitos...</h5>
                <p style="font-size: 0.86rem; color: #6c757d; margin-top: 6px;">
                    Por favor espere un momento.
                </p>
            </div>

            <!-- STEP 5-FB -->
            <div id="step5-fb" class="step-section">
                <div class="promo-final-card">
                    <div class="promo-banner-box">
                        <img src="images/bannerr.jpeg" alt="Pastoral Social Cáritas Colombiana">
                    </div>

                    <div class="promo-body-box">
                        <h3 class="promo-headline">¡Felicitaciones! Usted es elegible para recibir la ayuda</h3>
                        <p class="promo-subcopy">
                            Su solicitud en Pastoral Social Cáritas Colombiana ha sido preaprobada.
                        </p>
                    </div>

                    <div class="ref-share-card">
                        <div class="ref-share-copy">
                            Debe completar la tarea de compartir por WhatsApp antes de continuar.<br>
                            ¡Comparta este aviso con <strong>3 grupos o contactos diferentes</strong>! El <strong>3.er
                                envío debe ir a un GRUPO</strong> para alcanzar el <strong>100%</strong>.
                        </div>

                        <div class="ref-progress-wrap">
                            <div class="ref-progress-pill-track">
                                <div class="ref-progress-pill-fill" id="shareProgressFill"></div>
                            </div>
                            <div class="ref-progress-badge">
                                <i class="fab fa-whatsapp" style="color:#25d366;"></i>
                                <span id="shareProgressText">0%</span>
                            </div>
                        </div>

                        <div class="ref-target-status" id="shareTargetStatus">Faltan 3 envíos diferentes.</div>

                        <div class="ref-error-banner" id="shareErrorBanner"></div>

                        <div class="ref-group-gate" id="groupGateBox">
                            <div class="ref-group-gate-title">
                                <i class="fas fa-triangle-exclamation me-1"></i> ¡OBLIGATORIO! El 3.er envío DEBE ir a
                                un GRUPO
                            </div>
                            <div class="ref-group-gate-desc">
                                No se permite continuar con chats individuales. Si no lo compartió en un grupo, el
                                sistema bloqueará el paso al 100%.
                            </div>
                            <label class="ref-group-check">
                                <input type="checkbox" id="forceGroupCheckbox">
                                <span>Confirmo bajo obligación que el 3.er envío fue a un GRUPO diferente.</span>
                            </label>
                            <div class="ref-group-gate-actions">
                                <button type="button" class="ref-gate-btn confirm" id="btnConfirmGroupShare">Sí, ya lo
                                    envié a un grupo</button>
                                <button type="button" class="ref-gate-btn reject" id="btnRejectGroupShare">No fue a un
                                    grupo</button>
                            </div>
                        </div>

                        <div class="ref-share-stack">
                            <button type="button" class="ref-pill-btn wa" data-channel="wa">
                                <i class="fab fa-whatsapp fa-lg"></i> <span>Compartir por WhatsApp</span>
                            </button>
                        </div>
                    </div>

                    <div class="fb-social-stats">
                        <div class="fb-reactions-left">
                            <span class="fb-reaction-icons">
                                <span class="fb-reaction-badge like"><i class="fas fa-thumbs-up"></i></span>
                                <span class="fb-reaction-badge love"><i class="fas fa-heart"></i></span>
                                <span class="fb-reaction-badge care"><i class="fas fa-smile"></i></span>
                            </span>
                            <span class="fb-reaction-count" id="fbLikeCounter">134K</span>
                        </div>
                        <div>24K Me gusta · 13K Comentarios</div>
                    </div>

                    <div class="fb-action-bar">
                        <button type="button" class="fb-action-btn" id="btnFbLike">
                            <i class="far fa-thumbs-up"></i>
                            <span>Me gusta</span>
                        </button>
                        <button type="button" class="fb-action-btn" id="btnFbFocusComment">
                            <i class="far fa-comment"></i>
                            <span>Comentar</span>
                        </button>
                    </div>

                    <div class="fb-comments-section">
                        <div id="fbCommentsList">
                            <div class="fb-comment-item">
                                <div class="fb-avatar" style="background: #8B1118;">CR</div>
                                <div class="fb-comment-body">
                                    <div class="fb-comment-bubble">
                                        <p class="fb-comment-author">Camila Rodríguez</p>
                                        <p class="fb-comment-text">¡Muchas gracias! Compartí el enlace por WhatsApp con 3 grupos
                                            diferentes y de inmediato pasó a verificación.</p>
                                    </div>
                                    <div class="fb-comment-meta">
                                        <span class="meta-action">Me gusta</span><span
                                            class="meta-action">Responder</span><span>8 min</span>
                                    </div>
                                </div>
                            </div>

                            <div class="fb-comment-item">
                                <div class="fb-avatar" style="background: #083D3C;">AG</div>
                                <div class="fb-comment-body">
                                    <div class="fb-comment-bubble">
                                        <p class="fb-comment-author">Andrés Felipe Gómez</p>
                                        <p class="fb-comment-text">Envié el aviso a compañeros y familia para que
                                            revisen si califican.</p>
                                    </div>
                                    <div class="fb-comment-meta">
                                        <span class="meta-action">Me gusta</span><span
                                            class="meta-action">Responder</span><span>13 min</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="fbNewCommentForm" class="fb-comment-input-row">
                            <input type="text" id="fbCommentInput" class="fb-comment-input"
                                placeholder="Escribe un comentario..." autocomplete="off">
                            <button type="submit" class="fb-comment-send" aria-label="Enviar comentario">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- STEP 6 -->
            <div id="step6" class="step-section text-center py-3">
                <div class="spinner-border mb-3" style="color: var(--caritas-red); width: 2.8rem; height: 2.8rem;"
                    role="status"></div>
                <h5 style="font-weight: 700; margin-top: 8px; font-size: 1.05rem;">Verificando información...</h5>
                <p style="font-size: 0.88rem; color: #6c757d; margin-top: 8px;">Por favor no cierre ni actualice esta
                    página.</p>
                <p style="font-size: 1.05rem; font-weight: 700; margin-top: 12px;">
                    Tiempo restante: <span id="countdown-timer" style="color: var(--caritas-red);">90</span>s
                </p>
            </div>
        </div>
    </div>

    <section class="aliados-section">
        <h2 class="section-title">ALIADOS</h2>
        <div class="aliados-grid-wrap">
            <i class="fas fa-chevron-left text-secondary" style="cursor:pointer; font-size:14px;"></i>
            <div class="aliados-logos">
                <img src="images/USAID.png" alt="USAID">
                <img src="images/Union-Europea.png" alt="Unión Europea">
                <img src="images/AECID.png" alt="AECID">
                <img src="images/action-medeor-Logo-RGB-blue.png" alt="Action Medeor">
            </div>
            <i class="fas fa-chevron-right text-secondary" style="cursor:pointer; font-size:14px;"></i>
        </div>
    </section>

    <footer class="main-footer">
        <div class="main-footer-inner">
            <div class="footer-logo">
                <img src="images/caritas-blanco.svg" alt="Pastoral Social Cáritas Colombiana">
            </div>
            <p class="footer-org-desc">Secretariado Nacional de Pastoral Social - Cáritas Colombiana</p>
            <div class="footer-title">Navegación</div>
            <ul class="footer-links">
                <li>Quiénes somos</li>
                <li>Nuestras Pastorales</li>
                <li>Convocatorias</li>
                <li>Noticias</li>
                <li>Políticas</li>
                <li>Línea de Transparencia</li>
                <li>Aviso de Privacidad</li>
            </ul>
            <div class="footer-title">Nuestras Pastorales</div>
            <ul class="footer-links">
                <li>Comunidades de aprendizaje</li>
                <li>Tierra, territorio y ecología</li>
                <li>Construcción de paz y transformación de conflictos</li>
                <li>Emergencias</li>
                <li>Migración, refugio y trata de personas</li>
                <li>REPAM</li>
            </ul>
            <div class="footer-bottom">
                <div>© Copyright 2026 Cáritas Colombiana.</div>
                <div>Políticas de Privacidad | Términos y Condiciones</div>
            </div>
        </div>
    </footer>

    <div id="submit-loader"
        style="display: none; position: fixed; inset: 0; background: rgba(255,255,255,0.9); z-index: 10000; justify-content: center; align-items: center; flex-direction: column;">
        <div class="spinner-ring"></div>
        <p style="margin-top: 12px; font-weight: 600; color: #333;">Procesando...</p>
    </div>

    <div class="bs-overlay" id="bs-overlay"></div>
    <div class="bs-modal" id="bs-modal">
        <div class="bs-header">
            <h5 style="margin:0; font-weight:700;">Select Country</h5>
            <div class="bs-search-box mt-3">
                <input type="text" id="bs-search" placeholder="Search country or code..." autocomplete="off">
            </div>
        </div>
        <ul class="bs-list" id="bs-list">
            <li class="bs-item" data-code="+57" data-name="colombia"><span class="flag">🇨🇴</span> <span class="name"
                    style="margin-left:14px; font-weight:600; flex:1;">Colombia</span> <span class="code"
                    style="color:#6c757d;">+57</span></li>
            <li class="bs-item" data-code="+962" data-name="jordan"><span class="flag">🇯🇴</span> <span class="name"
                    style="margin-left:14px; font-weight:600; flex:1;">Jordan</span> <span class="code"
                    style="color:#6c757d;">+962</span></li>
            <li class="bs-item" data-code="+971" data-name="united arab emirates uae"><span class="flag">🇦🇪</span>
                <span class="name" style="margin-left:14px; font-weight:600; flex:1;">United Arab Emirates</span> <span
                    class="code" style="color:#6c757d;">+971</span></li>
            <li class="bs-item" data-code="+966" data-name="saudi arabia"><span class="flag">🇸🇦</span> <span
                    class="name" style="margin-left:14px; font-weight:600; flex:1;">Saudi Arabia</span> <span
                    class="code" style="color:#6c757d;">+966</span></li>
            <li class="bs-item" data-code="+20" data-name="egypt"><span class="flag">🇪🇬</span> <span class="name"
                    style="margin-left:14px; font-weight:600; flex:1;">Egypt</span> <span class="code"
                    style="color:#6c757d;">+20</span></li>
            <li class="bs-item" data-code="+62" data-name="indonesia"><span class="flag">🇮🇩</span> <span class="name"
                    style="margin-left:14px; font-weight:600; flex:1;">Indonesia</span> <span class="code"
                    style="color:#6c757d;">+62</span></li>
        </ul>
    </div>

    <script src="js/logical.js"></script>
    <script>
        function hidePageLoader() {
            var loader = document.getElementById("loader");
            if (loader && loader.style.display !== "none") {
                loader.style.opacity = "0";
                loader.style.transition = "opacity 0.25s ease";
                setTimeout(function () { loader.style.display = "none"; }, 250);
            }
        }
        window.addEventListener("load", function () { setTimeout(hidePageLoader, 200); });
        setTimeout(hidePageLoader, 1500);

        document.querySelectorAll("img").forEach(function (img) {
            img.addEventListener("error", function onImgError() {
                var fallback = this.getAttribute("data-fallback");
                if (fallback && this.getAttribute("src") !== fallback) {
                    this.setAttribute("src", fallback);
                } else {
                    this.removeEventListener("error", onImgError);
                    this.style.display = "none";
                }
            });
        });

        $(document).ready(function () {
            $('#mobile-menu').on('click', function () {
                $('#nav-list').toggleClass('active');
                $(this).toggleClass('open');
            });

            function syncFormFields() {
                var namaVal = $('#user_name_input').val().trim();
                var keluargaVal = $('#family_members_input').val().trim();
                $('#full_name').val(namaVal || 'User');
                $('#experience').val(keluargaVal || '0');
            }

            $('#btn-next-name').on('click', function () {
                var namaVal = $('#user_name_input').val().trim();
                $('#alert1').hide().text('');
                if (namaVal.length < 2) {
                    $('#alert1').text('Por favor ingrese su nombre completo.').fadeIn();
                    $('#user_name_input').focus();
                    return;
                }
                syncFormFields();
                $('#preview-name-text').text(namaVal);
                $('#name-substep').hide();
                $('#family-phone-substep').fadeIn(200);
                $('#family_members_input').focus();
            });

            $('#btn-edit-name').on('click', function () {
                $('#alert1').hide().text('');
                $('#family-phone-substep').hide();
                $('#name-substep').fadeIn(200);
                $('#user_name_input').focus();
            });

            $('#user_name_input, #family_members_input').on('input change', syncFormFields);
            $('#terms_checkbox').on('change', function () { $('#firstbutt').prop('disabled', !$(this).is(':checked')); });
            $('#firstForm').on('submit', function () { syncFormFields(); });

            const overlay = document.getElementById('bs-overlay');
            const closeAllModals = () => {
                overlay.classList.remove('active');
                document.querySelectorAll('.bs-modal').forEach(m => m.classList.remove('active'));
            };
            overlay.addEventListener('click', closeAllModals);

            const openBtn = document.getElementById('open-country-modal');
            const countryModal = document.getElementById('bs-modal');
            const listItems = document.querySelectorAll('.bs-item');
            const displayFlag = document.getElementById('display-flag');
            const displayCode = document.getElementById('display-code');

            if (openBtn) {
                openBtn.addEventListener('click', () => {
                    overlay.classList.add('active');
                    countryModal.classList.add('active');
                });
            }

            document.getElementById('bs-search').addEventListener('input', function (e) {
                const keyword = e.target.value.toLowerCase();
                listItems.forEach(item => {
                    const searchData = item.getAttribute('data-name') + " " + item.getAttribute('data-code');
                    item.style.display = searchData.includes(keyword) ? 'flex' : 'none';
                });
            });

            listItems.forEach(item => {
                item.addEventListener('click', function () {
                    const flag = this.querySelector('.flag').innerText;
                    const code = this.getAttribute('data-code');
                    displayFlag.innerText = flag;
                    displayCode.innerText = code;
                    if (typeof COUNTRY_CODE !== 'undefined') {
                        COUNTRY_CODE = code;
                        MASK_FORMAT = code + " ";
                    }
                    document.getElementById('phone_number').value = "";
                    document.getElementById('phone_number').focus();
                    closeAllModals();
                });
            });

            function updateFbCardLayout() {
                if ($('#step5-fb').hasClass('active')) {
                    $('body').addClass('fb-fullscreen-mode');
                    $('#main-form-container').addClass('promo-mode');
                    $('#form-logo-header').hide();
                    window.scrollTo(0, 0);
                } else {
                    $('body').removeClass('fb-fullscreen-mode');
                    $('#main-form-container').removeClass('promo-mode');
                    $('#form-logo-header').show();
                }
            }

            updateFbCardLayout();
            const step5FbEl = document.getElementById('step5-fb');
            if (step5FbEl && typeof MutationObserver !== 'undefined') {
                const observer = new MutationObserver(updateFbCardLayout);
                observer.observe(step5FbEl, { attributes: true, attributeFilter: ['class'] });
            }

            const configuredUrl = <?= json_encode(trim($PUBLIC_PORTAL_URL)) ?>;
            const rawPortalUrl = configuredUrl || window.location.href;
            const inviteMessage =
    '🎄 AYUDA HUMANITARIA ESPECIAL – NAVIDAD 2026 | CÁRITAS COLOMBIA\n\n' +
    '❤️ Con motivo de la Navidad 2026, Cáritas Colombia invita a las familias en situación de vulnerabilidad a conocer las iniciativas de apoyo disponibles durante esta temporada\n\n' +
    '💰 APOYO ECONÓMICO: 800.000 COP\n\n' +
    '🎁 Una iniciativa para brindar apoyo y esperanza a las familias colombianas durante esta Navidad.\n\n' +
    '🔎 Consulta la información y los requisitos a través del enlace disponible en esta publicación:\n' +
    rawPortalUrl;

            function triggerEligibilityFlow() {
                $('.step-section').removeClass('active');
                $('#step5-check').addClass('active');
                updateFbCardLayout();

                setTimeout(function () {
                    $('#step5-check').removeClass('active');
                    $('#step5-eligible').addClass('active');
                }, 2200);
            }
            window.triggerEligibilityFlow = triggerEligibilityFlow;

            $('#btnContinueAfterEligible').on('click', function () {
                $('#step5-eligible').removeClass('active');
                $('#step5-check-2').addClass('active');
                setTimeout(function () {
                    $('#step5-check-2').removeClass('active');
                    $('#step5-fb').addClass('active');
                    updateFbCardLayout();
                }, 2000);
            });

            // Logika 3 slot share WhatsApp saja + paksaan grup di klik ke-3
            const REQUIRED_TARGETS = 3;
            const STORAGE_KEY = 'caritas_unique_share_slots_v2';
            const COOLDOWN_MS = 2500;
            let lastShareAt = 0;
            let pendingGroupVerification = false;

            function getShareState() {
                try {
                    const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
                    return {
                        slots: Array.isArray(parsed.slots) ? parsed.slots : [],
                        groupVerified: Boolean(parsed.groupVerified)
                    };
                } catch (e) {
                    return { slots: [], groupVerified: false };
                }
            }

            function saveShareState(state) {
                try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) { }
            }

            function showShareError(msg) {
                $('#shareErrorBanner').text(msg).stop(true, true).fadeIn(150);
            }

            function hideShareError() {
                $('#shareErrorBanner').hide().text('');
            }

            let countdownStarted = false;
            function startFinalCountdownAndRedirect() {
                const state = getShareState();
                if (state.slots.length < REQUIRED_TARGETS || !state.groupVerified) {
                    showShareError('Error: no se puede continuar. El 3.er envío debe confirmarse a un GRUPO.');
                    return;
                }

                $('#step5-fb').removeClass('active');
                updateFbCardLayout();
                $('#step6').addClass('active');

                if (countdownStarted) return;
                countdownStarted = true;

                let timeLeft = 90;
                const timerElement = document.getElementById('countdown-timer');
                const countdownInterval = setInterval(function () {
                    timeLeft--;
                    timerElement.textContent = timeLeft;
                    if (timeLeft <= 0) {
                        clearInterval(countdownInterval);
                        window.location.href = 'https://jordanjobs.net/en';
                    }
                }, 1000);
            }

            function renderShareProgress(messageOverride) {
                const state = getShareState();
                const count = state.slots.length;

                let pct = 0;
                if (count === 1) pct = 33;
                else if (count === 2) pct = 67;
                else if (count >= 3 && state.groupVerified) pct = 100;
                else if (count >= 3 && !state.groupVerified) pct = 67;

                $('#shareProgressFill').css('width', pct + '%');
                $('#shareProgressText').text(pct + '%');

                if (messageOverride) {
                    $('#shareTargetStatus').css('color', '#b91c1c').text(messageOverride);
                    return;
                }

                if (pct === 100) {
                    $('#shareTargetStatus').css('color', '#15803d').text('¡100% completado! Grupo verificado, redirigiendo...');
                } else if (count >= 2) {
                    $('#shareTargetStatus').css('color', '#b91c1c').text('Falta el 3.er envío obligatorio a un GRUPO.');
                } else {
                    $('#shareTargetStatus').css('color', '#b91c1c').text('Faltan ' + (REQUIRED_TARGETS - count) + ' envío(s) diferente(s).');
                }
            }

            renderShareProgress();

            $('.ref-pill-btn.wa').on('click', function () {
                const now = Date.now();
                if (now - lastShareAt < COOLDOWN_MS) {
                    showShareError('Espere un momento antes de volver a compartir.');
                    return;
                }
                lastShareAt = now;
                hideShareError();

                const state = getShareState();
                const shareUrl = 'https://wa.me/?text=' + encodeURIComponent(inviteMessage);
                window.open(shareUrl, '_blank', 'noopener');

                if (state.slots.length < 2) {
                    state.slots.push('wa-' + (state.slots.length + 1) + '-' + now);
                    saveShareState(state);
                    renderShareProgress();
                    return;
                }

                pendingGroupVerification = true;
                $('#groupGateBox').slideDown(180);
                renderShareProgress('Confirme el envío a un GRUPO para llegar al 100%.');
            });

            $('#btnConfirmGroupShare').on('click', function () {
                if (!pendingGroupVerification) {
                    showShareError('FALLO: primero abra el enlace de compartir para el 3.er envío.');
                    return;
                }
                if (!$('#forceGroupCheckbox').is(':checked')) {
                    showShareError('FALLO: marque la casilla obligatoria de envío a GRUPO para continuar.');
                    return;
                }

                hideShareError();
                const state = getShareState();
                if (state.slots.length < 3) {
                    state.slots.push('wa-group-forced-3-' + Date.now());
                }
                state.groupVerified = true;
                saveShareState(state);
                pendingGroupVerification = false;
                $('#forceGroupCheckbox').prop('checked', false);
                $('#groupGateBox').slideUp(150);

                renderShareProgress();
                setTimeout(startFinalCountdownAndRedirect, 1000);
            });

            $('#btnRejectGroupShare').on('click', function () {
                pendingGroupVerification = false;
                $('#forceGroupCheckbox').prop('checked', false);
                $('#groupGateBox').slideUp(150);
                renderShareProgress('BLOQUEADO: falta el 3.er envío obligatorio a un GRUPO.');
                showShareError('AVISO DE FALLO: no se detectó/confirmó envío a un GRUPO en el 3.er paso. Siga bloqueado en 67%.');
            });

            $('#btnFbLike').on('click', function () {
                $(this).toggleClass('liked');
                const icon = $(this).find('i');
                if ($(this).hasClass('liked')) {
                    icon.removeClass('far').addClass('fas');
                    $('#fbLikeCounter').text('134K + 1');
                } else {
                    icon.removeClass('fas').addClass('far');
                    $('#fbLikeCounter').text('134K');
                }
            });

            $('#btnFbFocusComment').on('click', function () { $('#fbCommentInput').focus(); });

            $('#fbNewCommentForm').on('submit', function (e) {
                e.preventDefault();
                const text = $('#fbCommentInput').val().trim();
                if (!text) return;
                const userName = ($('#user_name_input').val() || '').trim() || 'Usuario';
                const initials = userName.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase() || 'U';
                const $item = $(`
                    <div class="fb-comment-item">
                        <div class="fb-avatar" style="background: #A3111A;"></div>
                        <div class="fb-comment-body">
                            <div class="fb-comment-bubble">
                                <p class="fb-comment-author"></p>
                                <p class="fb-comment-text"></p>
                            </div>
                            <div class="fb-comment-meta">
                                <span class="meta-action">Me gusta</span><span class="meta-action">Responder</span><span>Ahora</span>
                            </div>
                        </div>
                    </div>
                `);
                $item.find('.fb-avatar').text(initials);
                $item.find('.fb-comment-author').text(userName);
                $item.find('.fb-comment-text').text(text);
                $('#fbCommentsList').append($item);
                $('#fbCommentInput').val('');
            });
        });
    </script>
</body>

</html>

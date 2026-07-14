<?php
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../data/content.php';
$pageTitle = $pageTitle ?? 'Créditos digitales rápidos y claros';
$active = $active ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e($appName) ?></title>
    <meta name="description" content="EasyFund: créditos digitales con simulador, solicitud en línea, pagos y renovación.">
    <link rel="icon" type="image/png" href="<?= e(url_path('assets/img/favicon.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(url_path('assets/img/favicon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url_path('assets/css/style.css?v=20260714-2')) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(page_url()) ?>" aria-label="EasyFund inicio">
        <img src="<?= e(url_path('assets/img/LogoColor-web.png')) ?>" alt="EasyFund">
    </a>
    <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" data-menu-toggle>
        <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" data-main-nav>
        <?php foreach ($navItems as $item): ?>
            <a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
        <?php endforeach; ?>
    </nav>
    <a class="account-link" href="<?= e(page_url('ingresar')) ?>">Ingresa</a>
</header>
<main>

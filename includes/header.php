<?php
$pageTitle = $pageTitle ?? 'BookManager';
$activePage = $activePage ?? '';
$flash = take_flash();
$stylePath = __DIR__ . '/../assets/css/style.css';
$styleVersion = is_file($stylePath) ? (string) filemtime($stylePath) : '1';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | BookManager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oleo+Script&family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css?v=<?= e($styleVersion) ?>" rel="stylesheet">
</head>
<body>
<div id="page-wrapper">
    <div id="header-wrapper">
        <header id="header" class="container">
            <div id="logo">
                <h1><a href="/index.php">BookManager</a></h1>
                <span>Sistema de gestión de librería</span>
            </div>
            <nav id="nav">
                <ul>
                    <li class="<?= $activePage === 'inicio' ? 'current' : '' ?>"><a href="/index.php">Inicio</a></li>
                    <li class="<?= $activePage === 'tiendas' ? 'current' : '' ?>"><a href="/views/tiendas/index.php">Tiendas</a></li>
                    <li class="<?= $activePage === 'titulos' ? 'current' : '' ?>"><a href="/views/titulos/index.php">Títulos</a></li>
                </ul>
            </nav>
            <button class="nav-toggle" type="button" aria-label="Abrir menú" aria-controls="nav" aria-expanded="false"><i class="bi bi-list"></i></button>
        </header>
    </div>
    <main id="main-wrapper">
        <div class="container content-container">
            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= e($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message'] ?? '') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
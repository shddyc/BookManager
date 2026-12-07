<?php
$pageTitle = $pageTitle ?? 'BookManager';
$activePage = $activePage ?? '';
$flash = take_flash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="/index.php"><span class="brand-mark"><i class="bi bi-book-half"></i></span>BookManager</a>
        <div class="sidebar-label">MENÚ PRINCIPAL</div>
        <nav class="nav flex-column gap-1">
            <a class="nav-link <?= $activePage === 'inicio' ? 'active' : '' ?>" href="/index.php">
                <i class="bi bi-grid-1x2"></i><span>Inicio</span>
            </a>
            <a class="nav-link <?= $activePage === 'tiendas' ? 'active' : '' ?>" href="/views/tiendas/index.php">
                <i class="bi bi-shop"></i><span>Tiendas</span>
            </a>
            <a class="nav-link <?= $activePage === 'titulos' ? 'active' : '' ?>" href="/views/titulos/index.php">
                <i class="bi bi-journal-bookmark"></i><span>Títulos</span>
            </a>
        </nav>
        <div class="sidebar-footer"><i class="bi bi-database-check me-2"></i>Gestión de librería</div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-title"><?= e($pageTitle) ?></div>
            <span class="topbar-badge"><i class="bi bi-circle-fill me-2"></i>Panel administrativo</span>
        </header>
        <div class="content-container">
            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= e($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message'] ?? '') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Inicio';
$activePage = 'inicio';
$storeCount = 0;
$titleCount = 0;
$dashboardError = null;

try {
    $storeCount = (int) $db->query('SELECT COUNT(*) FROM tiendas')->fetchColumn();
    $titleCount = (int) $db->query('SELECT COUNT(*) FROM titulos')->fetchColumn();
} catch (PDOException $exception) {
    error_log('BookManager dashboard query failed: ' . $exception->getMessage());
    $dashboardError = 'No se pudieron cargar los indicadores. Comprueba que las tablas tiendas y titulos estén importadas.';
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <h1>Panel de control</h1>
        <p>Resumen general del inventario y la red de distribución.</p>
    </div>
</section>
<?php if ($dashboardError !== null): ?>
    <div class="alert alert-warning"><?= e($dashboardError) ?></div>
<?php endif; ?>
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <a class="text-decoration-none text-reset" href="/views/tiendas/index.php">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="stat-label">Tiendas registradas</div><div class="stat-number"><?= e($storeCount) ?></div></div>
                <span class="stat-icon"><i class="bi bi-shop"></i></span>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a class="text-decoration-none text-reset" href="/views/titulos/index.php">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="stat-label">Títulos en catálogo</div><div class="stat-number"><?= e($titleCount) ?></div></div>
                <span class="stat-icon"><i class="bi bi-journal-bookmark"></i></span>
            </div>
        </a>
    </div>
</div>
<section class="panel-card">
    <div class="panel-card-header"><h2>Accesos rápidos</h2></div>
    <div class="p-4 d-flex flex-wrap gap-3">
        <a class="btn btn-primary" href="/views/tiendas/index.php"><i class="bi bi-shop me-2"></i>Administrar tiendas</a>
        <a class="btn btn-outline-primary" href="/views/titulos/index.php"><i class="bi bi-book me-2"></i>Administrar títulos</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
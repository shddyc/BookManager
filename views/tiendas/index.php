<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Tiendas';
$activePage = 'tiendas';
$error = null;
try {
    $stores = (new Tienda($db))->getAll();
} catch (PDOException $exception) {
    error_log('BookManager store listing failed: ' . $exception->getMessage());
    $stores = [];
    $error = 'No se pudo cargar el listado de tiendas.';
}
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading">
    <div><h1>Tiendas</h1><p>Administra los puntos de venta de la librería.</p></div>
    <a class="btn btn-primary" href="crear.php"><i class="bi bi-plus-lg me-2"></i>Nueva tienda</a>
</section>
<?php if ($error !== null): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<section class="panel-card">
    <div class="panel-card-header"><h2>Listado de tiendas</h2><span class="text-secondary small"><?= count($stores) ?> registros</span></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Código</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th><th>País</th><th>Términos</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php if ($stores === []): ?>
                <tr><td class="py-5 text-center text-secondary" colspan="7">No hay tiendas para mostrar.</td></tr>
            <?php else: foreach ($stores as $store): ?>
                <tr>
                    <td><span class="badge text-bg-light"><?= e($store['id_tienda']) ?></span></td>
                    <td class="fw-semibold"><?= e($store['nombre_tienda']) ?></td>
                    <td><?= e($store['direcc_tienda']) ?></td>
                    <td><?= e($store['ciudad']) ?>, <?= e($store['estado']) ?></td>
                    <td><?= e($store['pais']) ?></td>
                    <td><?= e($store['terminos']) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="editar.php?id=<?= rawurlencode($store['id_tienda']) ?>" aria-label="Editar tienda"><i class="bi bi-pencil"></i></a>
                        <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= rawurlencode($store['id_tienda']) ?>" aria-label="Eliminar tienda"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Eliminar tienda';
$activePage = 'tiendas';
$id = $_GET['id'] ?? '';
if (!is_string($id) || $id === '' || strlen($id) > 4) {
    http_response_code(400);
    exit('Código de tienda no válido.');
}

$model = new Tienda($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();
    try {
        if (!$model->delete($id)) {
            set_flash('warning', 'La tienda ya no existe o fue eliminada previamente.');
        } else {
            set_flash('success', 'La tienda se eliminó correctamente.');
        }
        redirect('index.php');
    } catch (PDOException $exception) {
        error_log('BookManager store deletion failed: ' . $exception->getMessage());
        http_response_code(500);
        $error = 'No se pudo eliminar la tienda.';
    }
}

$store = null;
if (!isset($error)) {
    try {
        $store = $model->getById($id);
        if ($store === null) {
            http_response_code(404);
        }
    } catch (PDOException $exception) {
        error_log('BookManager store lookup failed: ' . $exception->getMessage());
        http_response_code(500);
        $error = 'No se pudieron cargar los datos de la tienda.';
    }
}
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading"><div><h1>Eliminar tienda</h1><p>Confirma la eliminación del punto de venta.</p></div></section>
<section class="panel-card form-card">
    <?php if (isset($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($store === null): ?>
        <?php if (!isset($error)): ?><div class="alert alert-warning">No se encontró la tienda solicitada.</div><?php endif; ?>
        <a class="btn btn-outline-secondary" href="index.php">Volver al listado</a>
    <?php else: ?>
        <p>¿Seguro que deseas eliminar <strong><?= e($store['nombre_tienda']) ?></strong> (código <?= e($store['id_tienda']) ?>)?</p>
        <form method="post" action="eliminar.php?id=<?= rawurlencode($id) ?>">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit"><i class="bi bi-trash me-2"></i>Eliminar tienda</button>
            <a class="btn btn-light" href="index.php">Cancelar</a>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

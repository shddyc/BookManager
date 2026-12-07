<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Editar tienda';
$activePage = 'tiendas';
$id = $_GET['id'] ?? '';
if (!is_string($id) || $id === '' || strlen($id) > 4) {
    http_response_code(400);
    exit('Código de tienda no válido.');
}

$model = new Tienda($db);
$error = null;
try {
    $store = $model->getById($id);
    if ($store === null) {
        http_response_code(404);
    }
} catch (PDOException $exception) {
    error_log('BookManager store lookup failed: ' . $exception->getMessage());
    http_response_code(500);
    $store = null;
    $error = 'No se pudieron cargar los datos de la tienda.';
}

if ($store !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $model->update($id, $_POST);
        set_flash('success', 'La tienda se actualizó correctamente.');
        redirect('index.php');
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
        $store = array_merge($store, $_POST);
    } catch (PDOException $exception) {
        error_log('BookManager store update failed: ' . $exception->getMessage());
        $error = 'No se pudo actualizar la tienda. Verifica los datos e inténtalo de nuevo.';
        $store = array_merge($store, $_POST);
    }
}

$isEdit = true;
$formAction = 'editar.php?id=' . rawurlencode($id);
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading"><div><h1>Editar tienda</h1><p>Actualiza los datos del punto de venta.</p></div></section>
<section class="panel-card form-card">
    <?php if ($store === null): ?>
        <div class="alert alert-<?= $error === null ? 'warning' : 'danger' ?>"><?= e($error ?? 'No se encontró la tienda solicitada.') ?></div>
        <a class="btn btn-outline-secondary" href="index.php">Volver al listado</a>
    <?php else: ?>
        <?php if ($error !== null): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

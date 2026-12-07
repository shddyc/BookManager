<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Eliminar título';
$activePage = 'titulos';
$id = $_GET['id'] ?? '';
if (!is_string($id) || $id === '' || strlen($id) > 6) {
    http_response_code(400);
    exit('Código de título no válido.');
}

$model = new Titulo($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();
    try {
        if (!$model->delete($id)) {
            set_flash('warning', 'El título ya no existe o fue eliminado previamente.');
        } else {
            set_flash('success', 'El título se eliminó correctamente.');
        }
        redirect('index.php');
    } catch (PDOException $exception) {
        error_log('BookManager title deletion failed: ' . $exception->getMessage());
        http_response_code(500);
        $error = 'No se pudo eliminar el título.';
    }
}

$title = null;
if (!isset($error)) {
    try {
        $title = $model->getById($id);
        if ($title === null) {
            http_response_code(404);
        }
    } catch (PDOException $exception) {
        error_log('BookManager title lookup failed: ' . $exception->getMessage());
        http_response_code(500);
        $error = 'No se pudieron cargar los datos del título.';
    }
}
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading"><div><h1>Eliminar título</h1><p>Confirma la eliminación del libro del catálogo.</p></div></section>
<section class="panel-card form-card">
    <?php if (isset($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($title === null): ?>
        <?php if (!isset($error)): ?><div class="alert alert-warning">No se encontró el título solicitado.</div><?php endif; ?>
        <a class="btn btn-outline-secondary" href="index.php">Volver al catálogo</a>
    <?php else: ?>
        <p>¿Seguro que deseas eliminar <strong><?= e($title['titulo']) ?></strong> (código <?= e($title['id_titulo']) ?>)?</p>
        <form method="post" action="eliminar.php?id=<?= rawurlencode($id) ?>">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit"><i class="bi bi-trash me-2"></i>Eliminar título</button>
            <a class="btn btn-light" href="index.php">Cancelar</a>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

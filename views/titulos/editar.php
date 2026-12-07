<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Editar título';
$activePage = 'titulos';
$id = $_GET['id'] ?? '';
if (!is_string($id) || $id === '' || strlen($id) > 6) {
    http_response_code(400);
    exit('Código de título no válido.');
}

$model = new Titulo($db);
$error = null;
$publishers = [];
try {
    $title = $model->getById($id);
    if ($title !== null) {
        $title['fecha_pub'] = date('Y-m-d\TH:i', strtotime($title['fecha_pub']));
    } else {
        http_response_code(404);
    }
    $publishers = $model->getPublishers();
} catch (PDOException $exception) {
    error_log('BookManager title lookup failed: ' . $exception->getMessage());
    http_response_code(500);
    $title = null;
    $error = 'No se pudieron cargar el título y las editoriales.';
}

if ($title !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $model->update($id, $_POST);
        set_flash('success', 'El título se actualizó correctamente.');
        redirect('index.php');
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
        $title = array_merge($title, $_POST);
    } catch (PDOException $exception) {
        error_log('BookManager title update failed: ' . $exception->getMessage());
        $error = 'No se pudo actualizar el título. Verifica los datos e inténtalo de nuevo.';
        $title = array_merge($title, $_POST);
    }
}

$isEdit = true;
$formAction = 'editar.php?id=' . rawurlencode($id);
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading"><div><h1>Editar título</h1><p>Actualiza la información del libro.</p></div></section>
<section class="panel-card form-card">
    <?php if ($title === null): ?>
        <div class="alert alert-<?= $error === null ? 'warning' : 'danger' ?>"><?= e($error ?? 'No se encontró el título solicitado.') ?></div>
        <a class="btn btn-outline-secondary" href="index.php">Volver al catálogo</a>
    <?php else: ?>
        <?php if ($error !== null): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php if ($publishers === []): ?><div class="alert alert-warning">No hay editoriales disponibles.</div><?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

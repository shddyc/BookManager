<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Nuevo título';
$activePage = 'titulos';
$title = $_POST;
$error = null;
$model = new Titulo($db);
try {
    $publishers = $model->getPublishers();
} catch (PDOException $exception) {
    error_log('BookManager publisher listing failed: ' . $exception->getMessage());
    http_response_code(500);
    $publishers = [];
    $error = 'No se pudieron cargar las editoriales.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $model->create($_POST);
        set_flash('success', 'El título se creó correctamente.');
        redirect('index.php');
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        error_log('BookManager title creation failed: ' . $exception->getMessage());
        $error = 'No se pudo crear el título. Verifica que el código no esté repetido e inténtalo de nuevo.';
    }
}

$isEdit = false;
$formAction = 'crear.php';
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading"><div><h1>Nuevo título</h1><p>Agrega un libro al catálogo de la librería.</p></div></section>
<section class="panel-card form-card">
    <?php if ($error !== null): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($publishers === []): ?><div class="alert alert-warning">No hay editoriales disponibles. Importa primero los datos de publicadores.</div><?php endif; ?>
    <?php require __DIR__ . '/_form.php'; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

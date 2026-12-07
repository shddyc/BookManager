<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Nueva tienda';
$activePage = 'tiendas';
$store = $_POST;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        (new Tienda($db))->create($_POST);
        set_flash('success', 'La tienda se creó correctamente.');
        redirect('index.php');
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        error_log('BookManager store creation failed: ' . $exception->getMessage());
        $error = 'No se pudo crear la tienda. Verifica que el código no esté repetido y vuelve a intentarlo.';
    }
}

$isEdit = false;
$formAction = 'crear.php';
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading"><div><h1>Nueva tienda</h1><p>Registra un punto de venta en la red de distribución.</p></div></section>
<section class="panel-card form-card">
    <?php if ($error !== null): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php require __DIR__ . '/_form.php'; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

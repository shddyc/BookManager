<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Títulos';
$activePage = 'titulos';
$error = null;
try {
    $titles = (new Titulo($db))->getAll();
} catch (PDOException $exception) {
    error_log('BookManager title listing failed: ' . $exception->getMessage());
    $titles = [];
    $error = 'No se pudo cargar el catálogo de títulos.';
}
require __DIR__ . '/../../includes/header.php';
?>
<section class="page-heading">
    <div><h1>Títulos</h1><p>Administra los libros disponibles en el catálogo.</p></div>
    <a class="btn btn-primary" href="crear.php"><i class="bi bi-plus-lg me-2"></i>Nuevo título</a>
</section>
<?php if ($error !== null): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<section class="panel-card">
    <div class="panel-card-header"><h2>Catálogo de títulos</h2><span class="text-secondary small"><?= count($titles) ?> registros</span></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Código</th><th>Título</th><th>Tipo</th><th>Editorial</th><th>Precio</th><th>Publicado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php if ($titles === []): ?>
                <tr><td class="py-5 text-center text-secondary" colspan="7">No hay títulos para mostrar.</td></tr>
            <?php else: foreach ($titles as $title): ?>
                <tr>
                    <td><span class="badge text-bg-light"><?= e($title['id_titulo']) ?></span></td>
                    <td class="fw-semibold"><?= e($title['titulo']) ?></td>
                    <td><?= e($title['tipo']) ?></td>
                    <td><?= e($title['nombre_pub'] ?? $title['id_pub']) ?></td>
                    <td><?= $title['precio'] === null ? '—' : '$' . e(number_format((float) $title['precio'], 2)) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($title['fecha_pub']))) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="editar.php?id=<?= rawurlencode($title['id_titulo']) ?>" aria-label="Editar título"><i class="bi bi-pencil"></i></a>
                        <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= rawurlencode($title['id_titulo']) ?>" aria-label="Eliminar título"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

<form method="post" action="<?= e($formAction) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="id_titulo">Código del título</label>
            <input class="form-control" id="id_titulo" name="id_titulo" maxlength="6" required value="<?= e($title['id_titulo'] ?? '') ?>" <?= $isEdit ? 'readonly' : '' ?>>
            <div class="form-text">Hasta 6 caracteres.</div>
        </div>
        <div class="col-md-8">
            <label class="form-label" for="titulo">Título</label>
            <input class="form-control" id="titulo" name="titulo" maxlength="60" required value="<?= e($title['titulo'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="tipo">Tipo</label>
            <input class="form-control" id="tipo" name="tipo" maxlength="15" required value="<?= e($title['tipo'] ?? '') ?>" placeholder="Ej. business">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="id_pub">Editorial</label>
            <select class="form-select" id="id_pub" name="id_pub" required>
                <option value="">Selecciona una editorial...</option>
                <?php foreach ($publishers as $publisher): ?>
                    <option value="<?= e($publisher['id_pub']) ?>" <?= ($title['id_pub'] ?? '') === $publisher['id_pub'] ? 'selected' : '' ?>>
                        <?= e($publisher['nombre_pub']) ?> (<?= e($publisher['id_pub']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="precio">Precio</label>
            <input class="form-control" id="precio" name="precio" type="number" min="0" step="0.01" value="<?= e($title['precio'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="avance">Avance</label>
            <input class="form-control" id="avance" name="avance" type="number" min="0" step="0.01" value="<?= e($title['avance'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="total_ventas">Total de ventas</label>
            <input class="form-control" id="total_ventas" name="total_ventas" type="number" min="0" step="1" value="<?= e($title['total_ventas'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="fecha_pub">Fecha de publicación</label>
            <input class="form-control" id="fecha_pub" name="fecha_pub" type="datetime-local" required value="<?= e($title['fecha_pub'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="contrato">Contrato</label>
            <select class="form-select" id="contrato" name="contrato" required>
                <option value="1" <?= (string) ($title['contrato'] ?? '1') === '1' ? 'selected' : '' ?>>Sí</option>
                <option value="0" <?= (string) ($title['contrato'] ?? '') === '0' ? 'selected' : '' ?>>No</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="notas">Notas</label>
            <textarea class="form-control" id="notas" name="notas" rows="3" maxlength="255"><?= e($title['notas'] ?? '') ?></textarea>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit" <?= $publishers === [] ? 'disabled' : '' ?>><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Guardar cambios' : 'Crear título' ?></button>
        <a class="btn btn-light" href="index.php">Cancelar</a>
    </div>
</form>

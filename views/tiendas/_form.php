<form method="post" action="<?= e($formAction) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="id_tienda">Código de tienda</label>
            <input class="form-control" id="id_tienda" name="id_tienda" maxlength="4" required value="<?= e($store['id_tienda'] ?? '') ?>" <?= $isEdit ? 'readonly' : '' ?>>
            <div class="form-text">Hasta 4 caracteres.</div>
        </div>
        <div class="col-md-8">
            <label class="form-label" for="nombre_tienda">Nombre</label>
            <input class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40" required value="<?= e($store['nombre_tienda'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label" for="direcc_tienda">Dirección</label>
            <input class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40" required value="<?= e($store['direcc_tienda'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input class="form-control" id="ciudad" name="ciudad" maxlength="15" required value="<?= e($store['ciudad'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label" for="estado">Estado</label>
            <input class="form-control" id="estado" name="estado" maxlength="2" required value="<?= e($store['estado'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="pais">País</label>
            <input class="form-control" id="pais" name="pais" maxlength="3" required value="<?= e($store['pais'] ?? 'USA') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="cod_postal">Código postal</label>
            <input class="form-control" id="cod_postal" name="cod_postal" maxlength="5" required value="<?= e($store['cod_postal'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="terminos">Términos de pago</label>
            <select class="form-select" id="terminos" name="terminos" required>
                <option value="">Selecciona...</option>
                <?php foreach (['Net 30', 'Net 60'] as $term): ?>
                    <option value="<?= e($term) ?>" <?= ($store['terminos'] ?? '') === $term ? 'selected' : '' ?>><?= e($term) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Guardar cambios' : 'Crear tienda' ?></button>
        <a class="btn btn-light" href="index.php">Cancelar</a>
    </div>
</form>

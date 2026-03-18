<main class="container py-4">
    <h1 class="mb-4">Editar usuario</h1>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session('errors') as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <?= form_open('usuarios/' . $usuario['id'] . '/editar', ['class' => 'needs-validation', 'novalidate' => '']) ?>
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?= old('nombre', $usuario['nombre']) ?>" required maxlength="128">
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellidos" class="form-label">Apellidos *</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?= old('apellidos', $usuario['apellidos']) ?>" required maxlength="128">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sexo" class="form-label">Sexo *</label>
                <select class="form-select" id="sexo" name="sexo" required>
                    <option value="M" <?= ($usuario['sexo'] ?? '') === 'M' ? 'selected' : '' ?>>Masculino</option>
                    <option value="F" <?= ($usuario['sexo'] ?? '') === 'F' ? 'selected' : '' ?>>Femenino</option>
                    <option value="Otro" <?= ($usuario['sexo'] ?? '') === 'Otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="correo" class="form-label">Correo electrónico *</label>
                <input type="email" class="form-control" id="correo" name="correo" value="<?= old('correo', $usuario['correo']) ?>" required maxlength="255">
            </div>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono *</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?= old('telefono', $usuario['telefono']) ?>" required maxlength="20">
        </div>
        <h5 class="mt-4 mb-2">Dirección</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="codigo_postal" class="form-label">Código Postal *</label>
                <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" value="<?= old('codigo_postal', $usuario['codigo_postal']) ?>" required maxlength="10">
            </div>
            <div class="col-md-4 mb-3">
                <label for="colonia" class="form-label">Colonia *</label>
                <input type="text" class="form-control" id="colonia" name="colonia" value="<?= old('colonia', $usuario['colonia']) ?>" required maxlength="128">
            </div>
            <div class="col-md-4 mb-3">
                <label for="delegacion_municipio" class="form-label">Delegación/Municipio *</label>
                <input type="text" class="form-control" id="delegacion_municipio" name="delegacion_municipio" value="<?= old('delegacion_municipio', $usuario['delegacion_municipio']) ?>" required maxlength="128">
            </div>
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado *</label>
            <input type="text" class="form-control" id="estado" name="estado" value="<?= old('estado', $usuario['estado']) ?>" required maxlength="64">
        </div>
        <div class="mb-3">
            <label for="tipo_usuario_id" class="form-label">Tipo de usuario *</label>
            <select class="form-select" id="tipo_usuario_id" name="tipo_usuario_id" required>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" <?= (string)($usuario['tipo_usuario_id'] ?? '') === (string) $t['id'] ? 'selected' : '' ?>><?= esc($t['nombre']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="<?= base_url('usuarios/reportes') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    <?= form_close() ?>
</main>
<script>
document.getElementById('codigo_postal').addEventListener('blur', function() {
    var cp = this.value.replace(/\D/g, '');
    if (cp.length !== 5) return;
    var colonia = document.getElementById('colonia');
    var delegacion = document.getElementById('delegacion_municipio');
    var estado = document.getElementById('estado');
    fetch('<?= base_url('api/codigo-postal/') ?>' + cp)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.error) return;
            if (data.delegacion) delegacion.value = data.delegacion;
            if (data.estado) estado.value = data.estado;
            if (data.colonias && data.colonias.length === 1) colonia.value = data.colonias[0];
        });
});
</script>

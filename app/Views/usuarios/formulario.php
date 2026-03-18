<main class="container py-4">
    <h1 class="mb-4">Alta de usuario</h1>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session('errors') as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <?= form_open('usuarios', ['class' => 'needs-validation', 'novalidate' => '']) ?>
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?= old('nombre') ?>" required maxlength="128">
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellidos" class="form-label">Apellidos *</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?= old('apellidos') ?>" required maxlength="128">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sexo" class="form-label">Sexo *</label>
                <select class="form-select" id="sexo" name="sexo" required>
                    <option value="">Seleccione</option>
                    <option value="M" <?= old('sexo') === 'M' ? 'selected' : '' ?>>Masculino</option>
                    <option value="F" <?= old('sexo') === 'F' ? 'selected' : '' ?>>Femenino</option>
                    <option value="Otro" <?= old('sexo') === 'Otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="correo" class="form-label">Correo electrónico *</label>
                <input type="email" class="form-control" id="correo" name="correo" value="<?= old('correo') ?>" required maxlength="255">
            </div>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono *</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?= old('telefono') ?>" required maxlength="20">
        </div>
        <h5 class="mt-4 mb-2">Dirección</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="codigo_postal" class="form-label">Código Postal *</label>
                <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" value="<?= old('codigo_postal') ?>" required maxlength="10" placeholder="5 dígitos">
                <small class="text-muted">Al salir del campo se cargarán colonia, delegación y estado.</small>
            </div>
            <div class="col-md-4 mb-3">
                <label for="colonia" class="form-label">Colonia *</label>
                <select class="form-select" id="colonia" name="colonia" required>
                    <option value="">Primero ingrese el CP</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="delegacion_municipio" class="form-label">Delegación/Municipio *</label>
                <input type="text" class="form-control" id="delegacion_municipio" name="delegacion_municipio" value="<?= old('delegacion_municipio') ?>" required maxlength="128" readonly>
            </div>
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado *</label>
            <input type="text" class="form-control" id="estado" name="estado" value="<?= old('estado') ?>" required maxlength="64" readonly>
        </div>
        <div class="mb-3">
            <label for="tipo_usuario_id" class="form-label">Tipo de usuario *</label>
            <select class="form-select" id="tipo_usuario_id" name="tipo_usuario_id" required>
                <option value="">Seleccione</option>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" <?= (string) old('tipo_usuario_id') === (string) $t['id'] ? 'selected' : '' ?>><?= esc($t['nombre']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar usuario</button>
            <a href="<?= base_url() ?>" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    <?= form_close() ?>
</main>
<script>
(function() {
    var cpInput = document.getElementById('codigo_postal');
    var coloniaSelect = document.getElementById('colonia');
    var delegacionInput = document.getElementById('delegacion_municipio');
    var estadoInput = document.getElementById('estado');
    var baseUrl = '<?= base_url() ?>'.replace(/\/$/, '') + '/api/codigo-postal/';

    function limpiaDireccion() {
        coloniaSelect.innerHTML = '<option value="">Primero ingrese el CP</option>';
        delegacionInput.value = '';
        estadoInput.value = '';
    }

    cpInput.addEventListener('blur', function() {
        var cp = this.value.replace(/\D/g, '');
        if (cp.length !== 5) {
            limpiaDireccion();
            return;
        }
        coloniaSelect.innerHTML = '<option value="">Cargando...</option>';
        delegacionInput.value = '';
        estadoInput.value = '';
        fetch(baseUrl + cp, { method: 'GET', headers: { 'Accept': 'application/json' } })
            .then(function(r) {
                if (!r.ok) throw new Error('Error ' + r.status);
                return r.json();
            })
            .then(function(data) {
                coloniaSelect.innerHTML = '<option value="">Seleccione colonia</option>';
                if (data.error) {
                    coloniaSelect.innerHTML = '<option value="">No se encontraron datos para este CP</option>';
                    return;
                }
                delegacionInput.value = data.delegacion || '';
                estadoInput.value = data.estado || '';
                var colonias = data.colonias || [];
                colonias.forEach(function(c, i) {
                    var opt = document.createElement('option');
                    opt.value = (typeof c === 'object' && c !== null && c.value) ? c.value : c;
                    opt.textContent = (typeof c === 'object' && c !== null && c.label) ? c.label : c;
                    if (colonias.length === 1) opt.selected = true;
                    coloniaSelect.appendChild(opt);
                });
            })
            .catch(function() {
                coloniaSelect.innerHTML = '<option value="">Error al conectar. Revise el CP.</option>';
                delegacionInput.value = '';
                estadoInput.value = '';
            });
    });

    cpInput.addEventListener('input', function() {
        var cp = this.value.replace(/\D/g, '');
        if (cp.length !== 5) limpiaDireccion();
    });
})();
</script>

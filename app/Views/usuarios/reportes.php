<main class="container py-4">
    <h1 class="mb-4">Reporte de usuarios</h1>

    <?php if (session('success')): ?>
        <div class="alert alert-success"><?= esc(session('success')) ?></div>
    <?php endif ?>
    <?php if (session('error')): ?>
        <div class="alert alert-danger"><?= esc(session('error')) ?></div>
    <?php endif ?>

    <p class="mb-3">
        <a href="<?= base_url('usuarios/exportar-excel') ?>" class="btn btn-success">Exportar a Excel</a>
        <a href="<?= base_url('usuarios') ?>" class="btn btn-primary">Agregar usuario</a>
        <a href="<?= base_url() ?>" class="btn btn-outline-secondary">Dashboard</a>
        <span class="ms-3 text-muted small" id="reportes-ultima-actualizacion" aria-live="polite">Actualizando cada 10 s…</span>
    </p>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="reportes-tbody">
                <?php if (empty($usuarios)): ?>
                    <tr><td colspan="5" class="text-center">No hay usuarios registrados.</td></tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= (int) $u['id'] ?></td>
                            <td><?= esc($u['nombre'] . ' ' . $u['apellidos']) ?></td>
                            <td><?= esc($u['correo']) ?></td>
                            <td><span class="badge bg-<?= $u['estatus'] === 'activo' ? 'success' : 'secondary' ?>"><?= esc($u['estatus']) ?></span></td>
                            <td>
                                <a href="<?= base_url('usuarios/' . $u['id']) ?>" class="btn btn-sm btn-info">Ver</a>
                                <a href="<?= base_url('usuarios/' . $u['id'] . '/editar') ?>" class="btn btn-sm btn-warning">Editar</a>
                                <?php if ($u['estatus'] === 'activo'): ?>
                                    <?= form_open('usuarios/' . $u['id'] . '/eliminar', ['style' => 'display:inline']) ?>
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar este usuario?');">Eliminar</button>
                                    <?= form_close() ?>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</main>
<script>
(function() {
    var INTERVALO_MS = 10000;
    var baseUrl = '<?= base_url() ?>';
    var csrfName = '<?= csrf_token() ?>';
    var csrfHash = '<?= csrf_hash() ?>';
    var tbody = document.getElementById('reportes-tbody');
    var elActualizado = document.getElementById('reportes-ultima-actualizacion');

    function esc(s) {
        var div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
    }

    function renderizarFilas(data) {
        var usuarios = data.usuarios || [];
        if (data.actualizado) elActualizado.textContent = 'Última actualización: ' + data.actualizado;
        if (data.csrf_name) csrfName = data.csrf_name;
        if (data.csrf_hash) csrfHash = data.csrf_hash;

        if (usuarios.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay usuarios registrados.</td></tr>';
            return;
        }
        var html = '';
        usuarios.forEach(function(u) {
            var nombre = esc((u.nombre || '') + ' ' + (u.apellidos || ''));
            var correo = esc(u.correo || '');
            var estatus = u.estatus === 'activo' ? 'success' : 'secondary';
            var estatusText = esc(u.estatus || '');
            html += '<tr><td>' + (u.id || '') + '</td><td>' + nombre + '</td><td>' + correo + '</td>';
            html += '<td><span class="badge bg-' + estatus + '">' + estatusText + '</span></td><td>';
            html += '<a href="' + baseUrl + 'usuarios/' + u.id + '" class="btn btn-sm btn-info">Ver</a> ';
            html += '<a href="' + baseUrl + 'usuarios/' + u.id + '/editar" class="btn btn-sm btn-warning">Editar</a> ';
            if (u.estatus === 'activo') {
                html += '<form action="' + baseUrl + 'usuarios/' + u.id + '/eliminar" method="post" style="display:inline">';
                html += '<input type="hidden" name="' + csrfName + '" value="' + csrfHash + '">';
                html += '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'¿Desactivar este usuario?\');">Eliminar</button></form>';
            }
            html += '</td></tr>';
        });
        tbody.innerHTML = html;
    }

    function actualizar() {
        fetch(baseUrl + 'usuarios/reportes/json', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(renderizarFilas)
            .catch(function() { elActualizado.textContent = 'Error al actualizar'; });
    }

    actualizar();
    setInterval(actualizar, INTERVALO_MS);
})();
</script>

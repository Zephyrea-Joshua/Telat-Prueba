<main class="container py-4">
    <h1 class="mb-4">Detalle del usuario</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> <?= (int) $usuario['id'] ?></p>
            <p><strong>Nombre:</strong> <?= esc($usuario['nombre'] . ' ' . $usuario['apellidos']) ?></p>
            <p><strong>Sexo:</strong> <?= esc($usuario['sexo']) ?></p>
            <p><strong>Correo:</strong> <?= esc($usuario['correo']) ?></p>
            <p><strong>Teléfono:</strong> <?= esc($usuario['telefono']) ?></p>
            <p><strong>Tipo de usuario:</strong> <?= esc($usuario['tipo_nombre'] ?? '') ?></p>
            <p><strong>Dirección:</strong> CP <?= esc($usuario['codigo_postal']) ?>, <?= esc($usuario['colonia']) ?>, <?= esc($usuario['delegacion_municipio']) ?>, <?= esc($usuario['estado']) ?></p>
            <p><strong>Estatus:</strong> <span class="badge bg-<?= $usuario['estatus'] === 'activo' ? 'success' : 'secondary' ?>"><?= esc($usuario['estatus']) ?></span></p>
            <p><strong>Fecha de registro:</strong> <?= esc($usuario['fecha_registro']) ?></p>
        </div>
    </div>
    <p class="mt-3">
        <a href="<?= base_url('usuarios/' . $usuario['id'] . '/editar') ?>" class="btn btn-warning">Editar</a>
        <a href="<?= base_url('usuarios/reportes') ?>" class="btn btn-outline-secondary">Volver al reporte</a>
    </p>
</main>

<main class="container">
    <div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center">
        <h1 class="display-4">Dashboard</h1>
        <span class="badge badge-primary">Prueba Técnica</span>
        <p class="lead">
            <strong> Objetivo: </strong>Poder medir las habilidades de desarrollo, compresión, agilidad y manejo de algunas de las herramientas, framework y lenguajes de programación necesarias para la vacante de programador PHP dentro de la empresa.
        </p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 mb-3 text-center justify-content-center">
        <div class="col">
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h4 class="my-0 fw-normal">Usuarios</h4>
                </div>
                <div class="card-body">
                    <i class="fas fa-users fa-5x mb-4 text-muted"></i>
                    <a href="<?= base_url('usuarios') ?>" class="w-100 btn btn-lg btn-outline-primary">Agregar Usuarios</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h4 class="my-0 fw-normal">Reportes</h4>
                </div>
                <div class="card-body">
                    <i class="fas fa-chart-line fa-5x mb-4 text-muted"></i>
                    <a href="<?= base_url('usuarios/reportes') ?>" class="w-100 btn btn-lg btn-primary">Ver Reportes</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <p><strong>Requisitos para la prueba:</strong></p>
            <ul>
                <li>Uso del Framework Codeigniter 4</li>
                <li>Maquetación usando HTML5 y Bootstrap 5</li>
                <li>Base de Datos MySQL</li>
            </ul>
            <p><strong>NOTA:</strong> Puede usar librerías JS que crea necesarias y convenientes.</p>
        </div>
        <div class="col-md-4">
            <p><strong>Tiempo: 2h máximo </strong> <i>(hasta donde haya logrado hacer, enfocarse principalmente en la funcionalidad y menos en los detalles para ahorrar tiempo)</i></p>
            <p class="mb-0"> <strong>Plus:</strong> </p>
            <ul>
                <li>Hacer el diagrama de la BD</li>
                <li>Subir el Proyecto a Github</li>
            </ul>
        </div>
    </div>


</main>
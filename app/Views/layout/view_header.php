<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Prueba Técnica">
        <meta name="author" content="Natacha Alvarez">

        <title>Telat - Prueba Técnica</title>

        <!-- Bootstrap CSS -->
        <link href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet">
        <!-- Fontawesome -->
        <link href="<?php echo base_url('assets/css/fontawesome.min.css'); ?>" rel="stylesheet">
        <!-- Favicon -->
        <link rel="icon" href="<?php echo base_url('favicon.ico'); ?>">

    </head>
    <body>

        <header class="shadow-sm">

            <nav class="navbar navbar-expand-lg navbar-light bg-white">
                <a class="navbar-brand" href="<?= base_url() ?>" title="Ir al Dashboard">
                    <img class="mb-2" src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Telat - Dashboard" width="40" height="40"> Telat
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                    <ul class="navbar-nav ">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('usuarios') ?>">Agregar usuario</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('usuarios/reportes') ?>">Reportes</a>
                        </li>
                    </ul>

                </div>
            </nav>

        </header>





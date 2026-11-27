<?php
$baseUrl = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
if ($baseUrl === ".") {
    $baseUrl = "";
}
$tituloPagina = isset($tituloPagina) ? $tituloPagina : "Estudiantes";
$controladorActual = strtolower((string) ($_GET["c"] ?? "estudiante"));
$esHistorial = ($controladorActual === "historial");
$esEstudiantes = !$esHistorial;
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, "UTF-8") ?> | Colegio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/_plantilla/css/adminlte.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Mostrar u ocultar menú">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link">Sistema escolar</span>
                </li>
            </ul>
        </div>
    </nav>
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php" class="brand-link">
                <img src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/_plantilla/assets/img/AdminLTELogo.png"
                     alt="" class="brand-image opacity-75 shadow">
                <span class="brand-text fw-light">Colegio</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Menú principal">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
                    <li class="nav-item">
                        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php?c=estudiante&a=Inicio"
                           class="nav-link <?= $esEstudiantes ? "active" : "" ?>"
                           <?= $esEstudiantes ? 'aria-current="page"' : "" ?>>
                            <i class="nav-icon bi bi-people"></i>
                            <p>Estudiantes</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php?c=historial&a=Inicio"
                           class="nav-link <?= $esHistorial ? "active" : "" ?>"
                           <?= $esHistorial ? 'aria-current="page"' : "" ?>>
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>Historial</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3"><?= htmlspecialchars($tituloPagina, ENT_QUOTES, "UTF-8") ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php">Inicio</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($tituloPagina, ENT_QUOTES, "UTF-8") ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
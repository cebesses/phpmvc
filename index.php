<?php
require "modelos/BasedeDatos.php";

$metodoHttp = strtoupper($_SERVER["REQUEST_METHOD"] ?? "GET");
$controlador = $_GET["c"] ?? "inicio";
$accion = $_GET["a"] ?? ($metodoHttp === "PUT" ? "Actualizar" : "Inicio");

$ruta = "controladores/$controlador.controlador.php";

if (!file_exists($ruta)) {
    require "vistas/usuario/error.php";
    exit;
}

require_once $ruta;

$clase = ucwords($controlador) . "Controlador";
if (!class_exists($clase)) {
    require "vistas/usuario/error.php";
    exit;
}

$objeto = new $clase();

if (!method_exists($objeto, $accion)) {
    require "vistas/usuario/error.php";
    exit;
}

// Acciones que requieren un ID obligatorio
if ($accion === "Eliminar" || $accion === "Editar") {
    $id = $_GET["id"] ?? $_POST["id"] ?? null;

    if ($id === null || !ctype_digit((string) $id) || (int) $id <= 0) {
        header("Location: index.php?c=" . urlencode($controlador) . "&a=Inicio&error=1");
        exit;
    }

    $objeto->$accion((int) $id);
} else {
    $objeto->$accion();
}
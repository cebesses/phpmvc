<?php
require_once "modelos/HistorialAsistencia.php";
require_once "modelos/Estudiante.php";
require_once "modelos/Profesores.php";

class HistorialControlador
{
    public function Inicio()
    {
        $tituloPagina = "Historial de asistencia";
        $historiales = [];
        $estudiantes = [];
        $profesores = [];
        $error = null;

        try {
            $historiales = (new HistorialAsistencia())->ObtenerTodos();
            $estudiantes = (new Estudiante())->ObtenerTodos();
            $profesores  = (new Profesores())->ObtenerTodos();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "No se pudo cargar el historial.";
        }

        require "vistas/plantilla/encabezado.php";
        require "vistas/estudiantes/organizacion.php";
        require "vistas/plantilla/pie.php";
    }

    public function Registrar()
    {
        $idEstudiante = (int) ($_POST["id_estudiante"] ?? 0);
        $estado = trim((string) ($_POST["estado"] ?? "presente"));
        $estadosValidos = ["presente", "ausente", "tarde", "excusa"];

        if ($idEstudiante <= 0 || !in_array($estado, $estadosValidos, true)) {
            $this->redirigir("Inicio", "error=1");
        }

        try {
            (new HistorialAsistencia())->RegistrarParaEstudiante(
                $idEstudiante,
                $_POST["id_profesor"] ?? "",
                trim((string) ($_POST["fecha"] ?? date("Y-m-d"))),
                $_POST["grado"] ?? "",
                $_POST["materia_o_jornada"] ?? "",
                $estado,
                $_POST["fallas"] ?? 0,
                $_POST["observacion"] ?? "",
                $_POST["descripcion"] ?? ""
            );
            $this->redirigir("Inicio", "success=3");
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->redirigir("Inicio", "error=1");
        }
    }

    public function Agregar()
    {
        $grado = trim((string) ($_POST["grado"] ?? ""));
        if ($grado === "") {
            $this->redirigir("Inicio", "error=1");
        }

        try {
            (new HistorialAsistencia())->CrearConEstudiantes(
                $_POST["id_profesor"] ?? "",
                trim((string) ($_POST["fecha"] ?? date("Y-m-d"))),
                $grado,
                $_POST["materia_o_jornada"] ?? "",
                $_POST["observacion_general"] ?? ""
            );
            $this->redirigir("Inicio", "success=1");
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->redirigir("Inicio", "error=1");
        }
    }

    public function ActualizarDetalle()
    {
        $idDetalle = (int) ($_POST["id_detalle"] ?? 0);
        $estado = trim((string) ($_POST["estado"] ?? "presente"));
        $estadosValidos = ["presente", "ausente", "tarde", "excusa"];

        if ($idDetalle <= 0 || !in_array($estado, $estadosValidos, true)) {
            $this->redirigir("Inicio", "error=1");
        }

        try {
            (new HistorialAsistencia())->ActualizarDetalle(
                $idDetalle,
                $estado,
                $_POST["fallas"] ?? 0,
                $_POST["observacion"] ?? "",
                $_POST["descripcion"] ?? ""
            );
            $this->redirigir("Inicio", "success=3");
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->redirigir("Inicio", "error=1");
        }
    }

    public function Eliminar($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            $this->redirigir("Inicio", "error=1");
        }

        try {
            (new HistorialAsistencia())->Eliminar($id);
            $this->redirigir("Inicio", "success=2");
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->redirigir("Inicio", "error=1");
        }
    }

    private function redirigir($accion, $parametro)
    {
        header("Location: index.php?c=historial&a=" . $accion . "&" . $parametro);
        exit;
    }
}
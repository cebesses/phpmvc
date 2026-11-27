<?php
require_once "modelos/Estudiante.php";

class EstudianteControlador
{
    public function Inicio()
    {
        $tituloPagina = "Estudiantes";
        $estudiantes = [];
        $ciudades = [];
        $error = null;

        try {
            $modelo = new Estudiante();
            $estudiantes = $modelo->ObtenerTodos();
            $ciudades = $modelo->ObtenerCiudades();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "No se pudieron cargar los datos.";
        }

        require "vistas/plantilla/encabezado.php";
        require "vistas/estudiantes/listado.php";
        require "vistas/plantilla/pie.php";
    }

    public function Editar($id)
    {
        $tituloPagina = "Editar estudiante";
        $estudiante = null;
        $ciudades = [];
        $error = null;

        $id = (int) $id;
        if ($id <= 0) {
            header("Location: index.php?c=estudiante&a=Inicio&error=1");
            exit;
        }

        try {
            $modelo = new Estudiante();
            $estudiante = $modelo->ObtenerPorId($id);
            $ciudades = $modelo->ObtenerCiudades();

            if (!$estudiante) {
                header("Location: index.php?c=estudiante&a=Inicio&error=1");
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "No se pudo cargar el estudiante.";
        }

        require "vistas/plantilla/encabezado.php";
        require "vistas/estudiantes/editar.php";
        require "vistas/plantilla/pie.php";
    }

    public function Agregar()
    {
        $nombre = trim((string) ($_POST["nombre"] ?? ""));
        $documento = trim((string) ($_POST["documento"] ?? ""));
        $correo = trim((string) ($_POST["correo"] ?? ""));
        $grado = trim((string) ($_POST["grado"] ?? ""));
        $idCiudad = trim((string) ($_POST["id_ciudad"] ?? ""));

        if ($nombre === "" || $documento === "" || ($idCiudad !== "" && !ctype_digit($idCiudad))) {
            header("Location: index.php?c=estudiante&a=Inicio&error=1");
            exit;
        }

        $imagenRuta = null;

        if (isset($_FILES["imagen"]) && ($_FILES["imagen"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $imagenRuta = $this->procesarSubidaImagen($_FILES["imagen"]);
            if ($imagenRuta === false) {
                header("Location: index.php?c=estudiante&a=Inicio&error=1");
                exit;
            }
        }

        try {
            $modelo = new Estudiante();
            $modelo->Guardar($nombre, $documento, $correo, $grado, $idCiudad, $imagenRuta);
            header("Location: index.php?c=estudiante&a=Inicio&success=1");
            exit;
        } catch (PDOException $e) {
            if ($imagenRuta !== null && is_file(__DIR__ . "/../" . $imagenRuta)) {
                @unlink(__DIR__ . "/../" . $imagenRuta);
            }
            error_log($e->getMessage());
            header("Location: index.php?c=estudiante&a=Inicio&error=1");
            exit;
        }
    }

    public function Actualizar()
    {
        // Soporta POST tradicional o PUT con JSON
        $datos = $_POST;
        if (strtoupper($_SERVER["REQUEST_METHOD"] ?? "") === "PUT" && empty($datos)) {
            $json = json_decode(file_get_contents("php://input"), true);
            if (is_array($json)) {
                $datos = $json;
            }
        }

        $id = trim((string) ($datos["id"] ?? ($_GET["id"] ?? "")));
        $nombre = trim((string) ($datos["nombre"] ?? ""));
        $documento = trim((string) ($datos["documento"] ?? ""));
        $correo = trim((string) ($datos["correo"] ?? ""));
        $grado = trim((string) ($datos["grado"] ?? ""));
        $idCiudad = trim((string) ($datos["id_ciudad"] ?? ""));

        if (
            $id === "" || !ctype_digit($id) || (int) $id <= 0 ||
            $nombre === "" || $documento === "" ||
            ($idCiudad !== "" && !ctype_digit($idCiudad))
        ) {
            header("Location: index.php?c=estudiante&a=Inicio&error=1");
            exit;
        }

        $imagenNueva = null;

        if (isset($_FILES["imagen"]) && ($_FILES["imagen"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $imagenNueva = $this->procesarSubidaImagen($_FILES["imagen"]);
            if ($imagenNueva === false) {
                header("Location: index.php?c=estudiante&a=Editar&id=" . (int) $id . "&error=1");
                exit;
            }
        }

        try {
            $modelo = new Estudiante();
            $ok = $modelo->Actualizar((int) $id, $nombre, $documento, $correo, $grado, $idCiudad, $imagenNueva);

            if (!$ok) {
                if ($imagenNueva !== null && is_file(__DIR__ . "/../" . $imagenNueva)) {
                    @unlink(__DIR__ . "/../" . $imagenNueva);
                }
                header("Location: index.php?c=estudiante&a=Inicio&error=1");
                exit;
            }

            header("Location: index.php?c=estudiante&a=Inicio&success=3");
            exit;
        } catch (PDOException $e) {
            if ($imagenNueva !== null && is_file(__DIR__ . "/../" . $imagenNueva)) {
                @unlink(__DIR__ . "/../" . $imagenNueva);
            }
            error_log($e->getMessage());
            header("Location: index.php?c=estudiante&a=Inicio&error=1");
            exit;
        }
    }

    public function Eliminar($id)
    {
        try {
            (new Estudiante())->Eliminar($id);
            header("Location: index.php?c=estudiante&a=Inicio&success=2");
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            header("Location: index.php?c=estudiante&a=Inicio&error=1");
            exit;
        }
    }

    private function procesarSubidaImagen(array $archivo)
    {
        if (($archivo["error"] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return false;
        }

        $tmpPath = $archivo["tmp_name"] ?? "";
        $maxSize = 2 * 1024 * 1024; // 2 MB

        if (!is_uploaded_file($tmpPath) || ($archivo["size"] ?? 0) > $maxSize) {
            return false;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);

        $extensionesPermitidas = [
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/webp" => "webp",
        ];

        if (!isset($extensionesPermitidas[$mimeType])) {
            return false;
        }

        $directorioSubida = __DIR__ . "/../uploads/estudiantes";
        if (!is_dir($directorioSubida) && !mkdir($directorioSubida, 0755, true)) {
            return false;
        }

        $nombreArchivo = "est_" . bin2hex(random_bytes(8)) . "." . $extensionesPermitidas[$mimeType];
        $destinoFisico = $directorioSubida . "/" . $nombreArchivo;

        if (!move_uploaded_file($tmpPath, $destinoFisico)) {
            return false;
        }

        return "uploads/estudiantes/" . $nombreArchivo;
    }
}
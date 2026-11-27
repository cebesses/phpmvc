<?php
class Estudiante
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function ObtenerTodos()
    {
        $sql = "SELECT e.id, e.nombre, e.documento, e.correo, e.grado, e.imagen,
                       c.nombre_ciudad, c.departamento
                FROM estudiantes e
                LEFT JOIN ciudad c ON c.id_ciudad = e.id_ciudad
                ORDER BY e.id";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ObtenerPorId($id)
    {
        $sql = "SELECT id, nombre, documento, correo, grado, id_ciudad, imagen
                FROM estudiantes
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([(int) $id]);
        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

        return $estudiante ?: null;
    }

    public function ObtenerCiudades()
    {
        return $this->pdo->query(
            "SELECT id_ciudad, nombre_ciudad, departamento FROM ciudad ORDER BY nombre_ciudad"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Guardar($nombre, $documento, $correo, $grado, $idCiudad, $imagen = null)
    {
        $sql = "INSERT INTO estudiantes (nombre, documento, correo, grado, id_ciudad, imagen)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            trim($nombre),
            trim($documento),
            !empty(trim((string) $correo)) ? trim($correo) : null,
            !empty(trim((string) $grado)) ? trim($grado) : null,
            !empty($idCiudad) ? (int) $idCiudad : null,
            !empty($imagen) ? $imagen : null,
        ]);
    }

    public function Actualizar($id, $nombre, $documento, $correo, $grado, $idCiudad, $imagen = null)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $actual = $this->ObtenerPorId($id);
        if (!$actual) {
            return false;
        }

        $imagenActual = $actual['imagen'] ?? null;
        $imagenNueva  = !empty($imagen) ? $imagen : null;
        $imagenFinal  = $imagenNueva !== null ? $imagenNueva : $imagenActual;

        $sql = "UPDATE estudiantes
                SET nombre = ?,
                    documento = ?,
                    correo = ?,
                    grado = ?,
                    id_ciudad = ?,
                    imagen = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $actualizado = $stmt->execute([
            trim($nombre),
            trim($documento),
            !empty(trim((string) $correo)) ? trim($correo) : null,
            !empty(trim((string) $grado)) ? trim($grado) : null,
            !empty($idCiudad) ? (int) $idCiudad : null,
            $imagenFinal,
            $id,
        ]);

        if ($actualizado && $imagenNueva !== null && !empty($imagenActual) && $imagenActual !== $imagenNueva) {
            $this->eliminarArchivoSeguro($imagenActual);
        }

        return $actualizado;
    }

    public function Eliminar($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $stmtSelect = $this->pdo->prepare("SELECT imagen FROM estudiantes WHERE id = ?");
        $stmtSelect->execute([$id]);
        $imagen = $stmtSelect->fetchColumn();

        $eliminado = $this->pdo->prepare("DELETE FROM estudiantes WHERE id = ?")->execute([$id]);

        if ($eliminado && !empty($imagen)) {
            $this->eliminarArchivoSeguro($imagen);
        }

        return $eliminado;
    }

    private function eliminarArchivoSeguro($rutaRelativa)
    {
        $rutaBase = realpath(__DIR__ . "/..");
        if ($rutaBase === false) {
            return;
        }

        $rutaCompleta = $rutaBase . DIRECTORY_SEPARATOR . ltrim((string) $rutaRelativa, "/\\");
        $rutaReal = realpath($rutaCompleta);

        if (
            $rutaReal !== false &&
            strpos($rutaReal, $rutaBase . DIRECTORY_SEPARATOR) === 0 &&
            is_file($rutaReal)
        ) {
            @unlink($rutaReal);
        }
    }
}
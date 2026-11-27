<?php
class Profesores
{
    private $pdo;

    public function __construct($pdo = null)
    {
        $this->pdo = $pdo ?: BasedeDatos::Conectar();
    }

    public function ObtenerTodos()
    {
        $sql = "SELECT id_profesor, nombre, documento, correo, materia
                FROM profesores
                ORDER BY nombre ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ObtenerPorId($id)
    {
        $sql = "SELECT id_profesor, nombre, documento, correo, materia
                FROM profesores
                WHERE id_profesor = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([(int) $id]);
        $profesor = $stmt->fetch(PDO::FETCH_ASSOC);

        return $profesor ?: null;
    }

    public function Guardar($nombre, $documento, $correo, $materia)
    {
        $sql = "INSERT INTO profesores (nombre, documento, correo, materia)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            trim($nombre),
            trim($documento),
            !empty(trim((string) $correo)) ? trim($correo) : null,
            !empty(trim((string) $materia)) ? trim($materia) : null,
        ]);
    }

    public function Actualizar($id, $nombre, $documento, $correo, $materia)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $sql = "UPDATE profesores
                SET nombre = ?, documento = ?, correo = ?, materia = ?
                WHERE id_profesor = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            trim($nombre),
            trim($documento),
            !empty(trim((string) $correo)) ? trim($correo) : null,
            !empty(trim((string) $materia)) ? trim($materia) : null,
            $id,
        ]);
    }

    public function Eliminar($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $stmt = $this->pdo->prepare("DELETE FROM profesores WHERE id_profesor = ?");
        return $stmt->execute([$id]);
    }
}
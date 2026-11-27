<?php

class HistorialAsistencia
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function ObtenerTodos()
    {
        $sql = "SELECT d.id_detalle, d.id_historial, d.id_estudiante,
                       d.estado, d.fallas, d.observacion, d.descripcion,
                       h.fecha, h.grado, h.materia_o_jornada, h.observacion_general,
                       p.nombre AS profesor,
                       e.nombre AS estudiante, e.documento
                FROM detalle_asistencia d
                JOIN historial_asistencia h ON h.id_historial = d.id_historial
                LEFT JOIN profesores p ON p.id_profesor = h.id_profesor
                JOIN estudiantes e ON e.id = d.id_estudiante
                ORDER BY h.fecha DESC, d.id_detalle DESC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ObtenerPorEstudiante($idEstudiante)
    {
        $sql = "SELECT d.id_detalle, d.id_historial, d.estado, d.fallas,
                       d.observacion, d.descripcion,
                       h.fecha, h.grado, h.materia_o_jornada, h.observacion_general,
                       p.nombre AS profesor
                FROM detalle_asistencia d
                JOIN historial_asistencia h ON h.id_historial = d.id_historial
                LEFT JOIN profesores p ON p.id_profesor = h.id_profesor
                WHERE d.id_estudiante = ?
                ORDER BY h.fecha DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([(int) $idEstudiante]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function CrearConEstudiantes($idProfesor, $fecha, $grado, $materia, $observacionGeneral)
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO historial_asistencia (id_profesor, fecha, grado, materia_o_jornada, observacion_general)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $idProfesor !== "" && $idProfesor !== null ? (int) $idProfesor : null,
                $fecha,
                trim((string) $grado),
                trim((string) $materia) !== "" ? trim((string) $materia) : null,
                trim((string) $observacionGeneral) !== "" ? trim((string) $observacionGeneral) : null,
            ]);

            $idHistorial = (int) $this->pdo->lastInsertId();

            $stmtEst = $this->pdo->prepare(
                "INSERT INTO detalle_asistencia (id_historial, id_estudiante, estado, fallas)
                 SELECT ?, id, 'presente', 0 FROM estudiantes WHERE grado = ?"
            );
            $stmtEst->execute([$idHistorial, trim((string) $grado)]);

            $this->pdo->commit();
            return $idHistorial;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function ActualizarDetalle($idDetalle, $estado, $fallas, $observacion, $descripcion)
    {
        $idDetalle = (int) $idDetalle;
        if ($idDetalle <= 0) {
            return false;
        }

        $sql = "UPDATE detalle_asistencia
                SET estado = ?, fallas = ?, observacion = ?, descripcion = ?
                WHERE id_detalle = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $estado,
            max(0, (int) $fallas),
            trim((string) $observacion) !== "" ? trim((string) $observacion) : null,
            trim((string) $descripcion) !== "" ? trim((string) $descripcion) : null,
            $idDetalle,
        ]);
    }

    public function Eliminar($idHistorial)
    {
        $idHistorial = (int) $idHistorial;
        if ($idHistorial <= 0) {
            return false;
        }

        $this->pdo->beginTransaction();

        try {
            $stmtDet = $this->pdo->prepare("DELETE FROM detalle_asistencia WHERE id_historial = ?");
            $stmtDet->execute([$idHistorial]);

            $stmtHis = $this->pdo->prepare("DELETE FROM historial_asistencia WHERE id_historial = ?");
            $stmtHis->execute([$idHistorial]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function RegistrarParaEstudiante($idEstudiante, $idProfesor, $fecha, $grado, $materia, $estado, $fallas, $observacion, $descripcion)
    {
        $idEstudiante = (int) $idEstudiante;
        if ($idEstudiante <= 0) {
            return false;
        }

        $this->pdo->beginTransaction();

        try {
            $gradoFinal = trim((string) $grado);
            if ($gradoFinal === "") {
                $stmtGrado = $this->pdo->prepare("SELECT grado FROM estudiantes WHERE id = ?");
                $stmtGrado->execute([$idEstudiante]);
                $gradoFinal = (string) ($stmtGrado->fetchColumn() ?: "General");
            }

            $stmtBuscar = $this->pdo->prepare(
                "SELECT id_historial FROM historial_asistencia
                 WHERE fecha = ? AND grado = ?
                 ORDER BY id_historial DESC LIMIT 1"
            );
            $stmtBuscar->execute([$fecha, $gradoFinal]);
            $idHistorial = (int) ($stmtBuscar->fetchColumn() ?: 0);

            if ($idHistorial <= 0) {
                $stmtHis = $this->pdo->prepare(
                    "INSERT INTO historial_asistencia (id_profesor, fecha, grado, materia_o_jornada)
                     VALUES (?, ?, ?, ?)"
                );
                $stmtHis->execute([
                    $idProfesor !== "" && $idProfesor !== null ? (int) $idProfesor : null,
                    $fecha,
                    $gradoFinal,
                    trim((string) $materia) !== "" ? trim((string) $materia) : null,
                ]);
                $idHistorial = (int) $this->pdo->lastInsertId();
            }

            $stmtDetBuscar = $this->pdo->prepare(
                "SELECT id_detalle FROM detalle_asistencia
                 WHERE id_historial = ? AND id_estudiante = ?
                 LIMIT 1"
            );
            $stmtDetBuscar->execute([$idHistorial, $idEstudiante]);
            $idDetalle = (int) ($stmtDetBuscar->fetchColumn() ?: 0);

            $obs = trim((string) $observacion) !== "" ? trim((string) $observacion) : null;
            $desc = trim((string) $descripcion) !== "" ? trim((string) $descripcion) : null;
            $fallasLimpias = max(0, (int) $fallas);

            if ($idDetalle > 0) {
                $stmtUpd = $this->pdo->prepare(
                    "UPDATE detalle_asistencia
                     SET estado = ?, fallas = ?, observacion = ?, descripcion = ?
                     WHERE id_detalle = ?"
                );
                $stmtUpd->execute([$estado, $fallasLimpias, $obs, $desc, $idDetalle]);
            } else {
                $stmtIns = $this->pdo->prepare(
                    "INSERT INTO detalle_asistencia (id_historial, id_estudiante, estado, fallas, observacion, descripcion)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmtIns->execute([$idHistorial, $idEstudiante, $estado, $fallasLimpias, $obs, $desc]);
            }

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
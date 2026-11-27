<?php
$historiales = $historiales ?? [];
$estudiantes = $estudiantes ?? [];
$profesores = $profesores ?? [];
$error = $error ?? null;
$success = $_GET["success"] ?? null;
$errorQuery = $_GET["error"] ?? null;
?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<?php if ($errorQuery): ?>
    <div class="alert alert-danger">Revisa los datos ingresados e intenta nuevamente.</div>
<?php endif; ?>

<?php if ($success === "1"): ?>
    <div class="alert alert-success">Sesión creada con los estudiantes del grado.</div>
<?php elseif ($success === "2"): ?>
    <div class="alert alert-success">Registro eliminado.</div>
<?php elseif ($success === "3"): ?>
    <div class="alert alert-success">Asistencia y observación guardadas.</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title mb-0">Registrar asistencia / observación</h3>
            </div>
            <div class="card-body">
                <form action="index.php?c=historial&a=Registrar" method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Estudiante</label>
                        <select name="id_estudiante" class="form-select" required>
                            <option value="">-- Selecciona un estudiante --</option>
                            <?php foreach ($estudiantes as $est): ?>
                                <option value="<?= (int) $est["id"] ?>">
                                    <?= htmlspecialchars($est["nombre"], ENT_QUOTES, "UTF-8") ?>
                                    <?= !empty($est["grado"]) ? " — Grado " . htmlspecialchars($est["grado"], ENT_QUOTES, "UTF-8") : "" ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="<?= date("Y-m-d") ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="presente">Presente</option>
                            <option value="ausente">Ausente</option>
                            <option value="tarde">Tarde</option>
                            <option value="excusa">Excusa</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Fallas</label>
                        <input type="number" name="fallas" min="0" value="0" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Profesor</label>
                        <select name="id_profesor" class="form-select">
                            <option value="">-- Sin asignar --</option>
                            <?php foreach ($profesores as $prof): ?>
                                <option value="<?= (int) $prof["id_profesor"] ?>">
                                    <?= htmlspecialchars($prof["nombre"], ENT_QUOTES, "UTF-8") ?>
                                    <?= !empty($prof["materia"]) ? " (" . htmlspecialchars($prof["materia"], ENT_QUOTES, "UTF-8") . ")" : "" ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Materia / Jornada</label>
                        <input type="text" name="materia_o_jornada" class="form-control" placeholder="Ej. Matemáticas">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Observación</label>
                        <input type="text" name="observacion" class="form-control" placeholder="Ej. Llegó tarde o llamada de atención">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" rows="2" class="form-control" placeholder="Detalle de la observación o seguimiento"></textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle"></i> Guardar registro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title mb-0">Crear sesión por grado</h3>
            </div>
            <div class="card-body">
                <form action="index.php?c=historial&a=Agregar" method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Grado</label>
                        <input type="text" name="grado" class="form-control" placeholder="Ej. 10A" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="<?= date("Y-m-d") ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Profesor</label>
                        <select name="id_profesor" class="form-select">
                            <option value="">-- Sin asignar --</option>
                            <?php foreach ($profesores as $prof): ?>
                                <option value="<?= (int) $prof["id_profesor"] ?>">
                                    <?= htmlspecialchars($prof["nombre"], ENT_QUOTES, "UTF-8") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Materia / Jornada</label>
                        <input type="text" name="materia_o_jornada" class="form-control" placeholder="Ej. Matemáticas">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Observación general</label>
                        <input type="text" name="observacion_general" class="form-control" placeholder="Opcional">
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-folder-plus"></i> Crear sesión del grado
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title mb-0">Historial de asistencia y observaciones</h3>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Grado</th>
                    <th>Estado</th>
                    <th>Fallas</th>
                    <th>Observación</th>
                    <th>Descripción</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($historiales)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">Aún no hay registros de asistencia.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($historiales as $fila): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila["fecha"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                            <td>
                                <strong><?= htmlspecialchars($fila["estudiante"] ?? "", ENT_QUOTES, "UTF-8") ?></strong>
                                <small class="text-muted d-block">
                                    <?= htmlspecialchars($fila["profesor"] ?? "Sin profesor", ENT_QUOTES, "UTF-8") ?>
                                    <?= !empty($fila["materia_o_jornada"]) ? " · " . htmlspecialchars($fila["materia_o_jornada"], ENT_QUOTES, "UTF-8") : "" ?>
                                </small>
                            </td>
                            <td><?= htmlspecialchars($fila["grado"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($fila["estado"] ?? "", ENT_QUOTES, "UTF-8") ?></span></td>
                            <td><?= (int) ($fila["fallas"] ?? 0) ?></td>
                            <td><?= htmlspecialchars($fila["observacion"] ?? "—", ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($fila["descripcion"] ?? "—", ENT_QUOTES, "UTF-8") ?></td>
                            <td class="text-end">
                                <a href="index.php?c=historial&a=Eliminar&id=<?= (int) $fila["id_historial"] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   title="Eliminar sesión"
                                   onclick="return confirm('¿Eliminar esta sesión de asistencia?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
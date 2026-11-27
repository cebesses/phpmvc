<div class="row mb-3">
    <div class="col-12">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= count($estudiantes) ?></h3>
                <p>Estudiantes registrados</p>
            </div>
            <i class="small-box-icon bi bi-mortarboard" aria-hidden="true"></i>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Agregar estudiante</h3>
    </div>

    <form method="post" action="index.php?c=estudiante&amp;a=Agregar" enctype="multipart/form-data">
        <div class="card-body">

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required>
                </div>

                <div class="col-md-6">
                    <label for="documento" class="form-label">Documento</label>
                    <input type="text" class="form-control" id="documento" name="documento" maxlength="20" required>
                </div>

                <div class="col-md-4">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" id="correo" name="correo" maxlength="100">
                </div>

                <div class="col-md-4">
                    <label for="grado" class="form-label">Grado</label>
                    <input type="text" class="form-control" id="grado" name="grado" maxlength="20">
                </div>

                <div class="col-md-4">
                    <label for="imagen" class="form-label">Foto del estudiante</label>
                    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                </div>

                <div class="col-md-4">
                    <label for="id_ciudad" class="form-label">Ciudad</label>
                    <select class="form-select" id="id_ciudad" name="id_ciudad">
                        <option value="">Sin ciudad</option>
                        <?php foreach ($ciudades as$ciudad): ?>
                            <option value="<?= (int) $ciudad["id_ciudad"] ?>">
                                <?= htmlspecialchars($ciudad["nombre_ciudad"] . " - " . $ciudad["departamento"], ENT_QUOTES, "UTF-8") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                Agregar estudiante
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Listado de estudiantes</h3>
    </div>

    <div class="card-body">

        <?php if ($error !== null): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>

        <?php elseif (count($estudiantes) === 0): ?>
            <p class="mb-0">No hay estudiantes registrados.</p>

        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Imagen</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Documento</th>
                            <th scope="col">Correo</th>
                            <th scope="col">Grado</th>
                            <th scope="col">Ciudad</th>
                            <th scope="col">Departamento</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($estudiantes as$estudiante): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $estudiante["id"], ENT_QUOTES, "UTF-8") ?></td>

                                <td>
                                    <?php if (!empty($estudiante["imagen"])): ?>
                                        <img src="<?= htmlspecialchars((string) $estudiante["imagen"], ENT_QUOTES, "UTF-8") ?>"
                                             alt="Foto de <?= htmlspecialchars((string) $estudiante["nombre"], ENT_QUOTES, "UTF-8") ?>"
                                             width="50" height="50" class="rounded object-fit-cover">
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars((string) $estudiante["nombre"], ENT_QUOTES, "UTF-8") ?></td>

                                <td><?= htmlspecialchars((string) $estudiante["documento"], ENT_QUOTES, "UTF-8") ?></td>

                                <td><?= htmlspecialchars((string) ($estudiante["correo"] ?? "—"), ENT_QUOTES, "UTF-8") ?></td>

                                <td><?= htmlspecialchars((string) ($estudiante["grado"] ?? "—"), ENT_QUOTES, "UTF-8") ?></td>

                                <td><?= htmlspecialchars((string) ($estudiante["nombre_ciudad"] ?? "—"), ENT_QUOTES, "UTF-8") ?></td>

                                <td><?= htmlspecialchars((string) ($estudiante["departamento"] ?? "—"), ENT_QUOTES, "UTF-8") ?></td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <button type="button"
                                                class="btn btn-danger btn-sm btn-editar"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarEstudiante"
                                                data-id="<?= (int) $estudiante["id"] ?>"
                                                data-nombre="<?= htmlspecialchars((string) $estudiante["nombre"], ENT_QUOTES, "UTF-8") ?>"
                                                data-documento="<?= htmlspecialchars((string) $estudiante["documento"], ENT_QUOTES, "UTF-8") ?>"
                                                data-correo="<?= htmlspecialchars((string) ($estudiante["correo"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                data-grado="<?= htmlspecialchars((string) ($estudiante["grado"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                data-id-ciudad="<?= htmlspecialchars((string) ($estudiante["id_ciudad"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                data-imagen="<?= htmlspecialchars((string) ($estudiante["imagen"] ?? ""), ENT_QUOTES, "UTF-8") ?>">
                                            Editar
                                        </button>

                                        <form method="post" action="index.php?c=estudiante&amp;a=Eliminar"
                                              onsubmit="return confirm('ENTONCES ELIMANDO NO?')">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $estudiante["id"], ENT_QUOTES, "UTF-8") ?>">
                                            <button type="submit" class="btn btn-blue btn-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </div>

    <div class="card-footer">
        <?= count($estudiantes) ?> registro(s)
    </div>
</div>

<!-- Modal Editar Estudiante -->
<div class="modal fade" id="modalEditarEstudiante" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="post" action="index.php?c=estudiante&amp;a=Actualizar" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar estudiante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="edit_nombre" name="nombre" maxlength="100" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_documento" class="form-label">Documento</label>
                            <input type="text" class="form-control" id="edit_documento" name="documento" maxlength="20" required>
                        </div>

                        <div class="col-md-4">
                            <label for="edit_correo" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="edit_correo" name="correo" maxlength="100">
                        </div>

                        <div class="col-md-4">
                            <label for="edit_grado" class="form-label">Grado</label>
                            <input type="text" class="form-control" id="edit_grado" name="grado" maxlength="20">
                        </div>

                        <div class="col-md-4">
                            <label for="edit_id_ciudad" class="form-label">Ciudad</label>
                            <select class="form-select" id="edit_id_ciudad" name="id_ciudad">
                                <option value="">Sin ciudad</option>
                                <?php foreach ($ciudades as$ciudad): ?>
                                    <option value="<?= (int) $ciudad["id_ciudad"] ?>">
                                        <?= htmlspecialchars($ciudad["nombre_ciudad"] . " - " . $ciudad["departamento"], ENT_QUOTES, "UTF-8") ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label for="edit_imagen" class="form-label">Nueva foto (opcional)</label>
                            <input type="file" class="form-control" id="edit_imagen" name="imagen" accept="image/*">
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <img id="edit_imagen_preview" src="" alt="Foto actual" width="50" height="50" class="rounded object-fit-cover d-none">
                            <span id="edit_sin_imagen" class="text-muted small">Sin foto actual</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".btn-editar").forEach(function (btn) {
        btn.addEventListener("click", function () {
            document.getElementById("edit_id").value = this.dataset.id || "";
            document.getElementById("edit_nombre").value = this.dataset.nombre || "";
            document.getElementById("edit_documento").value = this.dataset.documento || "";
            document.getElementById("edit_correo").value = this.dataset.correo || "";
            document.getElementById("edit_grado").value = this.dataset.grado || "";
            document.getElementById("edit_id_ciudad").value = this.dataset.idCiudad || "";
            document.getElementById("edit_imagen").value = "";

            const imgPreview = document.getElementById("edit_imagen_preview");
            const sinImagen = document.getElementById("edit_sin_imagen");
            if (this.dataset.imagen) {
                imgPreview.src = this.dataset.imagen;
                imgPreview.classList.remove("d-none");
                sinImagen.classList.add("d-none");
            } else {
                imgPreview.src = "";
                imgPreview.classList.add("d-none");
                sinImagen.classList.remove("d-none");
            }
        });
    });
});
</script>
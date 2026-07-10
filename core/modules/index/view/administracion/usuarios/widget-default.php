<?php
$users = UserData::getAll();
?>
<div class="container-fluid">
    <!-- Encabezado y botón de Nuevo Usuario -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0">Gestión de Usuarios</h1>
        </div>
        <div class="col-sm-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newUserModal">
                    <i class="bi bi-person-plus-fill me-2"></i> Nuevo Usuario
                </button>
            </div>
        </div>
    </div>

    <!-- Tarjeta con la tabla de usuarios -->
    <div class="card shadow">
        <div class="card-header">
            <h3 class="card-title">Usuarios del Sistema</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Rol Principal</th>
                            <th>Estado</th>
                            <th>Último Acceso</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0) : ?>
                            <?php foreach ($users as $index => $user) : ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo !empty($user->foto) ? 'uploads/fotos/' . $user->foto : 'dist/img/user_default.png'; ?>" alt="Avatar" class="rounded-circle me-2" width="40" height="40">
                                            <div>
                                                <strong><?php echo htmlspecialchars($user->apellidos . ' ' . $user->nombres); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($user->username); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user->email); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($user->rol_nombre ?? 'Sin rol'); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($user->activo) : ?>
                                            <span class="badge text-bg-success">Activo</span>
                                        <?php else : ?>
                                            <span class="badge text-bg-danger">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $user->ultimo_acceso ? date('Y-m-d h:i A', strtotime($user->ultimo_acceso)) : 'Nunca'; ?></td>
                                    <td class="text-center">
                                        <a href="./?view=edituser&id=<?php echo $user->cedula; ?>" class="btn btn-sm btn-warning" title="Editar Usuario"><i class="bi bi-pencil-square"></i></a>
                                        <a href="#" class="btn btn-sm btn-secondary" title="Asignar Roles"><i class="bi bi-shield-lock"></i></a>
                                        <?php if ($user->activo) : ?>
                                            <a href="./?action=deactivateuser&id=<?php echo $user->cedula; ?>" class="btn btn-sm btn-danger" title="Desactivar Usuario" onclick="return confirm('¿Está seguro de que desea desactivar a este usuario?');"><i class="bi bi-trash"></i></a>
                                        <?php else : ?>
                                            <a href="./?action=activateuser&id=<?php echo $user->cedula; ?>" class="btn btn-sm btn-success" title="Reactivar Usuario" onclick="return confirm('¿Está seguro de que desea reactivar a este usuario?');"><i class="bi bi-arrow-counterclockwise"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center">No se encontraron usuarios registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Nuevo Usuario -->
<div class="modal fade" id="newUserModal" tabindex="-1" aria-labelledby="newUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newUserModalLabel">Registrar Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="./?action=adduser" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cedula" class="form-label">Cédula</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Fotografía de Perfil</label>
                        <input class="form-control" type="file" id="foto" name="foto" accept="image/*">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-2"></i>
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
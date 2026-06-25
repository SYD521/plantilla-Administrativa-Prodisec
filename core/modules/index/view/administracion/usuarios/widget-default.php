<div class="container-fluid">
    <!-- Encabezado y botón de Nuevo Usuario -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0">Gestión de Usuarios</h1>
        </div>
        <div class="col-sm-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="#" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill me-2"></i> Nuevo Usuario
                </a>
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
                        <!-- Fila de ejemplo 1 -->
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="uploads/fotos/rene.jpeg" alt="Avatar" class="rounded-circle me-2" width="40" height="40">
                                    <div>
                                        <strong>René Pilataxi A.</strong><br>
                                        <small class="text-muted">rpilataxi</small>
                                    </div>
                                </div>
                            </td>
                            <td>admin@prodisec.com</td>
                            <td><span class="badge bg-primary">Administrador</span></td>
                            <td><span class="badge text-bg-success">Activo</span></td>
                            <td>2026-06-23 10:30 AM</td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-warning" title="Editar Usuario"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="btn btn-sm btn-secondary" title="Asignar Roles"><i class="bi bi-shield-lock"></i></a>
                                <a href="#" class="btn btn-sm btn-danger" title="Desactivar Usuario"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <!-- Fila de ejemplo 2 -->
                        <tr>
                            <td>2</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="uploads/fotos/samara.jpeg" alt="Avatar" class="rounded-circle me-2" width="40" height="40">
                                    <div>
                                        <strong>Samara Puga</strong><br>
                                        <small class="text-muted">spuga</small>
                                    </div>
                                </div>
                            </td>
                            <td>samara.puga@prodisec.com</td>
                            <td><span class="badge bg-info">Gerente Comercial</span></td>
                            <td><span class="badge text-bg-success">Activo</span></td>
                            <td>2026-06-22 08:15 AM</td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-warning" title="Editar Usuario"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="btn btn-sm btn-secondary" title="Asignar Roles"><i class="bi bi-shield-lock"></i></a>
                                <a href="#" class="btn btn-sm btn-danger" title="Desactivar Usuario"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
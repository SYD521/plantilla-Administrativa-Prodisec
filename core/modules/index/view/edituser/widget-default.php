<?php
$user = null;
if (isset($_GET['id'])) {
    $user = UserData::getById($_GET['id']);
}

if ($user == null) {
    // Manejar el caso en que el usuario no se encuentre
    echo "<div class='alert alert-danger'>Usuario no encontrado.</div>";
    return;
}
?>

<div class="container-fluid">
    <!-- Encabezado -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0">Editar Usuario</h1>
        </div>
        <div class="col-sm-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="./?view=administracion/usuarios" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Volver a la Lista
                </a>
            </div>
        </div>
    </div>

    <!-- Tarjeta con el formulario de edición -->
    <div class="card shadow">
        <div class="card-header">
            <h3 class="card-title">Editando a <?php echo htmlspecialchars($user->nombres . ' ' . $user->apellidos); ?></h3>
        </div>
        <div class="card-body">
            <form action="./?action=updateuser" method="POST">
                <input type="hidden" name="cedula" value="<?php echo $user->cedula; ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombres" class="form-label">Nombres</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo htmlspecialchars($user->nombres); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($user->apellidos); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user->email); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="cedula_display" class="form-label">Cédula</label>
                    <input type="text" class="form-control" id="cedula_display" value="<?php echo htmlspecialchars($user->cedula); ?>" disabled>
                    <small class="form-text text-muted">La cédula no se puede modificar.</small>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle-fill me-2"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

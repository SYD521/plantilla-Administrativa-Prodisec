<div class="container-fluid">
    <!-- Encabezado y botón de Nuevo Cliente -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0">Gestionar Clientes</h1>
        </div>
        <div class="col-sm-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="#" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i> Nuevo Cliente
                </a>
            </div>
        </div>
    </div>

    <!-- Tabla de Clientes -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Listado de Clientes</h3>
            <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Buscar cliente...">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre / Razón Social</th>
                        <th>RUC / C.I.</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Fila de ejemplo 1 -->
                    <tr>
                        <td>1</td>
                        <td>Supermercado El Ahorro</td>
                        <td>1790001112001</td>
                        <td>compras@elahorro.com</td>
                        <td>0987654321</td>
                        <td><span class="badge bg-success">Activo</span></td>
                        <td class="text-center">
                            <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></a>
                        </td>
                    </tr>
                    <!-- Fila de ejemplo 2 -->
                    <tr>
                        <td>2</td>
                        <td>Minimarket La Esquina</td>
                        <td>0912345678001</td>
                        <td>gerencia@laesquina.ec</td>
                        <td>0991234567</td>
                        <td><span class="badge bg-success">Activo</span></td>
                        <td class="text-center">
                            <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></a>
                        </td>
                    </tr>
                    <!-- Fila de ejemplo 3 -->
                    <tr>
                        <td>3</td>
                        <td>Distribuidora XYZ</td>
                        <td>1798765432001</td>
                        <td>contacto@xyz.com</td>
                        <td>(02) 255-8888</td>
                        <td><span class="badge bg-danger">Inactivo</span></td>
                        <td class="text-center">
                            <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer clearfix">
            <ul class="pagination pagination-sm m-0 float-end">
                <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
            </ul>
        </div>
    </div>
</div>
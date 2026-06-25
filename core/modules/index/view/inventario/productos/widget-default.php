<div class="container-fluid">
    <!-- Encabezado y botón de Nuevo Producto -->
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0">Productos</h1>
        </div>
        <div class="col-sm-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="#" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i> Nuevo Producto
                </a>
            </div>
        </div>
    </div>

    <!-- Listado de Productos en formato de tarjetas -->
    <div class="row">
        <!-- Producto de ejemplo 1 -->
        <div class="col-md-6 col-lg-4">
            <div class="card card-primary card-outline shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Gaseosa Coca-Cola 3L</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="./uploads/fotos/cola.jpg" alt="Imagen de Producto" class="img-fluid rounded" style="max-height: 120px;">
                    </div>
                    <p class="card-text text-muted">Bebida carbonatada sabor cola no retornable.</p>
                    
                    <p class="mb-1"><strong>SKU:</strong> BEB-COL-3L</p>
                    <p class="mb-1"><strong>Precio:</strong> $2.50</p>
                    <p class="mb-2"><strong>Stock:</strong> <span class="badge bg-success">150 unidades</span></p>
                </div>
                <div class="card-footer bg-light">
                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i> Editar</a>
                    <a href="#" class="btn btn-sm btn-outline-secondary float-end">Detalles</a>
                </div>
            </div>
        </div>

        <!-- Producto de ejemplo 2 -->
        <div class="col-md-6 col-lg-4">
            <div class="card card-warning card-outline shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Papas fritas Lays 150g</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="./uploads/fotos/papas.jpg" alt="Imagen de Producto" class="img-fluid rounded" style="max-height: 120px;">
                    </div>
                    <p class="card-text text-muted">Hojuelas de papa fritas con sal.</p>
                    
                    <p class="mb-1"><strong>SKU:</strong> SNK-PAP-150G</p>
                    <p class="mb-1"><strong>Precio:</strong> $0.75</p>
                    <p class="mb-2"><strong>Stock:</strong> <span class="badge bg-warning">35 unidades</span></p>
                </div>
                <div class="card-footer bg-light">
                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i> Editar</a>
                    <a href="#" class="btn btn-sm btn-outline-secondary float-end">Detalles</a>
                </div>
            </div>
        </div>

        <!-- Producto de ejemplo 3 (Sin stock) -->
        <div class="col-md-6 col-lg-4">
            <div class="card card-danger card-outline shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Galletas Amor Fresa 12un.</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="./uploads/fotos/galletas.jpg" alt="Imagen de Producto" class="img-fluid rounded" style="max-height: 120px;">
                    </div>
                    <p class="card-text text-muted">Galletas tipo wafer sabor a fresa.</p>
                    <p class="mb-1"><strong>SKU:</strong> GAL-CHO-12U</p>
                    <p class="mb-1"><strong>Precio:</strong> $1.75</p>
                    <p class="mb-2"><strong>Stock:</strong> <span class="badge bg-danger">0 unidades</span></p>
                </div>
                <div class="card-footer bg-light">
                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i> Editar</a>
                    <a href="#" class="btn btn-sm btn-outline-secondary float-end">Detalles</a>
                </div>
            </div>
        </div>
    </div>
</div>
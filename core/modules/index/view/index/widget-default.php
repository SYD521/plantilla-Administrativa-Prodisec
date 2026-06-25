<?php
UserData::verificaSession();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$nombreUsuario = explode(" ", $_SESSION['user_apenom'])[2] ?? 'Usuario';
?>

<!--begin::Row-->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title">¡Bienvenido de nuevo, <?php echo htmlspecialchars($nombreUsuario); ?>!</h4><br>
                <p class="card-text">
                    Este es el panel de control de PRODISEC. Tu rol actual es:
                    <strong><?php echo htmlspecialchars($_SESSION['user_rol']); ?></strong>.
                </p>
            </div>
        </div>
    </div>
</div>
<!--end::Row-->

<!--begin::Row-->
<div class="row">
    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 1-->
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>$ 1,250.75</h3>
                <p>Ventas del Día</p>
            </div>
            <div class="icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Más información <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
        <!--end::Small Box Widget 1-->
    </div>
    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 2-->
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>8</h3>
                <p>Nuevas Órdenes de Compra</p>
            </div>
            <div class="icon">
                <i class="bi bi-truck"></i>
            </div>
            <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Más información <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
        <!--end::Small Box Widget 2-->
    </div>
    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 3-->
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>15</h3>
                <p>Productos con Bajo Stock</p>
            </div>
            <div class="icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <a href="./?view=inventario/productos" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                Más información <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
        <!--end::Small Box Widget 3-->
    </div>
    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 4-->
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3>278</h3>
                <p>Total de Productos</p>
            </div>
            <div class="icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <a href="./?view=inventario/productos" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Más información <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
        <!--end::Small Box Widget 4-->
    </div>
</div>
<!--end::Row-->

<!--begin::Row-->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Actividad Reciente</h3>
            </div>
            <div class="card-body">
                <p>Aquí se podría mostrar un gráfico de ventas de los últimos 30 días, una lista de las últimas órdenes de compra recibidas o los productos más vendidos.</p>
                <p>Esta sección es ideal para dar una visión rápida de las operaciones críticas del negocio.</p>
            </div>
        </div>
    </div>
</div>
<!--end::Row-->
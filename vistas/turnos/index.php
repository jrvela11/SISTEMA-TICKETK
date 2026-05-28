<?php
// RED DE SEGURIDAD: Si el controlador no mandó $turno_activo, la tomamos del header
if (!isset($turno_activo)) {
    $turno_activo = $turno_activo_header ?? false;
}

// EL TOQUE DE MAGIA: Adivinar el turno según la hora actual en Perú
date_default_timezone_set('America/Lima');

$hora_actual = (int)date('H');
$turno_sugerido = "";

if ($hora_actual >= 6 && $hora_actual < 14) {
    $turno_sugerido = "Mañana";
} elseif ($hora_actual >= 14 && $hora_actual < 22) {
    $turno_sugerido = "Tarde";
} else {
    $turno_sugerido = "Noche";
}
?>

<div id="layoutSidenav_content">

    <main class="bg-light py-4">

        <div class="container-fluid px-4">

            <!-- TITULO -->
            <div class="mb-4">

                <h1 class="font-weight-bold text-dark mb-1">
                    <i class="fas fa-cash-register text-primary mr-2"></i>
                    Mi Turno / Caja
                </h1>

                <p class="text-muted mb-0">
                    Gestión y control de apertura, movimientos y cierre de caja.
                </p>

            </div>

            <!-- ALERTAS -->
            <?php if(isset($_SESSION['mensaje_exito'])): ?>

                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-lg" role="alert">

                    <i class="fas fa-check-circle mr-2"></i>

                    <?php
                        echo $_SESSION['mensaje_exito'];
                        unset($_SESSION['mensaje_exito']);
                    ?>

                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>

                </div>

            <?php endif; ?>

            <?php if(isset($_SESSION['mensaje_error'])): ?>

                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-lg" role="alert">

                    <i class="fas fa-exclamation-circle mr-2"></i>

                    <?php
                        echo $_SESSION['mensaje_error'];
                        unset($_SESSION['mensaje_error']);
                    ?>

                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>

                </div>

            <?php endif; ?>


            <?php if(!$turno_activo): ?>

                <!-- APERTURA DE CAJA -->
                <div class="row justify-content-center mt-5">

                    <div class="col-xl-5 col-lg-6 col-md-8">

                        <div class="card border-0 shadow-lg rounded-xl overflow-hidden">

                            <!-- HEADER -->
                            <div class="card-header bg-primary text-white text-center py-4 border-0">

                                <h4 class="font-weight-bold mb-1">
                                    <i class="fas fa-lock-open mr-2"></i>
                                    Aperturar Caja
                                </h4>

                                <small>
                                    Inicia un nuevo turno de trabajo
                                </small>

                            </div>

                            <!-- BODY -->
                            <div class="card-body p-4 bg-white">

                                <form action="index.php?c=turno&a=Abrir" method="POST">

                                    <!-- TURNO -->
                                    <div class="form-group mb-4">

                                        <label for="turno_nombre"
                                               class="font-weight-bold text-secondary mb-2">

                                            Seleccionar Turno
                                        </label>

                                        <select class="form-control form-control-lg shadow-sm"
                                                id="turno_nombre"
                                                name="turno_nombre"
                                                required
                                                style="height: 58px; border-radius: 12px;">

                                            <option value="Mañana"
                                                <?php echo ($turno_sugerido == 'Mañana') ? 'selected' : ''; ?>>
                                                🌅 Mañana (7:00 AM - 12:00 PM)
                                            </option>

                                            <option value="Tarde"
                                                <?php echo ($turno_sugerido == 'Tarde') ? 'selected' : ''; ?>>
                                                ☀️ Tarde (12:00 PM - 6:00 PM)
                                            </option>

                                            <option value="Noche"
                                                <?php echo ($turno_sugerido == 'Noche') ? 'selected' : ''; ?>>
                                                🌙 Noche (6:00 PM - 12:00 AM)
                                            </option>

                                        </select>

                                    </div>

                                    <!-- MONTO -->
                                    <div class="form-group">

                                        <label for="monto_inicial"
                                               class="font-weight-bold text-secondary mb-2">

                                            Monto Inicial (S/.)
                                        </label>

                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               class="form-control text-center font-weight-bold text-primary shadow-sm"
                                               id="monto_inicial"
                                               name="monto_inicial"
                                               value="50.00"
                                               required
                                               style="height: 75px; font-size: 2rem; border-radius: 14px;">

                                        <small class="form-text text-muted text-center mt-3">
                                            Verifica que el efectivo físico coincida con el monto registrado.
                                        </small>

                                    </div>

                                    <!-- BOTON -->
                                    <button type="submit"
                                            class="btn btn-primary btn-block shadow font-weight-bold mt-4"
                                            style="height: 60px; font-size: 1.1rem; border-radius: 14px;">

                                        <i class="fas fa-check-circle mr-2"></i>
                                        Confirmar y Abrir Turno

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php else: ?>

                <!-- CAJA ABIERTA -->
                <div class="card border-0 shadow-lg rounded-xl overflow-hidden mt-4">

                    <!-- HEADER -->
                    <div class="card-header bg-success text-white py-4 border-0">

                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center">

                            <div>

                                <h3 class="font-weight-bold mb-1">

                                    <i class="fas fa-check-circle mr-2"></i>
                                    Caja Activa

                                </h3>

                                <p class="mb-0">

                                    Tu caja está operativa en el turno
                                    <strong>
                                        <?php echo htmlspecialchars($turno_activo->turno_nombre); ?>
                                    </strong>

                                </p>

                            </div>

                            <div class="mt-3 mt-lg-0 text-lg-right">

                                <small class="text-white-50 d-block">
                                    Apertura
                                </small>

                                <h5 class="font-weight-bold mb-0">

                                    <?php echo date('h:i A', strtotime($turno_activo->hora_apertura)); ?>

                                </h5>

                            </div>

                        </div>

                    </div>

                    <!-- BODY -->
                    <div class="card-body p-4 p-lg-5 bg-white">

                        <div class="row align-items-center">

                            <!-- INFO -->
                            <div class="col-lg-5 mb-4 mb-lg-0">

                                <div class="bg-light rounded-lg p-4 border shadow-sm">

                                    <small class="text-uppercase text-muted font-weight-bold">
                                        Estado del Turno
                                    </small>

                                    <h4 class="font-weight-bold text-dark mt-2 mb-3">

                                        Caja abierta correctamente

                                    </h4>

                                    <div class="d-flex justify-content-between align-items-center mb-3">

                                        <span class="text-muted">
                                            Monto Inicial:
                                        </span>

                                        <span class="h4 font-weight-bold text-primary mb-0">
                                            S/. <?php echo number_format($turno_activo->monto_inicial, 2); ?>
                                        </span>

                                    </div>

                                    <div class="text-muted">

                                        <i class="far fa-clock mr-1"></i>

                                        Turno iniciado a las
                                        <strong>
                                            <?php echo date('h:i A', strtotime($turno_activo->hora_apertura)); ?>
                                        </strong>

                                    </div>

                                </div>

                            </div>

                            <!-- BOTONES -->
                            <div class="col-lg-7">

                                <div class="row">

                                    <!-- YAPE -->
                                    <div class="col-md-6 mb-3">

                                        <a href="index.php?c=yape"
                                           class="btn btn-success btn-block shadow-sm text-left p-4 h-100 rounded-lg">

                                            <div class="d-flex align-items-center">

                                                <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center mr-3"
                                                     style="width: 60px; height: 60px;">

                                                    <i class="fas fa-mobile-alt fa-2x"></i>

                                                </div>

                                                <div>

                                                    <div class="font-weight-bold h5 mb-1">
                                                        Yape / Plin
                                                    </div>

                                                    <small class="text-white">
                                                        Registrar pagos digitales
                                                    </small>

                                                </div>

                                            </div>

                                        </a>

                                    </div>

                                    <!-- MOVIMIENTOS -->
                                    <div class="col-md-6 mb-3">

                                        <a href="index.php?c=movimiento"
                                           class="btn btn-primary btn-block shadow-sm text-left p-4 h-100 rounded-lg">

                                            <div class="d-flex align-items-center">

                                                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mr-3"
                                                     style="width: 60px; height: 60px;">

                                                    <i class="fas fa-coins fa-2x"></i>

                                                </div>

                                                <div>

                                                    <div class="font-weight-bold h5 mb-1">
                                                        Movimientos
                                                    </div>

                                                    <small class="text-white">
                                                        Ingresos y retiros
                                                    </small>

                                                </div>

                                            </div>

                                        </a>

                                    </div>

                                    <!-- CIERRE -->
                                    <div class="col-12 mt-2">

                                        <a href="index.php?c=turno&a=Cierre"
                                           class="btn btn-outline-danger btn-block shadow-sm py-3 font-weight-bold rounded-lg"
                                           style="font-size: 1.1rem; border-width: 2px;">

                                            <i class="fas fa-lock mr-2"></i>
                                            Arqueo y Cierre de Caja

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </main>

</div>
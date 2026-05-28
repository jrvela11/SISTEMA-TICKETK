<?php
// Consultamos el turno globalmente para usarlo en el header y sidebar
require_once "modelos/turno.php";
$modeloTurnoHeader = new Turno();
$turno_activo_header = $modeloTurnoHeader->ObtenerActivo($_SESSION['id_usuario'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Sistema de Control de Caja para Botica" />
    <meta name="author" content="" />
    <title>Botica - Control de Caja</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.php">💊 Botica - Control de Caja</a>

        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <div class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <?php if($turno_activo_header): ?>
                <span class="badge bg-success text-white p-2" style="font-size: 1rem;">
                    <i class="fas fa-cash-register me-1"></i> Caja Abierta: <?php echo htmlspecialchars($turno_activo_header->turno_nombre); ?>
                </span>
            <?php else: ?>
                <span class="badge bg-danger text-white p-2" style="font-size: 1rem;">
                    <i class="fas fa-lock me-1"></i> Caja Cerrada
                </span>
            <?php endif; ?>
        </div>

        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i>
                    <span class="d-none d-md-inline ms-1">
                        <?= htmlspecialchars($_SESSION['nombre_usuario'] ?? 'Usuario') ?>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="index.php?c=login&a=Salir"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    
                    <?php if($turno_activo_header): ?>
                        <div class="nav">
                            <a class="nav-link mt-3" href="index.php?c=inicio">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <div class="sb-sidenav-menu-heading">Ventas Digitales</div>
                            <a class="nav-link" href="index.php?c=yape">
                                <div class="sb-nav-link-icon"><i class="fas fa-mobile-alt"></i></div>
                                Registrar Yape / Plin
                            </a>

                            <div class="sb-sidenav-menu-heading">Caja</div>
                            <a class="nav-link" href="index.php?c=turno">
                                <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                                Mi Turno / Caja
                            </a>
                            <a class="nav-link" href="index.php?c=turno&a=Historial">
                                <div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>
                                Historial de Turnos
                            </a>

                            <?php if (isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 1): ?>
                            <div class="sb-sidenav-menu-heading">Administración</div>
                            <a class="nav-link" href="index.php?c=usuario">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Usuarios
                            </a>
                            <a class="nav-link" href="index.php?c=reporte">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                                Reportes
                            </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="nav mt-4 px-3">
                            <div class="alert alert-warning text-center" role="alert">
                                <i class="fas fa-exclamation-triangle mb-2" style="font-size: 24px;"></i><br>
                                <small>Debes aperturar tu caja para habilitar el sistema.</small>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Conectado como:</div>
                    <?php 
                    if (isset($_SESSION['nombre_rol'])) {
                        echo htmlspecialchars($_SESSION['nombre_rol']);
                    } else {
                        echo 'Usuario';
                    }
                    ?>
                </div>
            </nav>
        </div>
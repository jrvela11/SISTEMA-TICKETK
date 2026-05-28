```php
<?php
// RED DE SEGURIDAD: Si el controlador no mandó el ID del turno, lo sacamos del header
if (!isset($turno_activo_id) && isset($turno_activo_header)) {
    $turno_activo_id = $turno_activo_header->id;
}
?>

<div id="layoutSidenav_content">
    <main class="bg-light py-4">
        <div class="container-fluid px-4">

            <!-- ENCABEZADO -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

                <div class="mb-3 mb-md-0">
                    <h2 class="text-primary font-weight-bold mb-1">
                        <i class="fas fa-cash-register mr-2"></i> Control de Caja
                    </h2>

                    <p class="text-muted mb-0">
                        Cajero:
                        <strong><?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></strong>

                        <span class="mx-2">|</span>

                        Turno:
                        <strong><?php echo htmlspecialchars($turno_activo_header->turno_nombre ?? 'Activo'); ?></strong>
                    </p>
                </div>

                <?php
                    $total_yape_vivo = 0;
                    if (!empty($yapes)) {
                        foreach ($yapes as $y) {
                            $total_yape_vivo += $y->monto;
                        }
                    }
                ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body py-3 px-4 text-center">
                        <small class="text-muted text-uppercase font-weight-bold d-block">
                            Total Yape / Plin Hoy
                        </small>

                        <h3 class="text-success font-weight-bold mb-0">
                            S/ <?php echo number_format($total_yape_vivo, 2); ?>
                        </h3>
                    </div>
                </div>
            </div>

            <!-- TOAST -->
            <?php if(isset($_SESSION['mensaje_exito'])): ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999; margin-top: 60px;">
                    <div id="liveToast"
                         class="toast show bg-success text-white border-0 shadow"
                         role="alert">

                        <div class="toast-body py-3 font-weight-bold">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?php
                                echo $_SESSION['mensaje_exito'];
                                unset($_SESSION['mensaje_exito']);
                            ?>
                        </div>
                    </div>
                </div>

                <script>
                    setTimeout(function () {
                        document.getElementById('liveToast').classList.remove('show');
                    }, 3000);
                </script>
            <?php endif; ?>

            <!-- FORMULARIO -->
            <div class="card border-0 shadow-sm rounded-lg mb-4">

                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="font-weight-bold text-dark mb-0">
                        <i class="fas fa-bolt text-primary mr-2"></i>
                        Nuevo Ingreso Yape / Plin
                    </h5>
                </div>

                <div class="card-body p-4">

                    <form action="index.php?c=yape&a=Guardar" method="POST" id="formYape">

                        <input type="hidden"
                               name="turno_id"
                               value="<?php echo $turno_activo_id; ?>">

                        <div class="row">

                            <!-- MONTO -->
                            <div class="col-lg-4 mb-3">
                                <label for="monto"
                                       class="font-weight-bold text-secondary mb-2">
                                    Monto (S/)
                                </label>

                                <input type="number"
                                       step="0.01"
                                       min="0.10"
                                       class="form-control text-center font-weight-bold text-primary shadow-sm"
                                       id="monto"
                                       name="monto"
                                       required
                                       placeholder="0.00"
                                       autofocus
                                       style="height: 75px; font-size: 2.2rem; border-radius: 12px; border: 2px solid #dfe6ee;">
                            </div>

                            <!-- CODIGO -->
                            <div class="col-lg-5 mb-3">
                                <label for="codigo_operacion"
                                       class="font-weight-bold text-secondary mb-2">
                                    Código de Operación
                                </label>

                                <input type="text"
                                       class="form-control text-center font-weight-bold text-dark shadow-sm"
                                       id="codigo_operacion"
                                       name="codigo_operacion"
                                       required
                                       placeholder="123"
                                       maxlength="3"
                                       minlength="3"
                                       pattern="\d{3}"
                                       title="Debe ingresar exactamente 3 números"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,3);"
                                       style="height: 75px; font-size: 2rem; border-radius: 12px; border: 2px solid #dfe6ee;">
                            </div>

                            <!-- BOTON -->
                            <div class="col-lg-3 mb-3 d-flex align-items-end">
                                <button type="submit"
                                        class="btn btn-primary btn-block shadow font-weight-bold"
                                        style="height: 75px; font-size: 1.3rem; border-radius: 12px;">

                                    <i class="fas fa-save mr-2"></i>
                                    Guardar
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- TABLA -->
            <div class="card border-0 shadow-sm rounded-lg">

                <div class="card-header bg-white border-0 py-4">
                    <h5 class="font-weight-bold text-dark mb-0">
                        <i class="fas fa-history text-primary mr-2"></i>
                        Historial del Turno
                    </h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="bg-light">
                                <tr class="text-secondary text-uppercase" style="font-size: 0.85rem;">
                                    <th class="border-0 pl-4">Monto</th>
                                    <th class="border-0">Cód. Operación</th>
                                    <th class="border-0 text-center">Hora</th>
                                    <th class="border-0 text-center">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if(empty($yapes)): ?>

                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-muted py-5">

                                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                            No hay ingresos registrados en este turno.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach($yapes as $y): ?>

                                        <tr>

                                            <td class="pl-4 font-weight-bold text-success">
                                                S/ <?php echo number_format($y->monto, 2); ?>
                                            </td>

                                            <td class="font-weight-bold text-dark">
                                                <?php echo htmlspecialchars($y->codigo_operacion); ?>
                                            </td>

                                            <td class="text-center text-muted">
                                                <?php echo date('h:i A', strtotime($y->hora_registro)); ?>
                                            </td>

                                            <td class="text-center">

                                                <a href="index.php?c=yape&a=Eliminar&id=<?php echo $y->id; ?>"
                                                   class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                                   onclick="return confirm('¿Seguro que deseas anular este registro?');">

                                                    <i class="fas fa-trash-alt"></i>
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    // Al presionar Enter en monto, salta al código
    document.getElementById('monto').addEventListener('keypress', function (e) {

        if (e.key === 'Enter') {

            e.preventDefault();
            document.getElementById('codigo_operacion').focus();

        }
    });
</script>
```

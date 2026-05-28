<div id="layoutSidenav_content">
    <main class="bg-light pb-5">
        <div class="container-fluid px-4">
            <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                <div>
                    <h2 class="text-primary font-weight-bold mb-0"><i class="fas fa-coins mr-2"></i> Efectivo en Caja</h2>
                    <p class="text-muted mb-0">Turno: <strong><?php echo htmlspecialchars($turno_activo_header->turno_nombre); ?></strong></p>
                </div>
            </div>

            <!-- Toast Flotante -->
            <?php if(isset($_SESSION['mensaje_exito'])): ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 11; margin-top: 60px;">
                    <div id="liveToast" class="toast show bg-success text-white border-0 shadow" role="alert">
                        <div class="toast-body h6 mb-0 py-3"><i class="fas fa-check-circle mr-2"></i> <?php echo $_SESSION['mensaje_exito']; unset($_SESSION['mensaje_exito']); ?></div>
                    </div>
                </div>
                <script>setTimeout(() => document.getElementById('liveToast').classList.remove('show'), 3000);</script>
            <?php endif; ?>

            <div class="row">
                <!-- FORMULARIO RÁPIDO -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 rounded-lg h-100">
                        <div class="card-body p-4">
                            <h5 class="font-weight-bold text-dark mb-4 border-bottom pb-2">Registrar Movimiento</h5>
                            <form action="index.php?c=movimiento&a=Guardar" method="POST">
                                <input type="hidden" name="turno_id" value="<?php echo $turno_activo_id; ?>">
                                
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-secondary">Tipo de Movimiento</label>
                                    <select class="form-control form-control-lg font-weight-bold" name="tipo" required style="height: 60px;">
                                        <option value="ingreso" class="text-success">ENTRADA (+ Venta / Ingreso)</option>
                                        <option value="retiro" class="text-danger">SALIDA (- Retiro / Gasto)</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-secondary">Monto (S/)</label>
                                    <input type="number" step="0.01" min="0.10" class="form-control text-center font-weight-bold text-primary" 
                                           name="monto" required placeholder="0.00" autofocus style="font-size: 2.5rem; height: 70px;">
                                </div>

                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-secondary">Concepto (Motivo)</label>
                                    <input type="text" class="form-control form-control-lg" name="concepto" required placeholder="Ej. Venta Panadol, Pago de Agua...">
                                </div>

                                <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm font-weight-bold" style="height: 60px;">
                                    Guardar Registro
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- TABLA HISTORIAL -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm border-0 rounded-lg h-100">
                        <div class="card-body p-4">
                            <h5 class="font-weight-bold text-dark mb-4 border-bottom pb-2">Historial de Efectivo</h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="bg-light text-secondary font-weight-bold text-uppercase" style="font-size: 0.85rem;">
                                        <tr>
                                            <th>Hora</th>
                                            <th>Tipo</th>
                                            <th>Concepto</th>
                                            <th>Monto</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($movimientos)): ?>
                                            <tr><td colspan="5" class="text-center text-muted py-4">No hay movimientos físicos.</td></tr>
                                        <?php else: ?>
                                            <?php foreach($movimientos as $m): ?>
                                            <tr>
                                                <td class="align-middle text-muted"><?php echo date('h:i A', strtotime($m->hora_movimiento)); ?></td>
                                                <td class="align-middle">
                                                    <?php if($m->tipo == 'ingreso'): ?>
                                                        <span class="badge bg-success">INGRESO</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">RETIRO</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle font-weight-bold"><?php echo htmlspecialchars($m->concepto); ?></td>
                                                <td class="align-middle font-weight-bold <?php echo $m->tipo == 'ingreso' ? 'text-success' : 'text-danger'; ?>">
                                                    <?php echo $m->tipo == 'ingreso' ? '+' : '-'; ?> S/ <?php echo number_format($m->monto, 2); ?>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <a href="index.php?c=movimiento&a=Eliminar&id=<?php echo $m->id; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Seguro de anular?');"><i class="fas fa-times"></i></a>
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
            </div>
        </div>
    </main>
</div>
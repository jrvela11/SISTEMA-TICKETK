<div id="layoutSidenav_content">
    <main class="bg-light pb-5">
        <div class="container-fluid px-4">
            
            <h2 class="text-danger font-weight-bold mt-4 mb-4 text-center">
                <i class="fas fa-cash-register mr-2"></i> Arqueo y Cierre de Caja
            </h2>

            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card shadow border-0 rounded-lg">
                        <div class="card-body p-5">
                            <h4 class="font-weight-bold text-center border-bottom pb-3 mb-4">Resumen del Turno</h4>
                            
                            <!-- DESGLOSE ESTADÍSTICO -->
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Sencillo Inicial:</span>
                                <span class="font-weight-bold">S/ <?php echo number_format($monto_inicial, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>(+) Ingresos Efectivo:</span>
                                <span>S/ <?php echo number_format($total_ingresos, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-danger border-bottom pb-2">
                                <span>(-) Retiros Efectivo:</span>
                                <span>S/ <?php echo number_format($total_retiros, 2); ?></span>
                            </div>
                            
                            <!-- TOTAL ESPERADO -->
                            <div class="d-flex justify-content-between mb-4 bg-light p-3 rounded border">
                                <span class="font-weight-bold h5 mb-0">EFECTIVO EN CAJÓN:</span>
                                <span class="font-weight-bold h4 mb-0 text-primary">S/ <?php echo number_format($esperado_caja, 2); ?></span>
                            </div>

                            <!-- INFORMATIVO YAPE -->
                            <div class="text-center mb-4">
                                <span class="badge bg-secondary p-2"><i class="fas fa-mobile-alt"></i> Total Yape/Plin (Banco): S/ <?php echo number_format($total_yape, 2); ?></span>
                            </div>

                            <!-- FORMULARIO DE CIERRE -->
                            <form action="index.php?c=turno&a=ProcesarCierre" method="POST" id="formCierre">
                                <input type="hidden" id="monto_esperado" name="monto_final_esperado" value="<?php echo $esperado_caja; ?>">
                                
                                <div class="form-group text-center">
                                    <label class="font-weight-bold h5 text-dark">Efectivo Real Contado</label>
                                    <input type="number" step="0.01" class="form-control font-weight-bold text-center mx-auto" 
                                           id="monto_real" name="monto_final_real" required placeholder="Ingresa lo que tienes en físico" 
                                           style="max-width: 300px; font-size: 2.5rem; height: 70px;" autofocus>
                                </div>

                                <!-- Cuadro dinámico de Diferencia -->
                                <div id="alertaDiferencia" class="alert text-center font-weight-bold mt-3 d-none"></div>

                                <button type="submit" class="btn btn-danger btn-block btn-lg mt-4 shadow-sm" onclick="return confirm('¿Estás 100% seguro de cerrar el turno con estos datos?');">
                                    <i class="fas fa-lock"></i> CERRAR CAJA
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>
</div>

<script>
    // Script visual para que el cajero sepa al instante si le falta o le sobra plata antes de enviar.
    const inputReal = document.getElementById('monto_real');
    const esperado = parseFloat(document.getElementById('monto_esperado').value);
    const alerta = document.getElementById('alertaDiferencia');

    inputReal.addEventListener('input', function() {
        let real = parseFloat(this.value);
        if(isNaN(real)) {
            alerta.classList.add('d-none');
            return;
        }

        let diferencia = real - esperado;
        alerta.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');

        if(diferencia === 0) {
            alerta.innerHTML = "¡CUADRE PERFECTO! S/ 0.00";
            alerta.classList.add('alert-success');
        } else if (diferencia > 0) {
            alerta.innerHTML = "Sobra en caja: S/ " + diferencia.toFixed(2);
            alerta.classList.add('alert-warning');
        } else {
            alerta.innerHTML = "FALTA en caja: S/ " + diferencia.toFixed(2);
            alerta.classList.add('alert-danger');
        }
    });
</script>
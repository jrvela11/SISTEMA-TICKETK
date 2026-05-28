<?php
require_once "modelos/turno.php";

class TurnoControlador {

    private $modelo;

    public function __CONSTRUCT() {
        $this->modelo = new Turno();
    }

    public function Inicio() {
        $usuario_id = $_SESSION['id_usuario'];
        
        // Consultamos si ya hay un turno abierto
        $turno_activo = $this->modelo->ObtenerActivo($usuario_id);

        // Llamado a las vistas
        require_once "vistas/header.php";
        require_once "vistas/turnos/index.php";
        require_once "vistas/footer.php";
    }

    public function Abrir() {
        $t = new Turno();
        
        date_default_timezone_set('America/Lima');
        
        $t->setUsuario_id($_SESSION['id_usuario']);
        $t->setFecha(date('Y-m-d'));
        $t->setHora_apertura(date('H:i:s'));
        $t->setTurno_nombre($_POST['turno_nombre']);
        $t->setMonto_inicial($_POST['monto_inicial']);

        try {
            $this->modelo->Abrir($t);
            $_SESSION['mensaje_exito'] = "Turno abierto correctamente. ¡Buen turno!";
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = "Error al abrir la caja: " . $e->getMessage();
        }

        header('Location: index.php?c=turno');
        exit();
    }

    // ==========================================
    // MÉTODOS PARA EL ARQUEO Y CIERRE DE CAJA
    // ==========================================

    public function Cierre() {
        $usuario_id = $_SESSION['id_usuario'];
        $turno_activo = $this->modelo->ObtenerActivo($usuario_id);
        
        if (!$turno_activo) {
            header('Location: index.php?c=inicio');
            exit();
        }

        // AQUÍ ES DONDE SE CREAN LAS VARIABLES QUE TE DABAN ERROR
        $totales = $this->modelo->CalcularTotales($turno_activo->id);
        
        // Usamos ?? 0 por si no hay ventas, que no salga error y marque Cero.
        $monto_inicial = $turno_activo->monto_inicial ?? 0;
        $total_yape = $totales->total_yape ?? 0;
        $total_ingresos = $totales->total_ingresos_efectivo ?? 0;
        $total_retiros = $totales->total_retiros_efectivo ?? 0;
        
        // FÓRMULA DEL EFECTIVO
        $esperado_caja = $monto_inicial + $total_ingresos - $total_retiros;

        require_once "vistas/header.php";
        require_once "vistas/turnos/cierre.php";
        require_once "vistas/footer.php";
    }

    public function ProcesarCierre() {
        $turno_activo = $this->modelo->ObtenerActivo($_SESSION['id_usuario']);
        $totales = $this->modelo->CalcularTotales($turno_activo->id);
        
        $esperado = floatval($_POST['monto_final_esperado']);
        $real = floatval($_POST['monto_final_real']);
        
        date_default_timezone_set('America/Lima');
        
        // Preparamos los datos masivos para el UPDATE
        $datos = [
            'id' => $turno_activo->id,
            'total_yape' => $totales->total_yape ?? 0,
            'total_efectivo_ventas' => $totales->total_ingresos_efectivo ?? 0,
            'total_retiros' => $totales->total_retiros_efectivo ?? 0,
            'total_ventas' => (($totales->total_yape ?? 0) + ($totales->total_ingresos_efectivo ?? 0)),
            'monto_final_esperado' => $esperado,
            'monto_final_real' => $real,
            'diferencia' => ($real - $esperado),
            'hora_cierre' => date('H:i:s')
        ];

        $this->modelo->CerrarTurno($datos);
        
        $_SESSION['mensaje_exito'] = "¡Turno cerrado correctamente! Arqueo finalizado con éxito.";
        header('Location: index.php?c=inicio');
        exit();
    }
}
?>
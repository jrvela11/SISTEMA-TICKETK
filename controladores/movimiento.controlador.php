<?php
require_once "modelos/movimiento.php";
require_once "modelos/turno.php";

class MovimientoControlador {
    private $modelo;
    private $modeloTurno;

    public function __CONSTRUCT() {
        $this->modelo = new Movimiento();
        $this->modeloTurno = new Turno();
    }

    public function Inicio() {
        $turno_activo_header = $this->modeloTurno->ObtenerActivo($_SESSION['id_usuario']);
        
        if (!$turno_activo_header) {
            header('Location: index.php?c=turno');
            exit();
        }

        $turno_activo_id = $turno_activo_header->id;
        $movimientos = $this->modelo->ListarPorTurno($turno_activo_id);

        require_once "vistas/header.php";
        // Crea la carpeta 'movimientos' dentro de 'vistas'
        require_once "vistas/movimientos/index.php"; 
        require_once "vistas/footer.php";
    }

    public function Guardar() {
        $m = new Movimiento();
        $m->setTurno_id(intval($_POST['turno_id']));
        $m->setTipo($_POST['tipo']);
        $m->setConcepto($_POST['concepto']);
        $m->setMonto($_POST['monto']);
        
        date_default_timezone_set('America/Lima');
        $m->setFecha_movimiento(date('Y-m-d'));
        $m->setHora_movimiento(date('H:i:s'));

        try {
            $this->modelo->Insertar($m);
            $_SESSION['mensaje_exito'] = "Movimiento de caja registrado exitosamente.";
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = "Error: " . $e->getMessage();
        }

        header('Location: index.php?c=movimiento');
        exit();
    }

    public function Eliminar() {
        if (isset($_GET['id'])) {
            $this->modelo->Eliminar($_GET['id']);
            $_SESSION['mensaje_exito'] = "Movimiento anulado.";
        }
        header('Location: index.php?c=movimiento');
        exit();
    }
}
?>
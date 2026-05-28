<?php
require_once "modelos/yape.php";

class YapeControlador {

    private $modelo;

    public function __CONSTRUCT() {
        $this->modelo = new Yape();
    }

    public function Inicio() {
        // Necesitamos saber qué usuario está logueado
        $usuario_id = $_SESSION['id_usuario'];
        
        // Verificamos si tiene un turno abierto
        $turno_activo_id = $this->modelo->ObtenerTurnoActivo($usuario_id);
        
        // Si hay turno activo, cargamos los yapes de ese turno
        $yapes = [];
        if ($turno_activo_id) {
            $yapes = $this->modelo->ListarPorTurno($turno_activo_id);
        }

        require_once "vistas/header.php";
        require_once "vistas/yape/registro.php";
        require_once "vistas/footer.php";
    }

    public function Guardar() {
        $y = new Yape();

        $y->setTurno_id(intval($_POST['turno_id']));
        $y->setMonto($_POST['monto']);
        $y->setCodigo_operacion($_POST['codigo_operacion']);
        
        // Asignamos la fecha y hora actual del servidor
        date_default_timezone_set('America/Lima'); // Asegura la zona horaria correcta
        $y->setFecha_registro(date('Y-m-d'));
        $y->setHora_registro(date('H:i:s'));

        try {
            $this->modelo->Insertar($y);
            $_SESSION['mensaje_exito'] = "Yape registrado correctamente.";
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = "Error al registrar: " . $e->getMessage();
        }

        header('Location: index.php?c=yape');
        exit();
    }

    public function Eliminar() {
        if (isset($_GET['id'])) {
            $this->modelo->Eliminar($_GET['id']);
            $_SESSION['mensaje_exito'] = "Registro de Yape eliminado.";
        }
        header('Location: index.php?c=yape');
        exit();
    }
}
?>
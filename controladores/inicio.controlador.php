<?php
require_once "modelos/turno.php";

class InicioControlador {

    public function Inicio() {
        // Instanciamos el modelo turno
        $modeloTurno = new Turno();
        $turno_activo = $modeloTurno->ObtenerActivo($_SESSION['id_usuario']);

        // ¡EL SECUESTRO! Si no hay turno abierto, lo mandamos obligatoriamente a abrir caja.
        if (!$turno_activo) {
            header('Location: index.php?c=turno');
            exit();
        }

        // Datos básicos para la vista
        $nombre_usuario = $_SESSION['nombre_usuario'] ?? 'Usuario';
        $nombre_rol = $_SESSION['nombre_rol'] ?? 'Usuario';
        
        // Cargar las vistas
        require_once "vistas/header.php";
        require_once "vistas/inicio/principal.php";
        require_once "vistas/footer.php";
    }
}
?>
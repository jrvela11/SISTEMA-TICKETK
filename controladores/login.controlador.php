<?php
// controladores/login.controlador.php

require_once "modelos/usuario.php";
require_once "modelos/rol.php";

class LoginControlador {

    private $modeloUsuario;

    public function __CONSTRUCT() {
        $this->modeloUsuario = new Usuario();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Muestra la vista de login.
     */
    public function Inicio() {
        require_once "vistas/login.php";
    }

    /**
     * Procesa el formulario de login.
     */
    public function Autenticar() {
        // Verificar que vengan los campos
        if (!isset($_POST['usuario']) || !isset($_POST['password'])) {
            $error = "Ingrese usuario y contraseña";
            require_once "vistas/login.php";
            return;
        }

        $usuario = trim($_POST['usuario']);
        $password = $_POST['password'];

        // Validaciones básicas
        if (empty($usuario) || empty($password)) {
            $error = "Usuario y contraseña son obligatorios";
            require_once "vistas/login.php";
            return;
        }

        // Verificar credenciales
        $usuarioData = $this->modeloUsuario->VerificarCredenciales($usuario, $password);

        if ($usuarioData) {
            // Obtener nombre del rol
            $modeloRol = new Rol();
            $nombre_rol = $modeloRol->ObtenerNombreRol($usuarioData->getRol_id());
            
            // Crear sesión
            $_SESSION['id_usuario'] = $usuarioData->getId();
            $_SESSION['nombre_usuario'] = $usuarioData->getNombre_completo();
            $_SESSION['id_rol'] = $usuarioData->getRol_id();
            $_SESSION['nombre_rol'] = $nombre_rol;

            // Redirigir al panel principal
            header('Location: index.php');
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos, o el usuario está inactivo.";
            require_once "vistas/login.php";
        }
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function Salir() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header('Location: index.php');
        exit();
    }
}
?>
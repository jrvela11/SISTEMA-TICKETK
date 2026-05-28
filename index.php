<?php
// Asegura que la sesión se inicie solo una vez
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "modelos/basededatos.php";

// Bloque de código para el usuario NO logueado (Login)
if (!isset($_SESSION['id_usuario'])) {

    $controlador = 'login';
    $accion = $_GET['a'] ?? 'Inicio';

    // Incluir el controlador de login
    $rutaControlador = "controladores/{$controlador}.controlador.php";

    if (file_exists($rutaControlador)) {
        require_once $rutaControlador;

        // Instanciar el controlador (LoginControlador)
        $controladorClase = ucwords($controlador) . 'Controlador';
        $controladorInstancia = new $controladorClase();

        // Llamar a la función
        if (method_exists($controladorInstancia, $accion)) {
            call_user_func(array($controladorInstancia, $accion));
        } else {
            // Acción no encontrada en el controlador de login
            header('Location: index.php');
            exit();
        }
    } else {
        // Fallback si el controlador de login no existe
        die("Error fatal: Controlador de Login no encontrado.");
    }

} else {
    // Bloque de código para el usuario SÍ logueado

    // Obtener el controlador solicitado (por defecto: 'inicio')
    $controlador = $_GET['c'] ?? 'inicio';

    // Obtener la acción solicitada (por defecto: 'Inicio')
    $accion = $_GET['a'] ?? "Inicio";

    // BLOQUEAR ACCESO PARA VENDEDOR (id_rol = 2)
    // Vendedor NO puede acceder a: usuario, reporte, configuracion
    if (isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 2) {
        $controladoresRestringidos = ['usuario', 'reporte', 'configuracion'];
        if (in_array($controlador, $controladoresRestringidos)) {
            header('Location: index.php?c=inicio');
            exit();
        }
    }

    // Incluir el archivo del controlador
    $rutaControlador = "controladores/$controlador.controlador.php";

    if (file_exists($rutaControlador)) {
        require_once $rutaControlador;

        // Formar el nombre de la clase
        $controladorClase = ucwords($controlador) . "Controlador";

        // Instanciar el controlador
        $controladorInstancia = new $controladorClase();

        // Verificar si la acción existe en la clase
        if (method_exists($controladorInstancia, $accion)) {

            // Ejecutar la acción
            call_user_func(array($controladorInstancia, $accion));

        } else {
            // Acción no encontrada, redirigir al inicio del controlador
            header("Location: index.php?c=$controlador");
            exit();
        }
    } else {
        // Controlador no encontrado, redirigir al inicio principal
        header("Location: index.php");
        exit();
    }
}
?>
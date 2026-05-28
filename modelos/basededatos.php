<?php

class BasedeDatos {

    // Constantes de conexión para la botica
    const servidor = "localhost";
    const usuariobd = "root";
    const clave = "";
    const nombrebd = "botica_caja";  

    // Función estática para la conexión
    public static function Conectar() {
        try {
            $conexion = new PDO(
                "mysql:host=".self::servidor.";dbname=".self::nombrebd.";charset=utf8",
                self::usuariobd,
                self::clave
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;

        } catch (PDOException $e) {
            return "Falló. ".$e->getMessage();
        }
    }
}
?>
<?php

require_once "modelos/basededatos.php";

class Rol {

    private $pdo;

    public function __CONSTRUCT() {
        $this->pdo = BasedeDatos::Conectar();
    }

    /**
     * Listar todos los roles activos
     */
    public function ListarActivos() {
        try {
            $consulta = $this->pdo->prepare("SELECT id, nombre FROM roles ORDER BY id ASC");
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al listar roles: " . $e->getMessage());
        }
    }

    /**
     * Obtener nombre del rol por ID
     */
    public function ObtenerNombreRol(int $id_rol): ?string {
        try {
            $consulta = $this->pdo->prepare("SELECT nombre FROM roles WHERE id = ?");
            $consulta->execute([$id_rol]);
            $resultado = $consulta->fetch(PDO::FETCH_OBJ);
            return $resultado ? $resultado->nombre : null;
        } catch (Exception $e) {
            die("Error al obtener nombre del rol: " . $e->getMessage());
        }
    }
}
?>
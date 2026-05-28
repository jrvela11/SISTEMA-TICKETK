<?php
require_once "modelos/basededatos.php";

class Yape {
    private $pdo;
    
    private $id;
    private $turno_id;
    private $monto;
    private $codigo_operacion;
    private $hora_registro;
    private $fecha_registro;

    public function __CONSTRUCT() {
        $this->pdo = BasedeDatos::Conectar();
    }

    // Getters y Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getTurno_id() { return $this->turno_id; }
    public function setTurno_id($turno_id) { $this->turno_id = $turno_id; }

    public function getMonto() { return $this->monto; }
    public function setMonto($monto) { $this->monto = $monto; }

    public function getCodigo_operacion() { return $this->codigo_operacion; }
    public function setCodigo_operacion($codigo_operacion) { $this->codigo_operacion = $codigo_operacion; }

    public function getHora_registro() { return $this->hora_registro; }
    public function setHora_registro($hora_registro) { $this->hora_registro = $hora_registro; }

    public function getFecha_registro() { return $this->fecha_registro; }
    public function setFecha_registro($fecha_registro) { $this->fecha_registro = $fecha_registro; }

    // --- Métodos ---

    // Obtiene el ID del turno abierto del usuario actual
    public function ObtenerTurnoActivo($usuario_id) {
        try {
            $consulta = $this->pdo->prepare("SELECT id FROM turnos WHERE usuario_id = ? AND estado = 'abierto' LIMIT 1");
            $consulta->execute([$usuario_id]);
            $resultado = $consulta->fetch(PDO::FETCH_OBJ);
            return $resultado ? $resultado->id : null;
        } catch (Exception $e) {
            die("Error al obtener turno activo: " . $e->getMessage());
        }
    }

    // Insertar nuevo registro de Yape
    public function Insertar(Yape $data) {
        try {
            $consulta = $this->pdo->prepare("
                INSERT INTO registros_yape (turno_id, monto, codigo_operacion, hora_registro, fecha_registro)
                VALUES (?, ?, ?, ?, ?)
            ");
            $consulta->execute([
                $data->getTurno_id(),
                $data->getMonto(),
                $data->getCodigo_operacion(),
                $data->getHora_registro(),
                $data->getFecha_registro()
            ]);
        } catch (Exception $e) {
            die("Error al insertar Yape: " . $e->getMessage());
        }
    }

    // Listar Yapes de un turno específico (para mostrar en la tabla)
    public function ListarPorTurno($turno_id) {
        try {
            $consulta = $this->pdo->prepare("
                SELECT * FROM registros_yape 
                WHERE turno_id = ? 
                ORDER BY id DESC
            ");
            $consulta->execute([$turno_id]);
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al listar Yapes: " . $e->getMessage());
        }
    }
    
    // Eliminar un registro de Yape en caso de error de tipeo
    public function Eliminar($id) {
        try {
            $consulta = $this->pdo->prepare("DELETE FROM registros_yape WHERE id = ?");
            $consulta->execute([$id]);
        } catch (Exception $e) {
            die("Error al eliminar Yape: " . $e->getMessage());
        }
    }
}
?>
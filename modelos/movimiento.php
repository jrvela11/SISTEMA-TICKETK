<?php
require_once "modelos/basededatos.php";

class Movimiento {
    private $pdo;
    
    private $id;
    private $turno_id;
    private $tipo; // 'ingreso' o 'retiro'
    private $concepto;
    private $monto;
    private $hora_movimiento;
    private $fecha_movimiento;

    public function __CONSTRUCT() {
        $this->pdo = BasedeDatos::Conectar();
    }

    // Getters y Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    public function getTurno_id() { return $this->turno_id; }
    public function setTurno_id($turno_id) { $this->turno_id = $turno_id; }
    public function getTipo() { return $this->tipo; }
    public function setTipo($tipo) { $this->tipo = $tipo; }
    public function getConcepto() { return $this->concepto; }
    public function setConcepto($concepto) { $this->concepto = $concepto; }
    public function getMonto() { return $this->monto; }
    public function setMonto($monto) { $this->monto = $monto; }
    public function getHora_movimiento() { return $this->hora_movimiento; }
    public function setHora_movimiento($hora_movimiento) { $this->hora_movimiento = $hora_movimiento; }
    public function getFecha_movimiento() { return $this->fecha_movimiento; }
    public function setFecha_movimiento($fecha_movimiento) { $this->fecha_movimiento = $fecha_movimiento; }

    public function Insertar(Movimiento $data) {
        try {
            $consulta = $this->pdo->prepare("
                INSERT INTO movimientos_caja (turno_id, tipo, concepto, monto, hora_movimiento, fecha_movimiento) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $consulta->execute([
                $data->getTurno_id(), $data->getTipo(), $data->getConcepto(), 
                $data->getMonto(), $data->getHora_movimiento(), $data->getFecha_movimiento()
            ]);
        } catch (Exception $e) {
            die("Error al insertar movimiento: " . $e->getMessage());
        }
    }

    public function ListarPorTurno($turno_id) {
        try {
            $consulta = $this->pdo->prepare("SELECT * FROM movimientos_caja WHERE turno_id = ? ORDER BY id DESC");
            $consulta->execute([$turno_id]);
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al listar movimientos: " . $e->getMessage());
        }
    }

    public function Eliminar($id) {
        try {
            $consulta = $this->pdo->prepare("DELETE FROM movimientos_caja WHERE id = ?");
            $consulta->execute([$id]);
        } catch (Exception $e) {
            die("Error al eliminar movimiento: " . $e->getMessage());
        }
    }
}
?>
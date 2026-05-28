<?php
require_once "modelos/basededatos.php";

class Turno {
    private $pdo;
    
    private $id;
    private $usuario_id;
    private $fecha;
    private $turno_nombre;
    private $monto_inicial;
    private $estado;
    private $hora_apertura;

    public function __CONSTRUCT() {
        $this->pdo = BasedeDatos::Conectar();
    }

    // Getters y Setters básicos para aperturar
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    
    public function getUsuario_id() { return $this->usuario_id; }
    public function setUsuario_id($usuario_id) { $this->usuario_id = $usuario_id; }
    
    public function getFecha() { return $this->fecha; }
    public function setFecha($fecha) { $this->fecha = $fecha; }
    
    public function getTurno_nombre() { return $this->turno_nombre; }
    public function setTurno_nombre($turno_nombre) { $this->turno_nombre = $turno_nombre; }
    
    public function getMonto_inicial() { return $this->monto_inicial; }
    public function setMonto_inicial($monto_inicial) { $this->monto_inicial = $monto_inicial; }
    
    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }
    
    public function getHora_apertura() { return $this->hora_apertura; }
    public function setHora_apertura($hora_apertura) { $this->hora_apertura = $hora_apertura; }

    // --- MÉTODOS ---

    // Verifica si el usuario ya tiene un turno abierto y devuelve los datos
    public function ObtenerActivo($usuario_id) {
        try {
            $consulta = $this->pdo->prepare("SELECT * FROM turnos WHERE usuario_id = ? AND estado = 'abierto' LIMIT 1");
            $consulta->execute([$usuario_id]);
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al obtener turno activo: " . $e->getMessage());
        }
    }

    // Registra la apertura de la caja
    public function Abrir(Turno $data) {
        try {
            $consulta = $this->pdo->prepare("
                INSERT INTO turnos (usuario_id, fecha, turno_nombre, monto_inicial, estado, hora_apertura) 
                VALUES (?, ?, ?, ?, 'abierto', ?)
            ");
            $consulta->execute([
                $data->getUsuario_id(),
                $data->getFecha(),
                $data->getTurno_nombre(),
                $data->getMonto_inicial(),
                $data->getHora_apertura()
            ]);
        } catch (Exception $e) {
            die("Error al abrir turno: " . $e->getMessage());
        }
    }

    // Obtiene las sumas totales en vivo desde la Base de Datos
    public function CalcularTotales($turno_id) {
        try {
            $sql = "SELECT 
                (SELECT COALESCE(SUM(monto), 0) FROM registros_yape WHERE turno_id = ?) as total_yape,
                (SELECT COALESCE(SUM(monto), 0) FROM movimientos_caja WHERE turno_id = ? AND tipo = 'ingreso') as total_ingresos_efectivo,
                (SELECT COALESCE(SUM(monto), 0) FROM movimientos_caja WHERE turno_id = ? AND tipo = 'retiro') as total_retiros_efectivo";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$turno_id, $turno_id, $turno_id]);
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error calculando totales: " . $e->getMessage());
        }
    }

    // Ejecuta el UPDATE final
    public function CerrarTurno($datos) {
        try {
            $sql = "UPDATE turnos SET 
                    total_yape = ?, total_efectivo_ventas = ?, total_retiros = ?, 
                    total_ventas = ?, monto_final_esperado = ?, monto_final_real = ?, 
                    diferencia = ?, estado = 'cerrado', hora_cierre = ? 
                    WHERE id = ?";
            $this->pdo->prepare($sql)->execute([
                $datos['total_yape'], $datos['total_efectivo_ventas'], $datos['total_retiros'],
                $datos['total_ventas'], $datos['monto_final_esperado'], $datos['monto_final_real'],
                $datos['diferencia'], $datos['hora_cierre'], $datos['id']
            ]);
        } catch (Exception $e) {
            die("Error al cerrar turno: " . $e->getMessage());
        }
    }
}
?>
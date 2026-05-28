<?php

require_once "modelos/basededatos.php";

class Usuario {

    private $pdo;
    
    // Propiedades que coinciden con la tabla 'usuarios' de la botica
    private $id;
    private $nombre_completo;
    private $usuario;
    private $password;
    private $rol_id;
    private $activo;
    private $fecha_registro;

    // Propiedad extra para el nombre del rol
    private $nombre_rol;

    public function __CONSTRUCT() {
        $this->pdo = BasedeDatos::Conectar();
    }

    // ----------------------------------------------------------------------
    // --- Getters y Setters ---
    // ----------------------------------------------------------------------

    public function getId(): ?int { return $this->id; }
    public function setId(int $id) { $this->id = $id; }

    public function getNombre_completo(): ?string { return $this->nombre_completo; }
    public function setNombre_completo(string $nombre) { $this->nombre_completo = $nombre; }

    public function getUsuario(): ?string { return $this->usuario; }
    public function setUsuario(string $usuario) { $this->usuario = $usuario; }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $password) { $this->password = $password; }

    public function getRol_id(): ?int { return $this->rol_id; }
    public function setRol_id(int $rol_id) { $this->rol_id = $rol_id; }

    public function getActivo(): ?int { return $this->activo; }
    public function setActivo(int $activo) { $this->activo = $activo; }

    public function getFecha_registro(): ?string { return $this->fecha_registro; }
    public function setFecha_registro(string $fecha) { $this->fecha_registro = $fecha; }

    public function getNombre_rol(): ?string { return $this->nombre_rol; }
    public function setNombre_rol(string $nombre_rol) { $this->nombre_rol = $nombre_rol; }

    // ----------------------------------------------------------------------
    // --- Métodos CRUD ---
    // ----------------------------------------------------------------------

    /**
     * Verifica si un nombre de usuario ya existe
     */
    public function usuarioExiste(string $usuario, int $idExcluir = 0): bool {
        try {
            if ($idExcluir > 0) {
                $consulta = $this->pdo->prepare("SELECT id FROM usuarios WHERE usuario = ? AND id != ?");
                $consulta->execute([$usuario, $idExcluir]);
            } else {
                $consulta = $this->pdo->prepare("SELECT id FROM usuarios WHERE usuario = ?");
                $consulta->execute([$usuario]);
            }
            return $consulta->rowCount() > 0;
        } catch (Exception $e) {
            die("Error al verificar usuario: " . $e->getMessage());
        }
    }

    /**
     * Listar usuarios activos
     */
    public function Listar() {
        try {
            $consulta = $this->pdo->prepare("
                SELECT u.id, u.nombre_completo, u.usuario, u.activo, r.nombre as nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.rol_id = r.id
                WHERE u.activo = 1
                ORDER BY u.id DESC
            ");
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al listar usuarios: " . $e->getMessage());
        }
    }

    /**
     * Listar usuarios inactivos
     */
    public function ListarInactivos() {
        try {
            $consulta = $this->pdo->prepare("
                SELECT u.id, u.nombre_completo, u.usuario, u.activo, r.nombre as nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.rol_id = r.id
                WHERE u.activo = 0
                ORDER BY u.id DESC
            ");
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al listar usuarios inactivos: " . $e->getMessage());
        }
    }

    /**
     * Obtener un usuario por ID
     */
    public function Obtener(int $id): ?Usuario {
        try {
            $consulta = $this->pdo->prepare("
                SELECT u.*, r.nombre as nombre_rol 
                FROM usuarios u 
                INNER JOIN roles r ON u.rol_id = r.id 
                WHERE u.id = ?
            ");
            $consulta->execute([$id]);
            $r = $consulta->fetch(PDO::FETCH_OBJ);

            if ($r) {
                $usuario = new Usuario();
                $usuario->setId($r->id);
                $usuario->setNombre_completo($r->nombre_completo);
                $usuario->setUsuario($r->usuario);
                $usuario->setRol_id($r->rol_id);
                $usuario->setActivo($r->activo);
                $usuario->setFecha_registro($r->fecha_registro);
                $usuario->setNombre_rol($r->nombre_rol);
                return $usuario;
            }
            return null;
        } catch (Exception $e) {
            die("Error al obtener usuario: " . $e->getMessage());
        }
    }

    /**
     * Insertar nuevo usuario
     */
    public function Insertar(Usuario $data) {
        try {
            if ($this->usuarioExiste($data->getUsuario())) {
                throw new Exception("El usuario {$data->getUsuario()} ya está registrado");
            }

            $password_hash = password_hash($data->getPassword(), PASSWORD_DEFAULT);

            $consulta = $this->pdo->prepare("
                INSERT INTO usuarios (nombre_completo, usuario, password, rol_id, activo)
                VALUES (?, ?, ?, ?, 1)
            ");
            $consulta->execute([
                $data->getNombre_completo(),
                $data->getUsuario(),
                $password_hash,
                $data->getRol_id()
            ]);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'ya está registrado') !== false) {
                throw $e;
            }
            die("Error al insertar usuario: " . $e->getMessage());
        }
    }

    /**
     * Actualizar usuario
     */
    public function Actualizar(Usuario $data) {
        try {
            if ($this->usuarioExiste($data->getUsuario(), $data->getId())) {
                throw new Exception("El usuario {$data->getUsuario()} ya está registrado por otro usuario");
            }

            // Consulta base
            $sql_base = "UPDATE usuarios SET nombre_completo = ?, usuario = ?, rol_id = ?";
            $parametros = [
                $data->getNombre_completo(),
                $data->getUsuario(),
                $data->getRol_id()
            ];

            // Si se envió una contraseña, actualizarla
            if (!empty($data->getPassword())) {
                $password_hash = password_hash($data->getPassword(), PASSWORD_DEFAULT);
                $sql = $sql_base . ", password = ? WHERE id = ?";
                $parametros[] = $password_hash;
            } else {
                $sql = $sql_base . " WHERE id = ?";
            }
            $parametros[] = $data->getId();

            $this->pdo->prepare($sql)->execute($parametros);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'ya está registrado') !== false) {
                throw $e;
            }
            die("Error al actualizar usuario: " . $e->getMessage());
        }
    }

    /**
     * Desactivar usuario (eliminación lógica)
     */
    public function Desactivar(int $id) {
        try {
            $consulta = $this->pdo->prepare("UPDATE usuarios SET activo = 0 WHERE id = ?");
            $consulta->execute([$id]);
        } catch (Exception $e) {
            die("Error al desactivar usuario: " . $e->getMessage());
        }
    }

    /**
     * Reactivar usuario
     */
    public function Reactivar(int $id) {
        try {
            $consulta = $this->pdo->prepare("UPDATE usuarios SET activo = 1 WHERE id = ?");
            $consulta->execute([$id]);
        } catch (Exception $e) {
            die("Error al reactivar usuario: " . $e->getMessage());
        }
    }

    /**
     * Verificar credenciales para login
     */
    public function VerificarCredenciales(string $usuario, string $password): ?Usuario {
        try {
            $consulta = $this->pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND activo = 1 LIMIT 1");
            $consulta->execute([$usuario]);
            $r = $consulta->fetch(PDO::FETCH_ASSOC);

            if ($r) {
                if (password_verify($password, $r['password'])) {
                    $usuarioObj = new Usuario();
                    $usuarioObj->setId($r['id']);
                    $usuarioObj->setNombre_completo($r['nombre_completo']);
                    $usuarioObj->setUsuario($r['usuario']);
                    $usuarioObj->setRol_id($r['rol_id']);
                    $usuarioObj->setActivo($r['activo']);
                    return $usuarioObj;
                }
            }
            return null;
        } catch (Exception $e) {
            die("Error en la verificación de credenciales: " . $e->getMessage());
        }
    }

    /**
     * Listar usuarios activos (para selects)
     */
    public function ListarActivos() {
        try {
            $sql = "SELECT u.id, u.nombre_completo, r.nombre as rol
                    FROM usuarios u
                    INNER JOIN roles r ON u.rol_id = r.id
                    WHERE u.activo = 1
                    ORDER BY u.nombre_completo ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die("Error al listar usuarios activos: " . $e->getMessage());
        }
    }
}
?>
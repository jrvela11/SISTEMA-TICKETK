<?php

require_once "modelos/usuario.php";
require_once "modelos/rol.php";

class UsuarioControlador {

    private $modelo;

    public function __CONSTRUCT() {
        $this->modelo = new Usuario();
    }

    public function Inicio() {
        $datatables = true;
        require_once "vistas/header.php";
        require_once "vistas/usuarios/index.php";
        require_once "vistas/footer.php";
    }

    public function FrmInsertar() {
        $usuario = new Usuario();
        $titulo = "Registrar";

        $rolModelo = new Rol();
        $roles = $rolModelo->ListarActivos();

        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = intval($_GET['id']);
            $usuario = $this->modelo->Obtener($id);
            $titulo = "Modificar";

            if (!$usuario) {
                header('Location: index.php?c=usuario');
                exit();
            }
        }

        require_once "vistas/header.php";
        require_once "vistas/usuarios/frmInsert.php";
        require_once "vistas/footer.php";
    }

    public function Guardar() {
        $u = new Usuario();

        $u->setId(intval($_POST['id'] ?? 0));
        $u->setNombre_completo($_POST['nombre_completo'] ?? '');
        $u->setUsuario($_POST['usuario'] ?? '');
        $u->setPassword($_POST['password'] ?? '');
        $u->setRol_id(intval($_POST['rol_id'] ?? 0));

        try {
            if ($u->getId() > 0) {
                $this->modelo->Actualizar($u);
                $_SESSION['mensaje_exito'] = "Usuario actualizado exitosamente";
            } else {
                $this->modelo->Insertar($u);
                $_SESSION['mensaje_exito'] = "Usuario creado exitosamente";
            }

            header('Location: index.php?c=usuario');
            exit();

        } catch (Exception $e) {
            $error = $e->getMessage();
            $usuario = $u;
            $titulo = $u->getId() > 0 ? "Modificar" : "Registrar";

            $rolModelo = new Rol();
            $roles = $rolModelo->ListarActivos();

            require_once "vistas/header.php";
            require_once "vistas/usuarios/frmInsert.php";
            require_once "vistas/footer.php";
        }
    }

    public function verificarUsuario() {
        $usuario = $_GET['usuario'] ?? '';
        $id = intval($_GET['id'] ?? 0);

        if (!empty($usuario)) {
            $existe = $this->modelo->usuarioExiste($usuario, $id);
            echo json_encode(['existe' => $existe]);
        } else {
            echo json_encode(['existe' => false]);
        }
        exit;
    }

    public function Eliminar() {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = intval($_GET['id']);
            $this->modelo->Desactivar($id);
            $_SESSION['mensaje_exito'] = "Usuario desactivado exitosamente";
        }
        header('Location: index.php?c=usuario');
        exit();
    }

    public function Reactivar() {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = intval($_GET['id']);
            $this->modelo->Reactivar($id);
            $_SESSION['mensaje_exito'] = "Usuario reactivado exitosamente";
        }
        header('Location: index.php?c=usuario');
        exit();
    }
}
?>
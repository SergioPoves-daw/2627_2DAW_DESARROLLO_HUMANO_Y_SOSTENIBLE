<?php

require_once __DIR__ . '/../modelos/mUsuario.php';

class cUsuario
{
    private $modelo;
    public $vista;
    public $mensaje;

    public function __construct()
    {
        $this->modelo = new mUsuario();
    }

    // Cargamos las cuentas que puede gestionar el administrador.
    public function listar()
    {
        $this->vista = "vUsuarios.php";
        return $this->modelo->listar();
    }

    // Registramos al jugador desde el formulario público.
    public function registro()
    {
        $this->vista = "vAviso.php";
        $nombre = is_string($_POST["nombre"] ?? null) ? trim($_POST["nombre"]) : "";
        $contrasena = $_POST["pw"] ?? null;

        if ($nombre === "" || mb_strlen($nombre, "UTF-8") > 50) {
            $this->mensaje = "El nombre debe tener entre 1 y 50 caracteres.";
            return;
        }

        if (!is_string($contrasena) || trim($contrasena) === "" || str_contains($contrasena, "\0")) {
            $this->mensaje = "Introduce una contraseña válida.";
            return;
        }

        if ($this->modelo->registro($nombre, $contrasena)) {
            $this->mensaje = "Usuario registrado correctamente.";
        } else {
            $this->mensaje = "Error al registrar.";
        }
    }

    // El administrador elige el rol al crear la cuenta.
    public function alta()
    {
        $this->vista = "vAviso.php";

        $nombre = "";
        if (isset($_POST["nombre"])) {
            $nombre = trim($_POST["nombre"]);
        }
        $rol = null;
        if (isset($_POST["rol"])) {
            $rol = $_POST["rol"];
        }

        if (isset($_POST["contrasena"]) && $this->validar($nombre, $_POST["contrasena"], $rol)) {
            $guardado = $this->modelo->alta($nombre, $_POST['contrasena'], $rol);

            if ($guardado) {
                $this->mensaje = "Guardado correctamente";
            } else {
                $this->mensaje = "Error al añadir";
            }
        } else {
            $this->mensaje = "Los datos no son válidos.";
        }
    }

    // Cargamos los datos actuales en el formulario de edición.
    public function obtenerMod()
    {
        $id = null;
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
        }
        $usuario = $this->modelo->obtenerUsuario($id);
        $this->vista = "vModUsuario.php";
        return $usuario;
    }

    // Validamos los datos de la cuenta antes de guardar.
    public function modificar()
    {
        $this->vista = "vAviso.php";

        $nombre = "";
        if (isset($_POST["nombre"])) {
            $nombre = trim($_POST["nombre"]);
        }
        $rol = null;
        if (isset($_POST["rol"])) {
            $rol = $_POST["rol"];
        }

        $contrasena = "";
        if (isset($_POST["contrasena"])) {
            $contrasena = trim($_POST["contrasena"]);
        }
        if (isset($_GET["id"]) && $this->validar($nombre, $contrasena, $rol)) {
            $guardado = $this->modelo->modificar($_GET['id'], $nombre, $contrasena, $rol);

            if ($guardado) {
                $this->mensaje = "Modificado correctamente";
            } else {
                $this->mensaje = "Error al modificar";
            }
        } else {
            $this->mensaje = "Los datos no son válidos";
        }
    }

    // Mostramos el usuario que se va a eliminar.
    public function obtenerDel()
    {
        $id = null;
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
        }
        $usuario = $this->modelo->obtenerUsuario($id);
        $this->vista = "vDelUsuario.php";
        return $usuario;
    }

    // Evitamos que el administrador elimine su propia cuenta.
    public function eliminar()
    {
        $this->vista = "vAviso.php";

        $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            $this->mensaje = "Identificador de usuario no válido.";
        } elseif ($id == $_SESSION["idAdmin"]) {
            $this->mensaje = "No puedes eliminar la cuenta con la que has iniciado sesión.";
        } elseif ($this->modelo->eliminar($id)) {
            $this->mensaje = "Eliminado correctamente";
        } else {
            $this->mensaje = "Error al eliminar";
        }
    }

    // Comprobamos los campos y los dos roles permitidos.
    public function validar($nombre, $contrasena, $rol)
    {
        if (!empty($nombre) && isset($contrasena) && ($rol == 0 || $rol == 1)) {
            return true;
        }
        return false;
    }

    // Identificamos al jugador y preparamos sus permisos.
    public function iniciarSesion()
    {
        $this->vista = "vLoginJugador.php";

        if (isset($_POST["nombre"]) && isset($_POST["contrasena"])) {
            $nombre = trim($_POST["nombre"]);
            $contrasena = $_POST["contrasena"];

            $usuario = $this->modelo->validarInicio($nombre);

            if ($usuario != null && password_verify($contrasena, $usuario["contrasena_hash"])) {
                session_regenerate_id(true);

                // Limpiamos la partida y los permisos del usuario anterior.
                unset($_SESSION["juegoMapa"]);
                unset($_SESSION["idAdmin"]);
                unset($_SESSION["idUsuario"]);
                unset($_SESSION["tokenAdmin"]);

                $_SESSION["idJugador"] = $usuario["idUsuario"];
                $_SESSION["nombreJugador"] = $usuario["nombre_usuario"];
                $_SESSION["tokenJugador"] = bin2hex(random_bytes(32));

                // Un administrador también puede entrar al panel desde el juego.
                if ($usuario["es_admin"] == 1) {
                    $_SESSION["idAdmin"] = $usuario["idUsuario"];
                    $_SESSION["idUsuario"] = $usuario["idUsuario"];
                    $_SESSION["tokenAdmin"] = bin2hex(random_bytes(32));
                }

                header("Location: ../juego/index.php");
                exit;
            }

            return "Usuario o contraseña incorrectos.";
        }

        return null;
    }

    // Cerramos ambas sesiones y descartamos la partida activa de la sesión.
    public function cerrarSesion()
    {
        unset($_SESSION["idJugador"]);
        unset($_SESSION["nombreJugador"]);
        unset($_SESSION["tokenJugador"]);
        unset($_SESSION["juegoMapa"]);
        unset($_SESSION["idAdmin"]);
        unset($_SESSION["idUsuario"]);
        unset($_SESSION["tokenAdmin"]);

        session_regenerate_id(true);

        header("Location: index.php?controlador=cUsuario&metodo=iniciarSesion");
        exit;
    }
}

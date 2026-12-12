<?php

require_once "modelo/Usuario.php";
require_once "middleware/Auth.php";

class Controlador {

    public function main(): void {

        include "templates/t_landing.php";

    }

    public function error(): void {

        include "templates/t_error.php";

    }

    public function login(): void {

        $auth = new Auth();

        if ($auth->checkPermissions($_POST)) {

            $usuario = new Usuario();

            $datos = $usuario->comprobarUsuario(
                $_POST["username"],
                $_POST["password"]
            );

            session_regenerate_id(true);

            $_SESSION["user"] = $datos["username"];
            $_SESSION["rol"] = $datos["rol"];
            $_SESSION["avatar"] = $datos["avatar"];

            header("Location: index.php");
            exit;

        } else {

            $this->error();

        }
    }

    public function logout(): void {

        session_destroy();

        header("Location: index.php");
        exit;

    }

    public function perfil(): void {

        $usuario = new Usuario();

        $paises = $usuario->leerPaises();
        $avatares = $usuario->leerAvatares();

        $errores = [];

        if (isset($_SESSION["user"])) {

            $datos = $usuario->buscarUsuario($_SESSION["user"]);

        } else {

            $datos = [
                "username" => "",
                "password" => "",
                "nombre" => "",
                "pais" => "",
                "telefono" => "",
                "correo" => "",
                "avatar" => "default.jpg",
                "rol" => "cliente"
            ];
        }

        include "templates/t_perfil.php";
    }

    public function guardarPerfil(): void {

        $usuario = new Usuario();

        $paises = $usuario->leerPaises();
        $avatares = $usuario->leerAvatares();

        $errores = [];

        if (isset($_SESSION["user"])) {

            $anterior = $usuario->buscarUsuario($_SESSION["user"]);

            $username = $anterior["username"];
            $rol = $anterior["rol"];
            $avatarAnterior = $anterior["avatar"];

        } else {

            $username = trim($_POST["username"] ?? "");
            $rol = "cliente";
            $avatarAnterior = "default.jpg";

            if ($usuario->buscarUsuario($username) != []) {

                $errores[] = "El nombre de usuario ya existe";

            }
        }

        $datos = [
            "username" => $username,
            "password" => $_POST["password"] ?? "",
            "nombre" => trim($_POST["nombre"] ?? ""),
            "pais" => $_POST["pais"] ?? "",
            "telefono" => trim($_POST["telefono"] ?? ""),
            "correo" => trim($_POST["correo"] ?? ""),
            "avatar" => $_POST["avatar"] ?? $avatarAnterior,
            "rol" => $rol
        ];

        $errores = array_merge(
            $errores,
            $usuario->validarUsuario($datos)
        );

        if (!in_array($datos["avatar"], $avatares) &&
            $datos["avatar"] != $avatarAnterior) {

            $errores[] = "El avatar seleccionado no es válido";
            $datos["avatar"] = $avatarAnterior;

        }

        if (empty($errores)) {

            try {

                if (isset($_FILES["avatarPropio"]) &&
                    $_FILES["avatarPropio"]["error"] !== UPLOAD_ERR_NO_FILE) {

                    $datos["avatar"] = $usuario->subirAvatar(
                        $_FILES["avatarPropio"]
                    );

                }

                $usuario->guardarUsuario($datos);

                if (!isset($_SESSION["user"])) {
                    session_regenerate_id(true);
                }

                $_SESSION["user"] = $datos["username"];
                $_SESSION["rol"] = $datos["rol"];
                $_SESSION["avatar"] = $datos["avatar"];

                header("Location: index.php?action=perfil");
                exit;

            } catch (Exception $e) {

                $errores[] = $e->getMessage();

            }
        }

        include "templates/t_perfil.php";
    }

    public function pedido(): void {

        $menu = new Menu();

        $platos = $menu->leer();
        $categorias = $menu->leerCategorias();

        foreach ($platos as $indice => $plato) {

            $platos[$indice]["alergenos"] =
                $menu->obtenerAlergenos($plato);
        }

        include "templates/t_pedido.php";
    }

}

?>
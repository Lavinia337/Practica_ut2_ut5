<?php

include_once "modelo/Usuario.php";

class Auth {

    public function getCurrentUserName(): ?string { //usuario conectado???

        return $_SESSION["user"] ?? null;

    }

    public function validateUserAllowed(?string $user, string $action): bool { //permiso???

        if ($action == "main" ||
            $action == "perfil" ||
            $action == "guardarPerfil" ||
            $action == "login" ||
            $action == "logout" ||
            $action == "error") {

            return true;
        }

        if (isset($user)) {

            if ($_SESSION["rol"] == "administrador") {
                return true;
            }

            if ($_SESSION["rol"] == "cliente") {

                if ($action == "pedido" ||
                    $action == "clientes" ||
                    $action == "comprobarOfertas" ||
                    $action == "finalizarPedido") {

                    return true;
                }
            }
        }

        return false;
    }

    public function checkPermissions(array $params): bool { //correcto????

        $username = $params["username"] ?? "";
        $password = $params["password"] ?? "";

        $usuario = new Usuario();

        $datos = $usuario->comprobarUsuario($username, $password);

        return $datos != [];
    }

}

?>
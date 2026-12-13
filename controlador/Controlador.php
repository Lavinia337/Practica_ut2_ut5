<?php

include_once "modelo/Usuario.php";
include_once "middleware/Auth.php";
include_once "modelo/Pedido.php";
include_once "modelo/Menu.php";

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

        $categorias = $menu->leerCategorias();

        if (isset($_SESSION["pedido"])) {

            $datos = $_SESSION["pedido"];

            $platos = $datos["platos"];
            $cantidades = $datos["cantidades"];
            $subtotal = $datos["subtotal"];
            $bandejasNigiri = $datos["bandejasNigiri"];
            $bandejasMaki = $datos["bandejasMaki"];
            $descuento = $datos["descuento"];
            $total = $datos["total"];

        } else {

            $platos = $menu->leer();
            $cantidades = [];

            foreach ($platos as $indice => $plato) {

                $platos[$indice]["alergenos"] =
                    $menu->obtenerAlergenos($plato);
            }
        }

        include "templates/t_pedido.php";
    }

    public function comprobarOfertas(): void {

        $menu = new Menu();
        $pedido = new Pedido();

        $platos = $menu->leer();
        $categorias = $menu->leerCategorias();

        $cantidades = $_POST["cantidad"] ?? [];

        $errores = [];
        $importes = [];

        foreach ($platos as $indice => $plato) {

            $cantidad = filter_var(
                $cantidades[$indice] ?? 0,
                FILTER_VALIDATE_INT
            );

            if ($cantidad === false ||
                !$pedido->validarCantidad($plato["categoria"], $cantidad)) {

                $errores[] = "Cantidad incorrecta: " .
                    $plato["categoria"] . " " . $plato["nombre"];

            } else {

                $cantidades[$indice] = $cantidad;

                $importes[] = $pedido->calcularImporte(
                    $plato["precio"],
                    $cantidad
                );
            }

            $platos[$indice]["alergenos"] =
                $menu->obtenerAlergenos($plato);
        }

        if (empty($errores)) {

            $subtotal = $pedido->calcularTotal($importes);

            $bandejasNigiri = $pedido->calcularBandejas(
                $platos, $cantidades, "Nigiri", 2
            );

            $bandejasMaki = $pedido->calcularBandejas(
                $platos, $cantidades, "Maki", 8
            );

            $descuentoNigiri = $pedido->calcularDescuento(
                $platos, "Nigiri", $bandejasNigiri, 2
            );

            $descuentoMaki = $pedido->calcularDescuento(
                $platos, "Maki", $bandejasMaki, 8
            );

            $descuento = round($descuentoNigiri + $descuentoMaki, 2);

            $total = round($subtotal - $descuento, 2);

            $_SESSION["pedido"] = [
                "platos" => $platos,
                "cantidades" => $cantidades,
                "subtotal" => $subtotal,
                "bandejasNigiri" => $bandejasNigiri,
                "bandejasMaki" => $bandejasMaki,
                "descuentoNigiri" => $descuentoNigiri,
                "descuentoMaki" => $descuentoMaki,
                "descuento" => $descuento,
                "total" => $total
            ];

        }

        include "templates/t_pedido.php";
    }

    public function finalizarPedido(): void {

        if (!isset($_SESSION["user"]) ||
            !isset($_SESSION["pedido"]) ||
            $_SERVER["REQUEST_METHOD"] != "POST") {

            $this->error();
            return;
        }

        $usuario = new Usuario();
        $pedido = new Pedido();

        $username = $_SESSION["user"];

        $datosUsuario = $usuario->buscarUsuario($username);

        if (empty($datosUsuario["nombre"]) ||
            empty($datosUsuario["pais"]) ||
            empty($datosUsuario["telefono"]) ||
            empty($datosUsuario["correo"])) {

            $mensaje = "Debes completar tus datos de contacto.";

            include "templates/t_error.php";
            return;
        }

        $datosPedido = $_SESSION["pedido"];

        $fecha = date("Y-m-d H:i:s");

        try {

            $pedido->guardarPedido(
                $username,
                $fecha,
                $datosPedido["total"]
            );

            unset($_SESSION["pedido"]);

            include "templates/t_factura.php";

        } catch (Exception $e) {

            $mensaje = $e->getMessage();

            include "templates/t_error.php";
        }
    }

    public function carta(): void {

        $menu = new Menu();

        $platos = $_SESSION["carta"] ?? $menu->leer();

        $categorias = $menu->leerCategorias();

        $errores = [];

        include "templates/t_carta.php";
    }

    public function anadirPlato(): void {

        $menu = new Menu();

        $categorias = $menu->leerCategorias();

        $platos = $_POST["platos"] ?? [];

        $errores = [];

        $nuevo = $_POST["nuevo"] ?? [];

        if ($menu->validarPlato($nuevo)) {

            $platos = $menu->anadirPlato(
                $platos,
                $nuevo
            );

            $_SESSION["carta"] = $platos;

            $nuevo = [];

        } else {

            $errores[] = "Completa correctamente los datos del nuevo plato.";
        }

        include "templates/t_carta.php";
    }

    public function guardarCarta(): void {

        $menu = new Menu();

        $categorias = $menu->leerCategorias();

        $platos = $_POST["platos"] ?? [];

        $eliminar = $_POST["eliminar"] ?? [];

        $errores = [];

        foreach ($eliminar as $indice => $valor) {

            $platos = $menu->eliminarPlato(
                $platos,
                (int) $indice
            );
        }

        foreach ($platos as $indice => $plato) {

            if (!$menu->validarPlato($plato)) {

                $errores[] = "Datos incorrectos o incompletos en el plato: " .
                    ($plato["nombre"] ?? "");
            }
        }

        if (empty($errores)) {

            try {

                $menu->guardarMenu($platos);

                unset($_SESSION["carta"]);

                $platos = $menu->leer();

                $mensaje = "Carta guardada correctamente.";

            } catch (Exception $e) {

                $errores[] = $e->getMessage();
            }
        }

        include "templates/t_carta.php";
    }

}

?>
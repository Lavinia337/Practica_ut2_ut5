<?php


// ini_set("display_errors", 1);
// error_reporting(E_ALL);

session_start();

include_once "controlador/Controlador.php";
include_once "middleware/Auth.php";
include_once "modelo/Menu.php";

// require_once "modelo/Usuario.php";

// $usuario = new Usuario();

// print_r($usuario->leerPaises());

// require_once "modelo/Pedido.php";

// $pedido = new Pedido();

// echo $pedido->calcularImporte(1.95, 4);

// echo "<br>";

// echo $pedido->calcularTotal([7.80, 3.50, 2.25]);
if (!isset($_GET["action"])) {
    $action = "main";
} else {
    $action = $_GET["action"];
}

$controlador = new Controlador();
$auth = new Auth();

$user = $auth->getCurrentUserName();

if ($auth->validateUserAllowed($user, $action)) {

    switch ($action) {

        case "main":
            $controlador -> main();
            break;

        case "login":
            $controlador -> login();
            break;

        case "logout":
            $controlador -> logout();
            break;

        case "perfil":
            $controlador -> perfil();
            break;

        case "guardarPerfil":
            $controlador -> guardarPerfil();
            break;
        case "pedido":
            $controlador -> pedido();
            break;
        case "comprobarOfertas":
            $controlador -> comprobarOfertas();
            break;
        case "finalizarPedido":
            $controlador -> finalizarPedido();
            break;
        case "carta":
            $controlador -> carta();
            break;
        case "anadiPlato":
            $controlador -> anadirPlato();
            break;
        case "guardarCarta":
            $controlador -> guardarCarta();
            break;
        default:
            $controlador -> error();
            break;
    }

} else {

    $controlador->error();

}
?>
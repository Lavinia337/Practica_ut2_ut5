<?php

class Vista {

    public function htmlStart(): string {

        return "<!DOCTYPE html>
                <html lang='es'>";

    }

    public function htmlEnd(): string {

        return "</html>";

    }

    public function head(string $titulo): string {

        return "
            <head>
                <meta charset='UTF-8'>
                <title>$titulo - SushiTo</title>
                <link rel='stylesheet' href='recursos/estilos/estilos.css'>
            </head>
        ";

    }

    public function bodyStart(): string {

        return "<body>";

    }

    public function bodyEnd(): string {

        return "</body>";

    }

    public function header(): string {

        $html = "
            <header>
                <h1>SushiTo</h1>
                <p>Auténtico sabor japonés</p>
        ";

        if (isset($_SESSION["user"])) {

            $username = htmlspecialchars($_SESSION["user"]);
            $avatar = htmlspecialchars($_SESSION["avatar"] ?? "default.jpg");

            $html .= "
                <img src='recursos/avatares/$avatar'
                    alt='Avatar'
                    style='width:40px;'>

                <p>Usuario: $username</p>

                <a href='index.php?action=logout'>
                    Desconectar
                </a>
            ";

        } else {

            $html .= "
                <form method='POST' action='index.php?action=login'>

                    <label>Usuario:</label>
                    <input type='text' name='username' required>

                    <label>Contraseña:</label>
                    <input type='password' name='password' required>

                    <button type='submit'>Conectar</button>

                </form>
            ";
        }

        $html .= "</header>";

        return $html;
    }

    public function nav(): string {

        return "
            <nav>
                <a href='index.php?action=main'>Inicio</a>
                <a href='index.php?action=perfil'>Perfil</a>
                <a href='index.php?action=pedido'>Generar pedido</a>
                <a href='index.php?action=carta'>Gestión de carta</a>
                <a href='index.php?action=clientes'>Mejores clientes</a>
            </nav>
        ";

    }

    public function mainStart(): string {

        return "<main>";

    }

    public function mainEnd(): string {

        return "</main>";

    }

    public function formStart(string $action): string {

        return "
            <form method='POST'
                action='$action'
                enctype='multipart/form-data'>
        ";
    
    }

    public function formEnd(): string {

        return "</form>";
    }

    public function input(
        string $label,
        string $tipo,
        string $nombre,
        string $valor,
        bool $readonly = false
    ): string {

        $valor = htmlspecialchars($valor);

        $atributo = "";

        if ($readonly) {
            $atributo = "readonly";
        }

        return "
            <p>
                <label>$label:</label>

                <input type='$tipo'
                    name='$nombre'
                    value='$valor'
                    $atributo
                    required>
            </p>
        ";
    }

    public function select(
        string $label,
        string $nombre,
        array $opciones,
        string $valor
    ): string {

        $html = "
            <p>
                <label>$label:</label>
                <select name='$nombre' required>
                    <option value=''>Selecciona una opción</option>
        ";

        foreach ($opciones as $opcion) {

            $selected = "";

            if ($opcion == $valor) {
                $selected = "selected";
            }

            $opcion = htmlspecialchars($opcion);

            $html .= "
                <option value='$opcion' $selected>
                    $opcion
                </option>
            ";
        }

        $html .= "</select></p>";

        return $html;
    }

    public function avatares(array $avatares, string $actual): string {

        $html = "<p>Selecciona un avatar:</p>";

        if (!in_array($actual, $avatares)) {

            $avatares[] = $actual;

        }

        foreach ($avatares as $avatar) {

            $checked = "";

            if ($avatar == $actual) {
                $checked = "checked";
            }

            $avatar = htmlspecialchars($avatar);

            $html .= "
                <label>

                    <input type='radio'
                        name='avatar'
                        value='$avatar'
                        $checked>

                    <img src='recursos/avatares/$avatar'
                        alt='Avatar'>

                </label>
            ";
        }

        return $html;
    }

    public function errores(array $errores): string {

        $html = "";

        foreach ($errores as $error) {

            $error = htmlspecialchars($error);

            $html .= "<p style='color:red;'>$error</p>";

        }

        return $html;
    }

    public function formatoTicket(float $importe): string {

        return sprintf("%'#7.2f", $importe) . " €";
    }

}
?>
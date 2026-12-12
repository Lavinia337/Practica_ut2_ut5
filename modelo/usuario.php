<?php

require_once "modelo/Modelo.php";

class Usuario extends Modelo {

    public function __construct() {
        $this->archivo = "datos/usuarios.json";
    }

    public function leer(): array {

        if (!file_exists($this->archivo)) {
            throw new Exception("No existe el archivo de usuarios");
        }

        $contenido = file_get_contents($this->archivo);
        $usuarios = json_decode($contenido, true);

        if (!is_array($usuarios)) {
            throw new Exception("Error al leer los usuarios");
        }

        return $usuarios;
    }

    public function leerPaises(): array {

        $paises = [];

        $archivo = fopen("datos/paises.csv", "r");

        if ($archivo === false) {
            throw new Exception("Error al abrir el archivo de países");
        }

        while (($fila = fgetcsv($archivo, 0, "\t", '"', "")) !== false) {
            $paises[] = $fila[0];
        }

        fclose($archivo);

        return $paises;
    }

    public function comprobarUsuario(string $username, string $password): array {

        $usuarios = $this->leer();

        foreach ($usuarios as $usuario) {

            if ($usuario["username"] === $username &&
                $usuario["password"] === $password) {

                return $usuario;
            }
        }

        return [];
    }

    public function leerAvatares(): array {

        return [
            "default.jpg",
            "admin.jpg",
            "avatar1.jpg",
            "avatar2.jpg",
            "avatar3.jpg"
        ];
    }

    public function buscarUsuario(string $username): array {

        $usuarios = $this->leer();

        foreach ($usuarios as $usuario) {

            if ($usuario["username"] === $username) {
                return $usuario;
            }
        }

        return [];
    }

    public function validarUsuario(array $datos): array {

        $errores = [];

        if (empty($datos["username"]) ||
            empty($datos["password"]) ||
            empty($datos["nombre"]) ||
            empty($datos["pais"]) ||
            empty($datos["telefono"]) ||
            empty($datos["correo"])) {

            $errores[] = "Todos los campos son obligatorios";
        }

        if (!preg_match("/^[679][0-9]{8}$/D", $datos["telefono"])) {

            $errores[] = "El teléfono debe tener 9 cifras y empezar por 6, 7 o 9";
        }

        if (!preg_match("/^[a-zA-Z0-9._]+@[a-zA-Z0-9._]+\.[a-zA-Z0-9._]+$/D", $datos["correo"])) {

            $errores[] = "El correo electrónico no es válido";
        }

        if (!in_array($datos["pais"], $this->leerPaises())) {

            $errores[] = "El país seleccionado no es válido";
        }

        return $errores;
    }

    public function guardarUsuario(array $datos): void {

        $usuarios = $this->leer();

        $encontrado = false;

        foreach ($usuarios as $i => $usuario) {

            if ($usuario["username"] === $datos["username"]) {

                $usuarios[$i] = $datos;
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {

            $usuarios[] = $datos;

        }

        $contenido = json_encode(
            $usuarios,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        ); //para que siga legible el arcchv y tenga las ñ y tides

        if (file_put_contents($this->archivo, $contenido) === false) {

            throw new Exception("Error al guardar el usuario");

        }
    }

    public function subirAvatar(array $imagen): string {

        if ($imagen["error"] !== UPLOAD_ERR_OK) {
            throw new Exception("Error al subir el avatar");
        }

        $tipo = getimagesize($imagen["tmp_name"]);

        if ($tipo === false || $tipo["mime"] != "image/jpeg") {
            throw new Exception("El avatar debe ser una imagen JPG");
        }

        $nombre = uniqid("avatar_") . ".jpg";

        $ruta = "recursos/avatares/" . $nombre;

        if (!move_uploaded_file($imagen["tmp_name"], $ruta)) {

            throw new Exception("No se ha podido guardar el avatar");

        }

        return $nombre;
    }

}
?>
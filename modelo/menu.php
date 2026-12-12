<?php

require_once "modelo/Modelo.php";

class Menu extends Modelo {

    public function __construct() {
        $this->archivo = "datos/menu.csv";
    }

    public function leer(): array {

        $platos = [];

        $archivo = fopen($this->archivo, "r");

        if ($archivo === false) {
            throw new Exception("Error al abrir el menú");
        }

        while (($fila = fgetcsv($archivo, 0, "\t", '"', "")) !== false) {

            $platos[] = [
                "categoria" => $fila[0],
                "nombre" => $fila[1],
                "precio" => (float) $fila[2],
                "imagen" => $fila[3],
                "alergenos" => $fila[4] ?? ""
            ];

        }

        fclose($archivo);

        return $platos;
    }

    public function leerCategorias(): array {

        return ["Nigiri", "Maki", "Temaki", "Sashimi", "Otros", "Bebida"];

    }

    public function obtenerAlergenos(array $plato): array {

        $alergenos = [];

        // Alérgenos que aparecen en el CSV
        if (!empty($plato["alergenos"])) {
            $alergenos = explode(", ", $plato["alergenos"]);
        }

        // Sulfitos
        if (in_array($plato["categoria"],
            ["Nigiri", "Maki", "Temaki", "Sashimi"])) {

            $alergenos[] = "sulfitos";
        }

        // Pescado
        if (stripos($plato["nombre"], "salmón") !== false ||
            stripos($plato["nombre"], "atún") !== false ||
            stripos($plato["nombre"], "anguila") !== false) {

            $alergenos[] = "pescado";
        }

        // Crustáceos
        if (stripos($plato["nombre"], "langostino") !== false ||
            stripos($plato["nombre"], "cangrejo") !== false) {

            $alergenos[] = "crustáceos";
        }

        return array_unique($alergenos);
    }

}
<?php

include_once "modelo/Modelo.php";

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

    public function validarPlato(array $plato): bool {

        if (empty(trim($plato["categoria"] ?? "")) ||
            empty(trim($plato["nombre"] ?? "")) ||
            empty(trim($plato["imagen"] ?? ""))) {

            return false;
        }

        if (!isset($plato["precio"]) ||
            !is_numeric($plato["precio"]) ||
            $plato["precio"] <= 0) {

            return false;
        }

        if (!in_array(
            $plato["categoria"],
            $this->leerCategorias()
        )) {

            return false;
        }

        return true;
    }

    public function anadirPlato(array $platos, array $plato): array {

    $platos[] = $plato;

    return $platos;
    }

    public function modificarPlato(array $platos,int $indice, array $plato): array {

        $platos[$indice] = $plato;

        return $platos;
    }

    public function eliminarPlato(array $platos,int $indice): array {

        unset($platos[$indice]);

        return $platos;
    }

    public function guardarMenu(array $platos): void {

        foreach ($platos as $plato) {

            if (!$this->validarPlato($plato)) {

                throw new Exception(
                    "Falta información o hay datos incorrectos en un plato."
                );
            }
        }

        $archivo = fopen($this->archivo, "w");

        if ($archivo === false) {

            throw new Exception("No se puede abrir menu.csv");
        }

        foreach ($platos as $plato) {

            $fila = [
                $plato["categoria"],
                $plato["nombre"],
                number_format($plato["precio"], 2, ".", ""),
                $plato["imagen"],
                $plato["alergenos"] ?? ""
            ];

            $resultado = fputcsv(
                $archivo,
                $fila,
                "\t",
                '"',
                ""
            );

            if ($resultado === false) {

                fclose($archivo);

                throw new Exception("Error al guardar la carta");
            }
        }

        fclose($archivo);
    }

}

?>
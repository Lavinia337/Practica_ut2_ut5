<?php

require_once "modelo/Modelo.php";

class Pedido extends Modelo {

    public function __construct() {
        $this->archivo = "datos/pedidos.csv";
    }

    public function leer(): array {

        $pedidos = [];

        $archivo = fopen($this->archivo, "r");

        if ($archivo === false) {
            throw new Exception("Error al abrir el archivo de pedidos");
        }

        while (($fila = fgetcsv($archivo, 0, "\t", '"', "")) !== false) {

            $pedidos[] = $fila;

        }

        fclose($archivo);

        return $pedidos;
    }

    public function calcularImporte(float $precio, int $cantidad): float {

        return $precio * $cantidad;

    }

    public function calcularTotal(array $importes): float {

        $total = 0;

        foreach ($importes as $importe) {
            $total += $importe;
        }

        return $total;
    }

}

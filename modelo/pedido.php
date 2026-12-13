<?php
include_once "modelo/Modelo.php";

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

    public function validarCantidad(string $categoria, int $cantidad): bool {

        if ($cantidad < 0) {
            return false;
        }

        if (in_array($categoria, ["Nigiri", "Maki", "Temaki"])) {

            return $cantidad <= 24 && $cantidad % 2 == 0;

        }

        if ($categoria == "Sashimi") {

            return $cantidad <= 24;

        }

        return true;
    }

    public function calcularBandejas( array $platos,
                                     array $cantidades,
                                     string $categoria,
                                     int $piezas): int {

        $bandejas = [];

        foreach ($platos as $indice => $plato) {

            if ($plato["categoria"] == $categoria) {

                $cantidad = $cantidades[$indice] ?? 0;

                $bandejas[] = intdiv($cantidad, $piezas);

            }
        }

        if (empty($bandejas)) {
            return 0;
        }

        return min($bandejas);
    }

    public function calcularDescuento( array $platos,
                                        string $categoria,
                                        int $bandejas,
                                        int $piezas): float {

        $precioBandeja = 0;

        foreach ($platos as $plato) {

            if ($plato["categoria"] == $categoria) {

                $precioBandeja += $plato["precio"] * $piezas;

            }
        }

        return $precioBandeja * $bandejas * 0.25;
    }

    public function guardarPedido( string $username,
                                    string $fecha,
                                    float $total): void {

        $archivo = fopen($this->archivo, "a");

        if ($archivo === false) {
            throw new Exception("No se puede abrir pedidos.csv");
        }

        $fila = [
            $username,
            $fecha,
            number_format($total, 2, ".", "")
        ];

        $resultado = fputcsv($archivo, $fila, ",", '"', "");

        fclose($archivo);

        if ($resultado === false) {
            throw new Exception("No se ha podido guardar el pedido");
        }
}

}
?>
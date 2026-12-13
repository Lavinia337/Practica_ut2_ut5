<?php

require_once "vista/Vista.php";

$vista = new Vista();

echo $vista->htmlStart();
echo $vista->head("Factura");
echo $vista->bodyStart();
echo $vista->header();
echo $vista->nav();
echo $vista->mainStart();

echo "<h2>Factura</h2>";

echo "<p>Cliente: " . htmlspecialchars($username) . "</p>";
echo "<p>Fecha: $fecha</p>";

echo "<table>";

echo "<tr>
        <th>Tipo</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Importe</th>
      </tr>";

foreach ($datosPedido["platos"] as $indice => $plato) {

    $cantidad = $datosPedido["cantidades"][$indice] ?? 0;

    if ($cantidad > 0) {

        $importe = $pedido->calcularImporte(
            $plato["precio"],
            $cantidad
        );

        echo "<tr>";

        echo "<td>" . htmlspecialchars($plato["categoria"]) . "</td>";

        echo "<td>" . htmlspecialchars($plato["nombre"]) . "</td>";

        echo "<td>$cantidad</td>";

        echo "<td class='importe'>" .
            $vista->formatoTicket($plato["precio"]) .
            "</td>";

        echo "<td class='importe'>" .
            $vista->formatoTicket($importe) .
            "</td>";

        echo "</tr>";
    }
}

echo "<tr>
        <td colspan='4'>Subtotal</td>
        <td class='importe'>" .
            $vista->formatoTicket($datosPedido["subtotal"]) .
        "</td>
      </tr>";

echo "<tr>
        <td colspan='4'>Descuento bandejas de nigiri (" .
            $datosPedido["bandejasNigiri"] .
        ")</td>
        <td class='importe'>" .
            $vista->formatoTicket($datosPedido["descuentoNigiri"]) .
        "</td>
      </tr>";

echo "<tr>
        <td colspan='4'>Descuento bandejas de maki (" .
            $datosPedido["bandejasMaki"] .
        ")</td>
        <td class='importe'>" .
            $vista->formatoTicket($datosPedido["descuentoMaki"]) .
        "</td>
      </tr>";

echo "<tr>
        <th colspan='4'>TOTAL</th>
        <th class='importe'>" .
            $vista->formatoTicket($datosPedido["total"]) .
        "</th>
      </tr>";

echo "</table>";

echo "<p>Pedido realizado correctamente.</p>";

echo "<a href='index.php'>Volver al inicio</a>";

echo $vista->mainEnd();
echo $vista->bodyEnd();
echo $vista->htmlEnd();

?>
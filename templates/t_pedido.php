<?php

require_once "vista/Vista.php";

$vista = new Vista();

echo $vista->htmlStart();
echo $vista->head("Generar pedido");
echo $vista->bodyStart();
echo $vista->header();
echo $vista->nav();
echo $vista->mainStart();

echo "<h2>Generar pedido</h2>";

echo $vista->formStart("index.php?action=comprobarOfertas");

foreach ($categorias as $categoria) {

    echo "<h3>$categoria</h3>";

    echo "<table>";

    echo "<tr>
            <th>Nombre</th>
            <th>Imagen</th>
            <th>Precio</th>
            <th>Alérgenos</th>
            <th>Cantidad</th>
          </tr>";

    foreach ($platos as $indice => $plato) {

        if ($plato["categoria"] == $categoria) {
            $cantidad = $cantidades[$indice] ?? 0;
            echo "<tr>";

            echo "<td>" . htmlspecialchars($plato["nombre"]) . "</td>";

            echo "<td>
                    <img src='recursos/imagenes/" . htmlspecialchars($plato["imagen"]) . "'>
                  </td>";

            echo "<td>" . number_format($plato["precio"], 2) . " €</td>";

            echo "<td>";

            foreach ($plato["alergenos"] as $alergeno) {

                $imagen = str_replace(" ", "_", $alergeno);

                echo "<img src='recursos/alergenos/ale_$imagen.png'
                        alt='$alergeno'
                        title='$alergeno'
                        class='alergeno'>";

            }

            echo "</td>";

            echo "<td>";

                if (in_array($categoria, ["Nigiri", "Maki", "Temaki"])) {

                    echo "<input type='number' name='cantidad[$indice]'
                                min='0' max='24' step='2' value='$cantidad' required>";

                } elseif ($categoria == "Sashimi") {

                    echo "<input type='number' name='cantidad[$indice]'
                                min='0' max='24' step='1' value='$cantidad' required>";

                } else {

                    echo "<input type='number' name='cantidad[$indice]'
                                min='0' step='1' value='$cantidad' required>";

                }

                echo "</td>";
                echo "</tr>";

        }
    }

    echo "</table>";
}

echo "<button type='submit'>Comprobar ofertas</button>";

echo $vista->formEnd();

if (!empty($errores)) {

    echo $vista->errores($errores);

}

if (isset($total)) {

    echo "<h3>Resumen del pedido</h3>";

    echo "<p>Bandejas de nigiri: $bandejasNigiri</p>";
    echo "<p>Bandejas de maki: $bandejasMaki</p>";

    echo "<p>Subtotal: " . number_format($subtotal, 2) . " €</p>";

    echo "<p>Descuento: " . number_format($descuento, 2) . " €</p>";

    echo "<p>Total: " . number_format($total, 2) . " €</p>";
}

if (isset($_SESSION["pedido"])) {

    echo $vista->formStart(
        "index.php?action=finalizarPedido"
    );

    echo "<button type='submit'>Finalizar pedido</button>";

    echo $vista->formEnd();
}

echo $vista->mainEnd();
echo $vista->bodyEnd();
echo $vista->htmlEnd();

?>
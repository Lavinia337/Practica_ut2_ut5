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

            echo "<tr>";

            echo "<td>" . htmlspecialchars($plato["nombre"]) . "</td>";

            echo "<td>
                    <img src='recursos/imagenes/" . htmlspecialchars($plato["imagen"]) . "'>
                  </td>";

            echo "<td>" . number_format($plato["precio"], 2) . " €</td>";

            echo "<td>";

            foreach ($plato["alergenos"] as $alergeno) {

                echo htmlspecialchars($alergeno) . "<br>";
            }

            echo "</td>";

            echo "<td>
                    <input type='number' name='cantidad[$indice]' min='0' value='0'>
                  </td>";

            echo "</tr>";
        }
    }

    echo "</table>";
}

echo $vista->mainEnd();
echo $vista->bodyEnd();
echo $vista->htmlEnd();

?>
<?php

require_once "vista/Vista.php";

$vista = new Vista();

echo $vista->htmlStart();
echo $vista->head("Gestión de carta");
echo $vista->bodyStart();
echo $vista->header();
echo $vista->nav();
echo $vista->mainStart();

echo "<h2>Gestión de carta</h2>";

if (!empty($errores)) {

    echo $vista->errores($errores);
}

if (isset($mensaje)) {

    echo "<p class='correcto'>" .
        htmlspecialchars($mensaje) .
        "</p>";
}

echo $vista->formStart("index.php?action=guardarCarta");

echo "<h3>Añadir nuevo plato</h3>";

echo "<div class='nuevo_plato'>";

echo $vista->select(
    "Categoría",
    "nuevo[categoria]",
    $categorias,
    $nuevo["categoria"] ?? ""
);

echo "<p>Nombre:
        <input type='text' name='nuevo[nombre]'
        value='" . htmlspecialchars($nuevo["nombre"] ?? "") . "'>
      </p>";

echo "<p>Precio:
        <input type='number' name='nuevo[precio]'
        min='0.01' step='0.01'
        value='" . htmlspecialchars($nuevo["precio"] ?? "") . "'>
      </p>";

echo "<p>Imagen:
        <input type='text' name='nuevo[imagen]'
        value='" . htmlspecialchars($nuevo["imagen"] ?? "") . "'>
      </p>";

echo "<p>Alérgenos:
        <input type='text' name='nuevo[alergenos]'
        value='" . htmlspecialchars($nuevo["alergenos"] ?? "") . "'>
      </p>";

echo "<button type='submit'
              formaction='index.php?action=anadirPlato'
              formnovalidate>
              Añadir plato
      </button>";

echo "</div>";

echo "<h3>Platos de la carta</h3>";

echo "<table>";

echo "<tr>
        <th>Categoría</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Imagen</th>
        <th>Alérgenos</th>
        <th>Eliminar</th>
      </tr>";

foreach ($platos as $indice => $plato) {

    echo "<tr>";

    echo "<td>";

    echo "<select name='platos[$indice][categoria]'>";

    foreach ($categorias as $categoria) {

        $seleccionado = "";

        if ($categoria == $plato["categoria"]) {

            $seleccionado = "selected";
        }

        echo "<option value='$categoria' $seleccionado>
                $categoria
              </option>";
    }

    echo "</select>";

    echo "</td>";

    echo "<td>
            <input type='text'
            name='platos[$indice][nombre]'
            value='" . htmlspecialchars($plato["nombre"]) . "'>
          </td>";

    echo "<td>
            <input type='number'
            name='platos[$indice][precio]'
            min='0.01' step='0.01'
            value='" . htmlspecialchars((string) $plato["precio"]) . "'>
          </td>";

    echo "<td>
            <input type='text'
            name='platos[$indice][imagen]'
            value='" . htmlspecialchars($plato["imagen"]) . "'>
          </td>";

    echo "<td>
            <input type='text'
            name='platos[$indice][alergenos]'
            value='" . htmlspecialchars($plato["alergenos"] ?? "") . "'>
          </td>";

    echo "<td>
            <input type='checkbox'
            name='eliminar[$indice]' value='1'>
          </td>";

    echo "</tr>";
}

echo "</table>";

echo "<button type='submit' formnovalidate>Guardar</button>";

echo $vista->formEnd();

echo $vista->mainEnd();
echo $vista->bodyEnd();
echo $vista->htmlEnd();

?>
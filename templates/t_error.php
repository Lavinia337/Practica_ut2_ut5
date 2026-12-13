<?php

include_once "vista/Vista.php";

$vista = new Vista();

?>

<?= $vista->htmlStart() ?>

<?= $vista->head("Error") ?>

<?= $vista->bodyStart() ?>

<?= $vista->header() ?>

<?= $vista->nav() ?>

<?= $vista->mainStart() ?>

    <h2>Error</h2>

    <p><?= htmlspecialchars($mensaje ?? "La opción seleccionada no está disponible.") ?></p>

    <a href="index.php?action=main">Volver al inicio</a>

<?= $vista->mainEnd() ?>

<?= $vista->bodyEnd() ?>

<?= $vista->htmlEnd() ?>
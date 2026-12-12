<?php

include_once "vista/Vista.php";

$vista = new Vista();

?>

<?= $vista->htmlStart() ?>

<?= $vista->head("Inicio") ?>

<?= $vista->bodyStart() ?>

<?= $vista->header() ?>

<?= $vista->nav() ?>

<?= $vista->mainStart() ?>

    <h2>Bienvenido a SushiTo</h2>

    <p>Bienvenido a sushi por encargo.</p>

    <p>Selecciona una opción del menú para continuar.</p>

<?= $vista->mainEnd() ?>

<?= $vista->bodyEnd() ?>

<?= $vista->htmlEnd() ?>
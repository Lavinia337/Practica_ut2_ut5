<?php

require_once "vista/Vista.php";

$vista = new Vista();

?>

<?= $vista->htmlStart() ?>

<?= $vista->head("Perfil") ?>

<?= $vista->bodyStart() ?>

<?= $vista->header() ?>

<?= $vista->nav() ?>

<?= $vista->mainStart() ?>

    <h2>Perfil de usuario</h2>

    <?= $vista->errores($errores) ?>

    <?= $vista->formStart("index.php?action=guardarPerfil") ?>

        <?= $vista->input(
            "Usuario",
            "text",
            "username",
            $datos["username"],
            isset($_SESSION["user"])
        ) ?>

        <?= $vista->input(
            "Contraseña",
            "text",
            "password",
            $datos["password"]
        ) ?>

        <?= $vista->input(
            "Nombre completo",
            "text",
            "nombre",
            $datos["nombre"]
        ) ?>

        <?= $vista->select(
            "País",
            "pais",
            $paises,
            $datos["pais"]
        ) ?>

        <?= $vista->input(
            "Teléfono",
            "tel",
            "telefono",
            $datos["telefono"]
        ) ?>

        <?= $vista->input(
            "Correo electrónico",
            "email",
            "correo",
            $datos["correo"]
        ) ?>

        <?= $vista->input(
            "Rol",
            "text",
            "rol",
            $datos["rol"],
            true
        ) ?>

        <?= $vista->avatares(
            $avatares,
            $datos["avatar"]
        ) ?>

        <p>
            <label>Subir avatar personalizado:</label>

            <input type="file"
                   name="avatarPropio"
                   accept="image/jpeg">
        </p>

        <button type="submit">Confirmar datos</button>

    <?= $vista->formEnd() ?>

<?= $vista->mainEnd() ?>

<?= $vista->bodyEnd() ?>

<?= $vista->htmlEnd() ?>
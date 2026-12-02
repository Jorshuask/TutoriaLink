<?php
// Formulario para crear una cuenta nueva.
require "comun/funciones.php";

if (isset($_SESSION["usuario_id"])) {
    header("Location: panel.php");
    exit;
}

$titulo = "Crear cuenta";
require "plantillas/encabezado.php";
?>

<section class="tarjeta acceso">
    <h1>Crear cuenta</h1>

    <form action="acciones/registrar.php" method="post">
        <label for="nombre">Nombre completo</label>
        <input id="nombre" name="nombre" autocomplete="name" maxlength="100" required>

        <label for="correo">Correo</label>
        <input id="correo" name="correo" type="email" autocomplete="email" maxlength="100" required>

        <label for="rol">Tipo de cuenta</label>
        <select id="rol" name="rol">
            <option value="estudiante">Estudiante</option>
            <option value="tutor">Tutor</option>
        </select>

        <label for="clave">Contraseña</label>
        <input id="clave" name="clave" type="password" autocomplete="new-password" minlength="6" required aria-describedby="claveAyuda">
        <p id="claveAyuda" class="muted">Mínimo 6 caracteres.</p>

        <label for="clave2">Repite la contraseña</label>
        <input id="clave2" name="clave2" type="password" autocomplete="new-password" minlength="6" required>

        <button class="btn" type="submit">Crear cuenta</button>
    </form>

    <p class="enlace-registro"><a href="index.php">Ya tengo cuenta</a></p>
</section>

<?php require "plantillas/pie.php"; ?>

<?php
// Pagina de inicio de sesion.
require "comun/funciones.php";

// Si ya hay sesion no tiene sentido volver a entrar.
if (isset($_SESSION["usuario_id"])) {
    header("Location: panel.php");
    exit;
}

$titulo = "Iniciar sesión";
require "plantillas/encabezado.php";
?>

<section class="tarjeta acceso">
    <h1>Iniciar sesión</h1>
    <p>Accede a tu espacio de TutoríaLink.</p>

    <form action="acciones/iniciar_sesion.php" method="post">
        <label for="correo">Correo</label>
        <input id="correo" name="correo" type="email" autocomplete="username" required>

        <label for="clave">Contraseña</label>
        <input id="clave" name="clave" type="password" autocomplete="current-password" required>

        <button class="btn" type="submit">Iniciar sesión</button>
    </form>

    <p class="enlace-registro"><a href="registro.php">Crear cuenta</a></p>
    <p class="muted">Cuentas de prueba (clave 1234): laura@utp.ac.pa (estudiante), ana@utp.ac.pa (tutor), admin@utp.ac.pa (administrador).</p>
</section>

<?php require "plantillas/pie.php"; ?>

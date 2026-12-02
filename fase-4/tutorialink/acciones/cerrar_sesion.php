<?php
// Borra la sesion y vuelve al inicio.
require "../comun/conexion.php";
require "../comun/funciones.php";

if (isset($_SESSION["usuario_id"])) {
    guardar_registro($conexion, $_SESSION["usuario_id"], "Cierre de sesión");
}

session_unset();
session_destroy();

header("Location: ../index.php");
exit;

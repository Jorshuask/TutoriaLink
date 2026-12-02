<?php
// Activa o desactiva una cuenta. Una cuenta desactivada no puede iniciar sesion.
// No se borra para no perder sus solicitudes.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("admin"), "../");

$id = (int) $_POST["id"];

if ($id == $_SESSION["usuario_id"]) {
    volver_con_error("../usuarios.php", "No puedes desactivar tu propia cuenta.");
}

$sql = "SELECT nombre, activo FROM usuarios WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    volver_con_error("../usuarios.php", "Ese usuario no existe.");
}
$usuario = $resultado->fetch_assoc();

if ($usuario["activo"] == 1) {
    $nuevo = 0;
    $texto = "desactivada";
} else {
    $nuevo = 1;
    $texto = "activada";
}

$sql = "UPDATE usuarios SET activo = ? WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("ii", $nuevo, $id);
$consulta->execute();

guardar_registro($conexion, $_SESSION["usuario_id"], "Cuenta de " . $usuario["nombre"] . " " . $texto);
volver_con_mensaje("../usuarios.php", "La cuenta de " . $usuario["nombre"] . " quedó " . $texto . ".");

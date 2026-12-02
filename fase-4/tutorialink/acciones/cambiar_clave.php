<?php
// Cambia la contrasena. Primero comprueba que la actual sea correcta.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("estudiante", "tutor", "admin"), "../");

$id = $_SESSION["usuario_id"];
$actual = $_POST["actual"];
$nueva = $_POST["nueva"];

if (strlen($nueva) < 6) {
    volver_con_error("../mi_perfil.php", "La contraseña nueva debe tener mínimo 6 caracteres.");
}

$sql = "SELECT clave FROM usuarios WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id);
$consulta->execute();
$usuario = $consulta->get_result()->fetch_assoc();

if (!password_verify($actual, $usuario["clave"])) {
    volver_con_error("../mi_perfil.php", "La contraseña actual no es correcta.");
}

$clave_cifrada = password_hash($nueva, PASSWORD_DEFAULT);
$sql = "UPDATE usuarios SET clave = ? WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("si", $clave_cifrada, $id);
$consulta->execute();

guardar_registro($conexion, $id, "Cambió su contraseña");
volver_con_mensaje("../mi_perfil.php", "Tu contraseña se cambió.");

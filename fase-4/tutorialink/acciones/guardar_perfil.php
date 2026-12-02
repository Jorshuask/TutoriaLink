<?php
// Guarda nombre, correo y descripcion del usuario con sesion.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("estudiante", "tutor", "admin"), "../");

$id = $_SESSION["usuario_id"];
$nombre = trim($_POST["nombre"]);
$correo = trim($_POST["correo"]);
$descripcion = trim($_POST["descripcion"]);

if ($nombre == "") {
    volver_con_error("../mi_perfil.php", "El nombre no puede quedar vacío.");
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    volver_con_error("../mi_perfil.php", "El correo no es válido.");
}

// Otro usuario no puede tener el mismo correo.
$sql = "SELECT id FROM usuarios WHERE correo = ? AND id <> ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("si", $correo, $id);
$consulta->execute();
if ($consulta->get_result()->num_rows > 0) {
    volver_con_error("../mi_perfil.php", "Ese correo ya lo usa otra cuenta.");
}

$sql = "UPDATE usuarios SET nombre = ?, correo = ?, descripcion = ? WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("sssi", $nombre, $correo, $descripcion, $id);
$consulta->execute();

// El nombre del saludo esta en la sesion, asi que tambien se actualiza.
$_SESSION["nombre"] = $nombre;

guardar_registro($conexion, $id, "Actualizó sus datos de perfil");
volver_con_mensaje("../mi_perfil.php", "Tus datos se guardaron.");

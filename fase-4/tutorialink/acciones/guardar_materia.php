<?php
// Agrega una materia nueva o cambia el nombre de una que ya existe.
// Si llega un id es para editar; si no llega es una materia nueva.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("admin"), "../");

$nombre = trim($_POST["nombre"]);
$id = 0;
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
}

if ($nombre == "") {
    volver_con_error("../materias.php", "Escribe el nombre de la materia.");
}

// No puede haber dos materias con el mismo nombre.
$sql = "SELECT id FROM materias WHERE nombre = ? AND id <> ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("si", $nombre, $id);
$consulta->execute();
if ($consulta->get_result()->num_rows > 0) {
    volver_con_error("../materias.php", "Ya existe una materia con ese nombre.");
}

if ($id == 0) {
    $sql = "INSERT INTO materias (nombre) VALUES (?)";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("s", $nombre);
    $consulta->execute();
    guardar_registro($conexion, $_SESSION["usuario_id"], "Materia agregada: " . $nombre);
    volver_con_mensaje("../materias.php", "Se agregó la materia " . $nombre . ".");
} else {
    $sql = "UPDATE materias SET nombre = ? WHERE id = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("si", $nombre, $id);
    $consulta->execute();
    guardar_registro($conexion, $_SESSION["usuario_id"], "Materia renombrada: " . $nombre);
    volver_con_mensaje("../materias.php", "Se guardó el nombre " . $nombre . ".");
}

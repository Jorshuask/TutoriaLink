<?php
// Activa o desactiva una materia. Una materia inactiva no aparece en las busquedas
// ni se puede pedir, pero las tutorias viejas la siguen mostrando.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("admin"), "../");

$id = (int) $_POST["id"];

$sql = "SELECT nombre, activa FROM materias WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    volver_con_error("../materias.php", "Esa materia no existe.");
}
$materia = $resultado->fetch_assoc();

if ($materia["activa"] == 1) {
    $nueva = 0;
    $texto = "desactivada";
} else {
    $nueva = 1;
    $texto = "activada";
}

$sql = "UPDATE materias SET activa = ? WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("ii", $nueva, $id);
$consulta->execute();

guardar_registro($conexion, $_SESSION["usuario_id"], "Materia " . $materia["nombre"] . " " . $texto);
volver_con_mensaje("../materias.php", "La materia " . $materia["nombre"] . " quedó " . $texto . ".");

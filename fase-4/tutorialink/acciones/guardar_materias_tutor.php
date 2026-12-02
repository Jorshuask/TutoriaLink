<?php
// Guarda las materias que marco el tutor.
// Se borran las que tenia y se guardan de nuevo las marcadas.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("tutor"), "../");

$tutor_id = $_SESSION["usuario_id"];

$marcadas = array();
if (isset($_POST["materias"])) {
    $marcadas = $_POST["materias"];
}

if (count($marcadas) == 0) {
    volver_con_error("../mi_perfil.php", "Marca al menos una materia.");
}

$sql = "DELETE FROM tutor_materia WHERE tutor_id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $tutor_id);
$consulta->execute();

$sql = "INSERT INTO tutor_materia (tutor_id, materia_id) VALUES (?, ?)";
$consulta = $conexion->prepare($sql);
foreach ($marcadas as $materia_id) {
    $materia_id = (int) $materia_id;
    $consulta->bind_param("ii", $tutor_id, $materia_id);
    $consulta->execute();
}

guardar_registro($conexion, $tutor_id, "Actualizó sus materias");
volver_con_mensaje("../mi_perfil.php", "Tus materias se guardaron.");

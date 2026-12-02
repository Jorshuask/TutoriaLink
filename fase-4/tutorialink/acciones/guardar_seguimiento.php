<?php
// El tutor escribe el resumen de la tutoria y la solicitud pasa a Realizada.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("tutor"), "../");

$id = (int) $_POST["id"];
$resumen = trim($_POST["resumen"]);
$tutor_id = $_SESSION["usuario_id"];

if (mb_strlen($resumen) < 10) {
    volver_con_error("../historial.php", "El resumen debe tener al menos 10 caracteres.");
}

// Solo se cierra si es de este tutor, esta aceptada y ya llego su fecha.
$sql = "SELECT id FROM solicitudes WHERE id = ? AND tutor_id = ? AND estado = 'Aceptada' AND fecha <= CURDATE()";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("ii", $id, $tutor_id);
$consulta->execute();
if ($consulta->get_result()->num_rows == 0) {
    volver_con_error("../historial.php", "Esa tutoría no se puede cerrar todavía.");
}

$sql = "UPDATE solicitudes SET resumen = ?, estado = 'Realizada' WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("si", $resumen, $id);
$consulta->execute();

guardar_registro($conexion, $tutor_id, "Seguimiento registrado en la solicitud " . $id);
volver_con_mensaje("../historial.php", "Seguimiento guardado. La tutoría quedó como realizada.");

<?php
// Recibe el formulario de solicitar.php, revisa los datos y guarda la solicitud.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("estudiante"), "../");

$estudiante_id = $_SESSION["usuario_id"];
$tutor_id = (int) $_POST["tutor_id"];
$materia_id = (int) $_POST["materia_id"];
$fecha = $_POST["fecha"];
$hora = $_POST["hora"];
$modalidad = $_POST["modalidad"];
$motivo = trim($_POST["motivo"]);

// Si algo esta mal se vuelve al formulario del mismo tutor.
$volver = "../solicitar.php?tutor=" . $tutor_id;

// 1. Datos basicos
if ($modalidad != "Virtual" && $modalidad != "Presencial") {
    volver_con_error($volver, "Elige una modalidad válida.");
}
if (mb_strlen($motivo) < 10 || mb_strlen($motivo) > 500) {
    volver_con_error($volver, "El motivo debe tener entre 10 y 500 caracteres.");
}

// 2. La fecha debe existir y no puede ser de un dia que ya paso
$partes = explode("-", $fecha);
if (count($partes) != 3 || !checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
    volver_con_error($volver, "La fecha no es válida.");
}
if ($fecha < date("Y-m-d")) {
    volver_con_error($volver, "No puedes pedir una tutoría para un día que ya pasó.");
}

// 3. El tutor debe dar esa materia
$sql = "SELECT tm.id FROM tutor_materia tm
        JOIN materias m ON m.id = tm.materia_id
        WHERE tm.tutor_id = ? AND tm.materia_id = ? AND m.activa = 1";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("ii", $tutor_id, $materia_id);
$consulta->execute();
if ($consulta->get_result()->num_rows == 0) {
    volver_con_error($volver, "Ese tutor no da esa materia.");
}

// 4. El tutor debe atender ese dia de la semana a esa hora
$dia = date("N", strtotime($fecha));
$sql = "SELECT id FROM disponibilidad WHERE tutor_id = ? AND dia = ? AND hora = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("iis", $tutor_id, $dia, $hora);
$consulta->execute();
if ($consulta->get_result()->num_rows == 0) {
    volver_con_error($volver, "El tutor no atiende el " . nombre_dia($dia) . " a las " . $hora . ". Revisa sus días y horas.");
}

// 5. Que ese horario no este ocupado por otra solicitud del tutor
$sql = "SELECT id FROM solicitudes WHERE tutor_id = ? AND fecha = ? AND hora = ? AND estado IN ('Pendiente', 'Aceptada')";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("iss", $tutor_id, $fecha, $hora);
$consulta->execute();
if ($consulta->get_result()->num_rows > 0) {
    volver_con_error($volver, "Ese horario ya no está disponible. Elige otra fecha u hora.");
}

// 6. Que el estudiante no tenga otra tutoria a la misma hora
$sql = "SELECT id FROM solicitudes WHERE estudiante_id = ? AND fecha = ? AND hora = ? AND estado IN ('Pendiente', 'Aceptada')";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("iss", $estudiante_id, $fecha, $hora);
$consulta->execute();
if ($consulta->get_result()->num_rows > 0) {
    volver_con_error($volver, "Ya tienes otra tutoría ese día a esa hora.");
}

// Todo bien: se guarda con estado Pendiente
$sql = "INSERT INTO solicitudes (estudiante_id, tutor_id, materia_id, fecha, hora, modalidad, motivo)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("iiissss", $estudiante_id, $tutor_id, $materia_id, $fecha, $hora, $modalidad, $motivo);
$consulta->execute();

guardar_registro($conexion, $estudiante_id, "Nueva solicitud de tutoría para el " . $fecha . " a las " . $hora);
volver_con_mensaje("../solicitudes.php", "Tu solicitud se envió y está pendiente de respuesta.");

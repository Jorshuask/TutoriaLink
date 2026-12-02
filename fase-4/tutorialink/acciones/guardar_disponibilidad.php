<?php
// Guarda el horario del tutor.
// Cada casilla marcada llega como "dia_hora", por ejemplo 1_14:00 (lunes a las 14:00).
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("tutor"), "../");

$tutor_id = $_SESSION["usuario_id"];

$franjas = array();
if (isset($_POST["franjas"])) {
    $franjas = $_POST["franjas"];
}

if (count($franjas) == 0) {
    volver_con_error("../disponibilidad.php", "Marca al menos un día y una hora.");
}

// Se borra la disponibilidad anterior y se guarda la nueva.
$sql = "DELETE FROM disponibilidad WHERE tutor_id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $tutor_id);
$consulta->execute();

$sql = "INSERT INTO disponibilidad (tutor_id, dia, hora) VALUES (?, ?, ?)";
$consulta = $conexion->prepare($sql);

$guardadas = 0;
foreach ($franjas as $franja) {
    $partes = explode("_", $franja);
    if (count($partes) != 2) {
        continue;
    }
    $dia = (int) $partes[0];
    $hora = $partes[1];

    // El dia va de 1 (lunes) a 7 (domingo) y la hora debe venir como 14:00.
    if ($dia < 1 || $dia > 7) {
        continue;
    }
    if (strlen($hora) != 5 || substr($hora, 2, 1) != ":") {
        continue;
    }

    $consulta->bind_param("iis", $tutor_id, $dia, $hora);
    $consulta->execute();
    $guardadas++;
}

guardar_registro($conexion, $tutor_id, "Actualizó su disponibilidad (" . $guardadas . " horarios)");
volver_con_mensaje("../disponibilidad.php", "Tu disponibilidad se guardó: " . $guardadas . " horarios.");

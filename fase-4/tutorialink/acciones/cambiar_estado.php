<?php
// Cambia el estado de una solicitud.
// El estudiante puede cancelar. El tutor puede aceptar o rechazar.
require "../comun/conexion.php";
require "../comun/funciones.php";
verificar_sesion(array("estudiante", "tutor"), "../");

$id = (int) $_POST["id"];
$accion = $_POST["accion"];
$usuario_id = $_SESSION["usuario_id"];
$rol = $_SESSION["rol"];

// Se busca la solicitud para revisar que exista y que sea de este usuario.
$sql = "SELECT * FROM solicitudes WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    volver_con_error("../solicitudes.php", "La solicitud no existe.");
}
$solicitud = $resultado->fetch_assoc();

$nuevo_estado = "";

if ($rol == "estudiante" && $accion == "cancelar") {
    if ($solicitud["estudiante_id"] != $usuario_id) {
        volver_con_error("../solicitudes.php", "Esa solicitud no es tuya.");
    }
    if ($solicitud["estado"] != "Pendiente" && $solicitud["estado"] != "Aceptada") {
        volver_con_error("../solicitudes.php", "Esa solicitud ya no se puede cancelar.");
    }
    $nuevo_estado = "Cancelada";
}

if ($rol == "tutor" && ($accion == "aceptar" || $accion == "rechazar")) {
    if ($solicitud["tutor_id"] != $usuario_id) {
        volver_con_error("../solicitudes.php", "Esa solicitud no es para ti.");
    }
    if ($solicitud["estado"] != "Pendiente") {
        volver_con_error("../solicitudes.php", "Esa solicitud ya fue respondida.");
    }

    if ($accion == "aceptar") {
        // No se pueden aceptar dos tutorias el mismo dia a la misma hora.
        $sql = "SELECT id FROM solicitudes WHERE tutor_id = ? AND fecha = ? AND hora = ? AND estado = 'Aceptada'";
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("iss", $usuario_id, $solicitud["fecha"], $solicitud["hora"]);
        $consulta->execute();
        if ($consulta->get_result()->num_rows > 0) {
            volver_con_error("../solicitudes.php", "Ya tienes otra tutoría aceptada a esa hora. Rechaza esta solicitud.");
        }
        $nuevo_estado = "Aceptada";
    } else {
        $nuevo_estado = "Rechazada";
    }
}

if ($nuevo_estado == "") {
    volver_con_error("../solicitudes.php", "No puedes hacer esa acción.");
}

$sql = "UPDATE solicitudes SET estado = ? WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("si", $nuevo_estado, $id);
$consulta->execute();

guardar_registro($conexion, $usuario_id, "Solicitud " . $id . " cambiada a " . $nuevo_estado);
volver_con_mensaje("../solicitudes.php", "La solicitud quedó " . strtolower($nuevo_estado) . ".");

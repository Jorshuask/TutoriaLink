<?php
// Tutorias aceptadas desde hoy en adelante, ordenadas por fecha.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante", "tutor"));

$lista = buscar_solicitudes($conexion, "AND s.estado = 'Aceptada' AND s.fecha >= CURDATE()", "s.fecha, s.hora");

$titulo = "Calendario";
require "plantillas/encabezado.php";
?>

<h1>Calendario de tutorías</h1>

<?php
if ($lista->num_rows == 0) {
    echo '<p class="tarjeta">No tienes tutorías confirmadas próximas.</p>';
}

// Se agrupan por fecha: cuando cambia la fecha se escribe un titulo nuevo.
$fecha_anterior = "";
$con_botones = false;
$nivel_titulo = 3;
while ($fila = $lista->fetch_assoc()) {
    if ($fila["fecha"] != $fecha_anterior) {
        $numero_dia = date("N", strtotime($fila["fecha"]));
        echo "<h2>" . nombre_dia($numero_dia) . " " . fecha_corta($fila["fecha"]) . "</h2>";
        $fecha_anterior = $fila["fecha"];
    }
    require "plantillas/tarjeta_solicitud.php";
}
?>

<?php require "plantillas/pie.php"; ?>

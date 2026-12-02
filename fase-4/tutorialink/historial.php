<?php
// Solicitudes que ya terminaron: realizadas, rechazadas o canceladas.
// El tutor tambien ve aqui las aceptadas que ya pasaron para registrar el seguimiento.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante", "tutor"));

if ($_SESSION["rol"] == "tutor") {
    $por_registrar = buscar_solicitudes($conexion, "AND s.estado = 'Aceptada' AND s.fecha <= CURDATE()", "s.fecha, s.hora");
    $titulo = "Seguimiento";
} else {
    $titulo = "Historial";
}

$terminadas = buscar_solicitudes($conexion, "AND s.estado IN ('Realizada', 'Rechazada', 'Cancelada')", "s.fecha DESC, s.hora DESC");

require "plantillas/encabezado.php";
?>

<h1><?php mostrar($titulo); ?></h1>

<?php
$nivel_titulo = 2;
if ($_SESSION["rol"] == "tutor") {
    $nivel_titulo = 3;
    echo "<h2>Tutorías por cerrar</h2>";
    if ($por_registrar->num_rows == 0) {
        echo '<p class="tarjeta">No tienes seguimientos pendientes.</p>';
    }
    $con_botones = true;
    while ($fila = $por_registrar->fetch_assoc()) {
        require "plantillas/tarjeta_solicitud.php";
    }
    echo "<h2>Tutorías terminadas</h2>";
}

if ($terminadas->num_rows == 0) {
    echo '<p class="tarjeta">Todavía no hay tutorías terminadas.</p>';
}
$con_botones = false;
while ($fila = $terminadas->fetch_assoc()) {
    require "plantillas/tarjeta_solicitud.php";
}
?>

<?php require "plantillas/pie.php"; ?>

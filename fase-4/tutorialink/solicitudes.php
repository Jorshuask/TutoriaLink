<?php
// Lista de solicitudes. El estudiante ve las que hizo y el tutor las que recibio.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante", "tutor"));

// Primero las pendientes y aceptadas, que son las que necesitan algo.
$lista = buscar_solicitudes($conexion, "AND s.estado IN ('Pendiente', 'Aceptada')", "s.fecha, s.hora");

if ($_SESSION["rol"] == "tutor") {
    $titulo = "Solicitudes recibidas";
} else {
    $titulo = "Mis solicitudes";
}
require "plantillas/encabezado.php";
?>

<h1><?php mostrar($titulo); ?></h1>
<p class="muted">Aquí están las solicitudes pendientes y aceptadas. Las terminadas están en el historial.</p>

<?php
if ($lista->num_rows == 0) {
    echo '<p class="tarjeta">Todavía no hay solicitudes en esta sección.</p>';
}

$con_botones = true;
while ($fila = $lista->fetch_assoc()) {
    require "plantillas/tarjeta_solicitud.php";
}
?>

<?php require "plantillas/pie.php"; ?>

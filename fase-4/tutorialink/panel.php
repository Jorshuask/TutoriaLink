<?php
// Panel de inicio. Muestra cosas distintas segun el rol.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante", "tutor", "admin"));

$id = $_SESSION["usuario_id"];
$rol = $_SESSION["rol"];

if ($rol == "estudiante") {
    $pendientes = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE estudiante_id = ? AND estado = 'Pendiente'", $id);
    $proximas = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE estudiante_id = ? AND estado = 'Aceptada' AND fecha >= CURDATE()", $id);
    $realizadas = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE estudiante_id = ? AND estado = 'Realizada'", $id);
    $lista = buscar_solicitudes($conexion, "AND s.estado = 'Aceptada' AND s.fecha >= CURDATE()", "s.fecha, s.hora LIMIT 3");
}

if ($rol == "tutor") {
    $pendientes = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE tutor_id = ? AND estado = 'Pendiente'", $id);
    $proximas = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE tutor_id = ? AND estado = 'Aceptada' AND fecha >= CURDATE()", $id);
    $sin_seguimiento = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE tutor_id = ? AND estado = 'Aceptada' AND fecha < CURDATE()", $id);
    $lista = buscar_solicitudes($conexion, "AND s.estado = 'Pendiente'", "s.fecha, s.hora LIMIT 3");
}

if ($rol == "admin") {
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM usuarios WHERE activo = 1");
    $fila = $resultado->fetch_assoc();
    $usuarios_activos = $fila["total"];

    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM materias WHERE activa = 1");
    $fila = $resultado->fetch_assoc();
    $materias_activas = $fila["total"];

    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM solicitudes");
    $fila = $resultado->fetch_assoc();
    $total_solicitudes = $fila["total"];
    $ultimos = $conexion->query("SELECT r.accion, r.fecha, u.nombre FROM registros r LEFT JOIN usuarios u ON u.id = r.usuario_id ORDER BY r.id DESC LIMIT 5");
}

$titulo = "Panel";
require "plantillas/encabezado.php";
?>

<h1>Hola, <?php mostrar($_SESSION["nombre"]); ?></h1>

<?php if ($rol == "estudiante") { ?>
    <div class="stats">
        <div class="tarjeta"><b><?php echo $pendientes; ?></b> solicitudes esperando respuesta</div>
        <div class="tarjeta"><b><?php echo $proximas; ?></b> tutorías próximas</div>
        <div class="tarjeta"><b><?php echo $realizadas; ?></b> tutorías realizadas</div>
    </div>
    <p><a class="btn" href="buscar.php">Buscar un tutor</a></p>
    <h2>Próximas tutorías</h2>
<?php } ?>

<?php if ($rol == "tutor") { ?>
    <div class="stats">
        <div class="tarjeta"><b><?php echo $pendientes; ?></b> solicitudes por responder</div>
        <div class="tarjeta"><b><?php echo $proximas; ?></b> tutorías próximas</div>
        <div class="tarjeta"><b><?php echo $sin_seguimiento; ?></b> seguimientos por registrar</div>
    </div>
    <h2>Solicitudes por responder</h2>
<?php } ?>

<?php
if ($rol == "estudiante" || $rol == "tutor") {
    if ($lista->num_rows == 0) {
        echo '<p class="tarjeta">No hay nada pendiente por ahora.</p>';
    }
    $con_botones = false;
    $nivel_titulo = 3;
    while ($fila = $lista->fetch_assoc()) {
        require "plantillas/tarjeta_solicitud.php";
    }
    echo '<p><a href="solicitudes.php">Ver todas las solicitudes</a></p>';
}
?>

<?php if ($rol == "admin") { ?>
    <div class="stats">
        <div class="tarjeta"><b><?php echo $usuarios_activos; ?></b> usuarios activos</div>
        <div class="tarjeta"><b><?php echo $materias_activas; ?></b> materias activas</div>
        <div class="tarjeta"><b><?php echo $total_solicitudes; ?></b> solicitudes en total</div>
    </div>
    <h2>Últimos movimientos</h2>
    <?php
    while ($registro = $ultimos->fetch_assoc()) {
        $quien = $registro["nombre"];
        if ($quien == null) {
            $quien = "Sistema";
        }
    ?>
        <p class="tarjeta">
            <?php mostrar($registro["accion"]); ?>.
            <?php mostrar($quien); ?>, <?php echo $registro["fecha"]; ?>
        </p>
    <?php } ?>
    <p><a href="registros.php">Ver todos los registros</a></p>
<?php } ?>

<?php require "plantillas/pie.php"; ?>

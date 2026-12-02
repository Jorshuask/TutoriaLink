<?php
// Perfil publico de un tutor: quien es, que materias da y cuando atiende.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante"));

$tutor_id = 0;
if (isset($_GET["id"])) {
    $tutor_id = (int) $_GET["id"];
}

$sql = "SELECT id, nombre, correo, descripcion FROM usuarios WHERE id = ? AND rol = 'tutor' AND activo = 1";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $tutor_id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    volver_con_error("buscar.php", "Ese tutor no existe o no está disponible.");
}
$tutor = $resultado->fetch_assoc();

$materias = materias_del_tutor($conexion, $tutor_id);
$horario = horario_del_tutor($conexion, $tutor_id);

// Tutorias que ya dio este tutor, para que el estudiante tenga una idea de su experiencia.
$realizadas = contar($conexion, "SELECT COUNT(*) FROM solicitudes WHERE tutor_id = ? AND estado = 'Realizada'", $tutor_id);

$titulo = "Perfil de " . $tutor["nombre"];
require "plantillas/encabezado.php";
?>

<p><a href="buscar.php">Volver a la búsqueda</a></p>

<article class="tarjeta">
    <div class="res">
        <div class="foto" aria-hidden="true"><?php mostrar(mb_substr($tutor["nombre"], 0, 1)); ?></div>
        <div class="info">
            <h1><?php mostrar($tutor["nombre"]); ?></h1>
            <p class="muted"><?php mostrar($tutor["descripcion"]); ?></p>
        </div>
    </div>

    <h2>Materias</h2>
    <ul class="chips">
        <?php foreach ($materias as $materia) { ?>
            <li class="chip"><?php mostrar($materia["nombre"]); ?></li>
        <?php } ?>
    </ul>

    <h2>Horario</h2>
    <p><?php echo $horario; ?></p>
    <p class="muted">Tutorías realizadas en TutoríaLink: <?php echo $realizadas; ?></p>

    <div class="acciones">
        <a class="btn" href="solicitar.php?tutor=<?php echo $tutor["id"]; ?>">Solicitar tutoría</a>
    </div>
</article>

<?php require "plantillas/pie.php"; ?>

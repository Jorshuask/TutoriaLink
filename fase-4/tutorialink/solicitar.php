<?php
// Formulario para pedir una tutoria a un tutor.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante"));

$tutor_id = 0;
if (isset($_GET["tutor"])) {
    $tutor_id = (int) $_GET["tutor"];
}

$sql = "SELECT id, nombre FROM usuarios WHERE id = ? AND rol = 'tutor' AND activo = 1";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $tutor_id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    volver_con_error("buscar.php", "Primero elige un tutor.");
}
$tutor = $resultado->fetch_assoc();

$materias = materias_del_tutor($conexion, $tutor_id);
$horario = horario_del_tutor($conexion, $tutor_id);
$horas = horas_del_tutor($conexion, $tutor_id);

$titulo = "Solicitar tutoría";
require "plantillas/encabezado.php";
?>

<h1>Solicitar tutoría</h1>
<p>Tutor: <strong><?php mostrar($tutor["nombre"]); ?></strong></p>

<?php if (count($materias) == 0 || count($horas) == 0) { ?>
    <p class="tarjeta">Este tutor todavía no tiene materias u horario. Elige otro tutor.</p>
<?php } else { ?>

<form class="tarjeta formulario" action="acciones/guardar_solicitud.php" method="post">
    <input type="hidden" name="tutor_id" value="<?php echo $tutor["id"]; ?>">

    <label for="materia">Materia</label>
    <select id="materia" name="materia_id" required>
        <?php foreach ($materias as $materia) { ?>
            <option value="<?php echo $materia["id"]; ?>"><?php mostrar($materia["nombre"]); ?></option>
        <?php } ?>
    </select>

    <label for="fecha">Fecha</label>
    <input id="fecha" name="fecha" type="date" min="<?php echo date("Y-m-d"); ?>" required aria-describedby="diasAyuda">
    <p id="diasAyuda" class="muted">Este tutor atiende: <?php echo $horario; ?>.</p>

    <label for="hora">Hora</label>
    <select id="hora" name="hora" required aria-describedby="diasAyuda">
        <?php foreach ($horas as $hora) { ?>
            <option value="<?php echo $hora; ?>"><?php echo $hora; ?></option>
        <?php } ?>
    </select>

    <label for="modalidad">Modalidad</label>
    <select id="modalidad" name="modalidad">
        <option value="Virtual">Virtual</option>
        <option value="Presencial">Presencial</option>
    </select>

    <label for="motivo">Motivo de la tutoría</label>
    <textarea id="motivo" name="motivo" minlength="10" maxlength="500" required aria-describedby="motivoAyuda"></textarea>
    <p id="motivoAyuda" class="muted">Escribe entre 10 y 500 caracteres.</p>

    <div class="acciones">
        <button class="btn" type="submit">Enviar solicitud</button>
        <a class="btn sec" href="buscar.php">Cancelar</a>
    </div>
</form>

<?php } ?>

<?php require "plantillas/pie.php"; ?>

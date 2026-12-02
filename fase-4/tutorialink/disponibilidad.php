<?php
// El tutor marca en una cuadricula los dias y horas en que puede dar tutorias.
// Cada casilla es una franja: por ejemplo lunes a las 14:00.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("tutor"));

$tutor_id = $_SESSION["usuario_id"];
$mis_franjas = franjas_del_tutor($conexion, $tutor_id);

// Horas que se ofrecen: de 7 de la manana a 8 de la noche.
$horas_posibles = array();
for ($h = 7; $h <= 20; $h++) {
    if ($h < 10) {
        $horas_posibles[] = "0" . $h . ":00";
    } else {
        $horas_posibles[] = $h . ":00";
    }
}

$titulo = "Disponibilidad";
require "plantillas/encabezado.php";
?>

<h1>Mi disponibilidad</h1>
<p class="intro-formulario">Marca cada día y hora en que puedes dar tutorías. Puedes tener horas distintas cada día. Los estudiantes solo podrán pedirte tutorías en las casillas marcadas.</p>

<p class="muted">Tu horario actual: <?php echo horario_del_tutor($conexion, $tutor_id); ?>.</p>

<form class="ajustes" action="acciones/guardar_disponibilidad.php" method="post">
    <div class="tabla-horario-contenedor">
        <table class="tabla-horario">
            <caption class="oculto">Horario semanal: marca las horas de cada día</caption>
            <thead>
                <tr>
                    <th scope="col">Hora</th>
                    <?php for ($dia = 1; $dia <= 6; $dia++) { ?>
                        <th scope="col"><?php echo nombre_dia($dia); ?></th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horas_posibles as $hora) { ?>
                    <tr>
                        <th scope="row"><?php echo $hora; ?></th>
                        <?php
                        for ($dia = 1; $dia <= 6; $dia++) {
                            $valor = $dia . "_" . $hora;
                            $nombre = nombre_dia($dia) . " a las " . $hora;
                        ?>
                            <td>
                                <label class="casilla">
                                    <?php if (in_array($valor, $mis_franjas)) { ?>
                                        <input type="checkbox" name="franjas[]" value="<?php echo $valor; ?>" checked>
                                    <?php } else { ?>
                                        <input type="checkbox" name="franjas[]" value="<?php echo $valor; ?>">
                                    <?php } ?>
                                    <span class="oculto"><?php echo $nombre; ?></span>
                                </label>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="pie-formulario">
        <button class="btn" type="submit">Guardar disponibilidad</button>
    </div>
</form>

<?php require "plantillas/pie.php"; ?>

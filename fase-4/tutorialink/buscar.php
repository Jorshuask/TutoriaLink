<?php
// El estudiante busca tutores por materia y por dia.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante"));

// Los filtros llegan por la URL (metodo GET). 0 significa "cualquiera".
$materia_id = 0;
$dia = 0;
if (isset($_GET["materia"])) {
    $materia_id = (int) $_GET["materia"];
}
if (isset($_GET["dia"])) {
    $dia = (int) $_GET["dia"];
}

// Materias para llenar el filtro.
$materias = $conexion->query("SELECT id, nombre FROM materias WHERE activa = 1 ORDER BY nombre");

// Consulta de tutores. Se le agregan partes segun los filtros elegidos.
$sql = "SELECT DISTINCT u.id, u.nombre, u.descripcion FROM usuarios u
        JOIN tutor_materia tm ON tm.tutor_id = u.id
        JOIN materias m ON m.id = tm.materia_id
        WHERE u.rol = 'tutor' AND u.activo = 1 AND m.activa = 1";

if ($materia_id > 0) {
    $sql = $sql . " AND m.id = ?";
}
if ($dia > 0) {
    $sql = $sql . " AND u.id IN (SELECT tutor_id FROM disponibilidad WHERE dia = ?)";
}
$sql = $sql . " ORDER BY u.nombre";

$consulta = $conexion->prepare($sql);
if ($materia_id > 0 && $dia > 0) {
    $consulta->bind_param("ii", $materia_id, $dia);
} else if ($materia_id > 0) {
    $consulta->bind_param("i", $materia_id);
} else if ($dia > 0) {
    $consulta->bind_param("i", $dia);
}
$consulta->execute();
$tutores = $consulta->get_result();

$titulo = "Buscar tutores";
require "plantillas/encabezado.php";
?>

<h1>Buscar tutores</h1>

<div class="layout">
    <form class="tarjeta" action="buscar.php" method="get">
        <h2>Filtros</h2>
        <label for="materia">Materia</label>
        <select id="materia" name="materia">
            <option value="0">Todas</option>
            <?php while ($materia = $materias->fetch_assoc()) { ?>
                <?php if ($materia["id"] == $materia_id) { ?>
                    <option value="<?php echo $materia["id"]; ?>" selected><?php mostrar($materia["nombre"]); ?></option>
                <?php } else { ?>
                    <option value="<?php echo $materia["id"]; ?>"><?php mostrar($materia["nombre"]); ?></option>
                <?php } ?>
            <?php } ?>
        </select>

        <label for="dia">Día</label>
        <select id="dia" name="dia">
            <option value="0">Cualquiera</option>
            <?php for ($i = 1; $i <= 6; $i++) { ?>
                <?php if ($i == $dia) { ?>
                    <option value="<?php echo $i; ?>" selected><?php echo nombre_dia($i); ?></option>
                <?php } else { ?>
                    <option value="<?php echo $i; ?>"><?php echo nombre_dia($i); ?></option>
                <?php } ?>
            <?php } ?>
        </select>

        <button class="btn" type="submit">Buscar</button>
    </form>

    <section aria-labelledby="tituloResultados">
        <h2 id="tituloResultados"><?php echo $tutores->num_rows; ?> tutores encontrados</h2>

        <?php if ($tutores->num_rows == 0) { ?>
            <p class="tarjeta">No encontramos tutores con esos filtros. Prueba con otra materia u otro día.</p>
        <?php } ?>

        <?php
        while ($tutor = $tutores->fetch_assoc()) {
            $sus_materias = materias_del_tutor($conexion, $tutor["id"]);
            $su_horario = horario_del_tutor($conexion, $tutor["id"]);
        ?>
            <article class="tarjeta res">
                <div class="foto" aria-hidden="true"><?php mostrar(mb_substr($tutor["nombre"], 0, 1)); ?></div>
                <div class="info">
                    <h3><?php mostrar($tutor["nombre"]); ?></h3>
                    <p class="muted"><?php mostrar($tutor["descripcion"]); ?></p>
                    <ul class="chips" aria-label="Materias">
                        <?php foreach ($sus_materias as $materia) { ?>
                            <li class="chip"><?php mostrar($materia["nombre"]); ?></li>
                        <?php } ?>
                    </ul>
                    <p class="muted">Horario: <?php echo $su_horario; ?>.</p>
                </div>
                <div class="acciones">
                    <a class="btn sec" href="perfil_tutor.php?id=<?php echo $tutor["id"]; ?>">Ver perfil<span class="oculto"> de <?php mostrar($tutor["nombre"]); ?></span></a>
                    <a class="btn" href="solicitar.php?tutor=<?php echo $tutor["id"]; ?>">Solicitar<span class="oculto"> tutoría con <?php mostrar($tutor["nombre"]); ?></span></a>
                </div>
            </article>
        <?php } ?>
    </section>
</div>

<?php require "plantillas/pie.php"; ?>

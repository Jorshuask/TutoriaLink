<?php
// Datos de la cuenta. El tutor ademas elige aqui sus materias.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("estudiante", "tutor", "admin"));

$id = $_SESSION["usuario_id"];

$sql = "SELECT nombre, correo, descripcion FROM usuarios WHERE id = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id);
$consulta->execute();
$usuario = $consulta->get_result()->fetch_assoc();

// Para el tutor: todas las materias activas y cuales ya tiene marcadas.
if ($_SESSION["rol"] == "tutor") {
    $todas_las_materias = $conexion->query("SELECT id, nombre FROM materias WHERE activa = 1 ORDER BY nombre");
    $mis_materias = array();
    foreach (materias_del_tutor($conexion, $id) as $materia) {
        $mis_materias[] = $materia["id"];
    }
}

$titulo = "Mi perfil";
require "plantillas/encabezado.php";
?>

<h1>Mi perfil</h1>

<div class="ajustes">
    <form class="seccion-formulario" action="acciones/guardar_perfil.php" method="post">
        <h2>Datos personales</h2>
        <div class="datos-perfil">
            <div class="campo-perfil">
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" maxlength="100" required value="<?php mostrar($usuario["nombre"]); ?>">
            </div>
            <div class="campo-perfil">
                <label for="correo">Correo</label>
                <input id="correo" name="correo" type="email" maxlength="100" required value="<?php mostrar($usuario["correo"]); ?>">
            </div>
            <div class="campo-perfil biografia">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" maxlength="255" aria-describedby="descripcionAyuda"><?php mostrar($usuario["descripcion"]); ?></textarea>
                <p id="descripcionAyuda" class="muted">Por ejemplo tu carrera y año. Los estudiantes la ven en tu perfil si eres tutor.</p>
            </div>
        </div>
        <button class="btn" type="submit">Guardar datos</button>
    </form>

    <?php if ($_SESSION["rol"] == "tutor") { ?>
        <form class="seccion-formulario" action="acciones/guardar_materias_tutor.php" method="post">
            <fieldset class="seccion-formulario">
                <legend>Materias que puedo dar</legend>
                <div class="opciones">
                    <?php while ($materia = $todas_las_materias->fetch_assoc()) { ?>
                        <label>
                            <?php if (in_array($materia["id"], $mis_materias)) { ?>
                                <input type="checkbox" name="materias[]" value="<?php echo $materia["id"]; ?>" checked>
                            <?php } else { ?>
                                <input type="checkbox" name="materias[]" value="<?php echo $materia["id"]; ?>">
                            <?php } ?>
                            <?php mostrar($materia["nombre"]); ?>
                        </label>
                    <?php } ?>
                </div>
            </fieldset>
            <button class="btn" type="submit">Guardar materias</button>
        </form>
    <?php } ?>

    <form class="seccion-formulario" action="acciones/cambiar_clave.php" method="post">
        <fieldset class="seccion-formulario">
            <legend>Cambiar contraseña</legend>
            <div class="datos-perfil">
                <div class="campo-perfil">
                    <label for="actual">Contraseña actual</label>
                    <input id="actual" name="actual" type="password" autocomplete="current-password" required>
                </div>
                <div class="campo-perfil">
                    <label for="nueva">Contraseña nueva</label>
                    <input id="nueva" name="nueva" type="password" autocomplete="new-password" minlength="6" required aria-describedby="nuevaAyuda">
                    <p id="nuevaAyuda" class="muted">Mínimo 6 caracteres.</p>
                </div>
            </div>
        </fieldset>
        <button class="btn sec" type="submit">Cambiar contraseña</button>
    </form>
</div>

<?php require "plantillas/pie.php"; ?>

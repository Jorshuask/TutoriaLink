<?php
// Catalogo de materias. El administrador agrega, renombra, activa o desactiva.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("admin"));

// Cuantos tutores tiene cada materia, para que el admin lo sepa antes de desactivarla.
$sql = "SELECT m.id, m.nombre, m.activa, COUNT(tm.id) AS tutores
        FROM materias m
        LEFT JOIN tutor_materia tm ON tm.materia_id = m.id
        GROUP BY m.id, m.nombre, m.activa
        ORDER BY m.nombre";
$materias = $conexion->query($sql);

$titulo = "Materias";
require "plantillas/encabezado.php";
?>

<h1>Materias</h1>

<form class="tarjeta formulario" action="acciones/guardar_materia.php" method="post">
    <h2>Agregar materia</h2>
    <label for="nombre">Nombre de la materia</label>
    <input id="nombre" name="nombre" maxlength="100" required>
    <button class="btn" type="submit">Agregar</button>
</form>

<h2>Catálogo</h2>
<?php while ($materia = $materias->fetch_assoc()) { ?>
    <article class="tarjeta">
        <form class="fila-materia" action="acciones/guardar_materia.php" method="post">
            <input type="hidden" name="id" value="<?php echo $materia["id"]; ?>">
            <label for="materia<?php echo $materia["id"]; ?>">Nombre</label>
            <input id="materia<?php echo $materia["id"]; ?>" name="nombre" maxlength="100" required value="<?php mostrar($materia["nombre"]); ?>">
            <button class="btn sec" type="submit" aria-label="Guardar nombre de <?php mostrar($materia["nombre"]); ?>">Guardar nombre</button>
        </form>

        <p>
            <?php if ($materia["activa"] == 1) { ?>
                <span class="estado ok"><span class="oculto">Estado: </span>Activa</span>
            <?php } else { ?>
                <span class="estado no"><span class="oculto">Estado: </span>Inactiva</span>
            <?php } ?>
            <span class="muted"><?php echo $materia["tutores"]; ?> tutores la dan</span>
        </p>

        <form action="acciones/cambiar_materia.php" method="post">
            <input type="hidden" name="id" value="<?php echo $materia["id"]; ?>">
            <?php if ($materia["activa"] == 1) { ?>
                <button class="btn peligro" type="submit" aria-label="Desactivar <?php mostrar($materia["nombre"]); ?>">Desactivar</button>
            <?php } else { ?>
                <button class="btn" type="submit" aria-label="Activar <?php mostrar($materia["nombre"]); ?>">Activar</button>
            <?php } ?>
        </form>
    </article>
<?php } ?>

<?php require "plantillas/pie.php"; ?>

<?php
// Tarjeta que muestra una solicitud. La usan solicitudes, calendario, historial y panel.
// Necesita la variable $fila con los datos de la solicitud
// y la variable $con_botones para saber si se muestran los botones.
// $nivel_titulo dice si el titulo de la tarjeta es h2 o h3. Es h3 cuando la tarjeta
// va debajo de un subtitulo h2 (por ejemplo una fecha del calendario), asi los lectores
// de pantalla entienden el orden de la pagina.
$rol = $_SESSION["rol"];
$descripcion = $fila["materia"] . ", " . fecha_corta($fila["fecha"]) . " a las " . hora_corta($fila["hora"]);

if (!isset($nivel_titulo)) {
    $nivel_titulo = 2;
}
$titulo_tarjeta = "h" . $nivel_titulo;
$subtitulo_tarjeta = "h" . ($nivel_titulo + 1);
?>
<article class="tarjeta">
    <<?php echo $titulo_tarjeta; ?> class="titulo-tarjeta">
        <?php if ($rol == "tutor") { ?>
            <?php mostrar($fila["materia"]); ?> con <?php mostrar($fila["estudiante"]); ?>
        <?php } else { ?>
            <?php mostrar($fila["materia"]); ?> con <?php mostrar($fila["tutor"]); ?>
        <?php } ?>
    </<?php echo $titulo_tarjeta; ?>>

    <p><?php echo fecha_corta($fila["fecha"]); ?> a las <?php echo hora_corta($fila["hora"]); ?>, <?php mostrar($fila["modalidad"]); ?></p>
    <span class="<?php echo clase_estado($fila["estado"]); ?>"><span class="oculto">Estado: </span><?php mostrar($fila["estado"]); ?></span>
    <p><span class="oculto">Motivo: </span><?php mostrar($fila["motivo"]); ?></p>

    <?php if ($con_botones) { ?>
        <div class="acciones">
            <?php if ($rol == "estudiante" && ($fila["estado"] == "Pendiente" || $fila["estado"] == "Aceptada")) { ?>
                <form action="acciones/cambiar_estado.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
                    <input type="hidden" name="accion" value="cancelar">
                    <button class="btn peligro" type="submit" aria-label="Cancelar solicitud de <?php mostrar($descripcion); ?>">Cancelar solicitud</button>
                </form>
            <?php } ?>

            <?php if ($rol == "tutor" && $fila["estado"] == "Pendiente") { ?>
                <form action="acciones/cambiar_estado.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
                    <input type="hidden" name="accion" value="aceptar">
                    <button class="btn" type="submit" aria-label="Aceptar <?php mostrar($descripcion); ?>">Aceptar</button>
                </form>
                <form action="acciones/cambiar_estado.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
                    <input type="hidden" name="accion" value="rechazar">
                    <button class="btn peligro" type="submit" aria-label="Rechazar <?php mostrar($descripcion); ?>">Rechazar</button>
                </form>
            <?php } ?>
        </div>

        <?php
        // El seguimiento solo se puede escribir el dia de la tutoria o despues.
        if ($rol == "tutor" && $fila["estado"] == "Aceptada" && $fila["fecha"] <= date("Y-m-d")) {
        ?>
            <form class="seguimiento" action="acciones/guardar_seguimiento.php" method="post">
                <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
                <label for="resumen<?php echo $fila["id"]; ?>">Resumen y recomendaciones de la tutoría<span class="oculto"> de <?php mostrar($descripcion); ?></span></label>
                <textarea id="resumen<?php echo $fila["id"]; ?>" name="resumen" minlength="10" maxlength="1000" required aria-describedby="resumenAyuda<?php echo $fila["id"]; ?>"></textarea>
                <p id="resumenAyuda<?php echo $fila["id"]; ?>" class="muted">Escribe entre 10 y 1000 caracteres. Al guardar, la tutoría queda como Realizada.</p>
                <button class="btn" type="submit">Guardar seguimiento y finalizar<span class="oculto"> la tutoría de <?php mostrar($descripcion); ?></span></button>
            </form>
        <?php } ?>
    <?php } ?>

    <?php if ($fila["resumen"] != null) { ?>
        <div class="detalle">
            <<?php echo $subtitulo_tarjeta; ?>>Seguimiento del tutor</<?php echo $subtitulo_tarjeta; ?>>
            <p><?php mostrar($fila["resumen"]); ?></p>
        </div>
    <?php } ?>
</article>

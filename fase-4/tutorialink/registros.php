<?php
// Bitacora del sistema: las ultimas 100 acciones.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("admin"));

$sql = "SELECT r.accion, r.fecha, u.nombre, u.rol
        FROM registros r
        LEFT JOIN usuarios u ON u.id = r.usuario_id
        ORDER BY r.id DESC
        LIMIT 100";
$registros = $conexion->query($sql);

$titulo = "Registros";
require "plantillas/encabezado.php";
?>

<h1>Registros del sistema</h1>
<p class="muted">Las últimas 100 acciones, de la más nueva a la más vieja.</p>

<div class="tabla-contenedor">
    <table class="tabla">
        <caption class="oculto">Últimas acciones del sistema</caption>
        <thead>
            <tr>
                <th scope="col">Fecha</th>
                <th scope="col">Usuario</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($registro = $registros->fetch_assoc()) { ?>
                <tr>
                    <td data-etiqueta="Fecha"><?php echo $registro["fecha"]; ?></td>
                    <td data-etiqueta="Usuario">
                        <?php
                        if ($registro["nombre"] == null) {
                            echo "Sistema";
                        } else {
                            mostrar($registro["nombre"] . " (" . $registro["rol"] . ")");
                        }
                        ?>
                    </td>
                    <td data-etiqueta="Acción"><?php mostrar($registro["accion"]); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php require "plantillas/pie.php"; ?>

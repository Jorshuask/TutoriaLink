<?php
// El administrador ve todas las cuentas y puede activarlas o desactivarlas.
require "comun/conexion.php";
require "comun/funciones.php";
verificar_sesion(array("admin"));

// Busqueda opcional por nombre o correo.
$buscar = "";
if (isset($_GET["buscar"])) {
    $buscar = trim($_GET["buscar"]);
}

$texto = "%" . $buscar . "%";
$sql = "SELECT id, nombre, correo, rol, activo FROM usuarios WHERE nombre LIKE ? OR correo LIKE ? ORDER BY rol, nombre";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("ss", $texto, $texto);
$consulta->execute();
$usuarios = $consulta->get_result();

$titulo = "Usuarios";
require "plantillas/encabezado.php";
?>

<h1>Usuarios</h1>

<form class="buscador" action="usuarios.php" method="get">
    <label for="buscar">Buscar por nombre o correo</label>
    <input id="buscar" name="buscar" value="<?php mostrar($buscar); ?>">
    <button class="btn" type="submit">Buscar</button>
</form>

<div class="tabla-contenedor">
    <table class="tabla">
        <caption class="oculto">Usuarios registrados</caption>
        <thead>
            <tr>
                <th scope="col">Nombre</th>
                <th scope="col">Correo</th>
                <th scope="col">Rol</th>
                <th scope="col">Estado</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($usuario = $usuarios->fetch_assoc()) { ?>
                <tr>
                    <td data-etiqueta="Nombre"><?php mostrar($usuario["nombre"]); ?></td>
                    <td data-etiqueta="Correo"><?php mostrar($usuario["correo"]); ?></td>
                    <td data-etiqueta="Rol"><?php mostrar(ucfirst($usuario["rol"])); ?></td>
                    <td data-etiqueta="Estado">
                        <?php if ($usuario["activo"] == 1) { ?>
                            <span class="estado ok">Activo</span>
                        <?php } else { ?>
                            <span class="estado no">Inactivo</span>
                        <?php } ?>
                    </td>
                    <td data-etiqueta="Acción">
                        <?php if ($usuario["id"] == $_SESSION["usuario_id"]) { ?>
                            <span class="muted">Tu cuenta</span>
                        <?php } else { ?>
                            <form action="acciones/cambiar_usuario.php" method="post">
                                <input type="hidden" name="id" value="<?php echo $usuario["id"]; ?>">
                                <?php if ($usuario["activo"] == 1) { ?>
                                    <button class="btn peligro" type="submit" aria-label="Desactivar a <?php mostrar($usuario["nombre"]); ?>">Desactivar</button>
                                <?php } else { ?>
                                    <button class="btn sec" type="submit" aria-label="Activar a <?php mostrar($usuario["nombre"]); ?>">Activar</button>
                                <?php } ?>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php require "plantillas/pie.php"; ?>

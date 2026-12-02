<?php
// Instrucciones de uso segun el rol.
require "comun/funciones.php";
verificar_sesion(array("estudiante", "tutor", "admin"));

$titulo = "Ayuda";
require "plantillas/encabezado.php";
?>

<h1>Ayuda</h1>

<?php if ($_SESSION["rol"] == "estudiante") { ?>
    <article class="tarjeta">
        <h2>Cómo pedir una tutoría</h2>
        <ol>
            <li>Entra a Buscar tutores y filtra por materia o por día.</li>
            <li>Abre el perfil del tutor para ver sus días y horas.</li>
            <li>Pulsa Solicitar, elige la fecha, la hora y escribe el motivo.</li>
            <li>La solicitud queda Pendiente hasta que el tutor la acepte o la rechace.</li>
            <li>Las tutorías aceptadas aparecen en el Calendario. Puedes cancelarlas desde Mis solicitudes.</li>
        </ol>
    </article>
<?php } ?>

<?php if ($_SESSION["rol"] == "tutor") { ?>
    <article class="tarjeta">
        <h2>Cómo atender solicitudes</h2>
        <ol>
            <li>En Disponibilidad marca los días y horas en que puedes dar tutorías.</li>
            <li>En Mi perfil y materias marca las materias que dominas.</li>
            <li>En Solicitudes acepta o rechaza lo que te piden.</li>
            <li>Después de dar la tutoría, en Seguimiento escribe el resumen para cerrarla.</li>
        </ol>
    </article>
<?php } ?>

<?php if ($_SESSION["rol"] == "admin") { ?>
    <article class="tarjeta">
        <h2>Tareas del administrador</h2>
        <ol>
            <li>En Usuarios puedes buscar cuentas y activarlas o desactivarlas.</li>
            <li>En Materias puedes agregar, renombrar, activar o desactivar materias.</li>
            <li>En Registros ves lo último que pasó en el sistema.</li>
        </ol>
    </article>
<?php } ?>

<article class="tarjeta">
    <h2>Mensajes que puedes ver</h2>
    <ul>
        <li>Pendiente: el tutor todavía no responde.</li>
        <li>Aceptada: la tutoría está confirmada.</li>
        <li>Rechazada o Cancelada: la tutoría no se dará.</li>
        <li>Realizada: la tutoría terminó y tiene seguimiento del tutor.</li>
    </ul>
</article>

<?php require "plantillas/pie.php"; ?>

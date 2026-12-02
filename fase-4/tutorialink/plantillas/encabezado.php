<?php
// Parte de arriba de todas las paginas: logo, menu y mensajes.
// Antes de incluir este archivo la pagina debe tener la variable $titulo.
$hay_sesion = isset($_SESSION["usuario_id"]);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php mostrar($titulo); ?> en TutoríaLink</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <header class="topbar">
        <?php if ($hay_sesion) { ?>
            <a class="logo" href="panel.php" aria-label="TutoríaLink, ir al panel">
        <?php } else { ?>
            <a class="logo" href="index.php" aria-label="TutoríaLink, inicio">
        <?php } ?>
            <img src="img/logo-tutorialink.jpeg" alt="TutoríaLink" width="240" height="60">
        </a>

        <?php if ($hay_sesion) { ?>
            <button id="menu" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="navegacion"></button>
            <nav id="navegacion" class="menu" aria-label="Navegación principal">
                <?php
                // Cada rol ve solo los enlaces que le corresponden.
                if ($_SESSION["rol"] == "estudiante") {
                    enlace_menu("panel.php", "Panel");
                    enlace_menu("buscar.php", "Buscar tutores");
                    enlace_menu("solicitudes.php", "Mis solicitudes");
                    enlace_menu("calendario.php", "Calendario");
                    enlace_menu("historial.php", "Historial");
                    enlace_menu("mi_perfil.php", "Mi perfil");
                }
                if ($_SESSION["rol"] == "tutor") {
                    enlace_menu("panel.php", "Panel");
                    enlace_menu("disponibilidad.php", "Disponibilidad");
                    enlace_menu("solicitudes.php", "Solicitudes");
                    enlace_menu("calendario.php", "Calendario");
                    enlace_menu("historial.php", "Seguimiento");
                    enlace_menu("mi_perfil.php", "Mi perfil y materias");
                }
                if ($_SESSION["rol"] == "admin") {
                    enlace_menu("panel.php", "Resumen");
                    enlace_menu("usuarios.php", "Usuarios");
                    enlace_menu("materias.php", "Materias");
                    enlace_menu("registros.php", "Registros");
                    enlace_menu("mi_perfil.php", "Mi perfil");
                }
                enlace_menu("ayuda.php", "Ayuda");
                ?>
                <a href="acciones/cerrar_sesion.php">Cerrar sesión</a>
            </nav>
        <?php } ?>
    </header>

    <?php
    // Mensajes que dejo la accion anterior. Se muestran una sola vez.
    if (isset($_SESSION["mensaje"])) {
        echo '<div id="aviso" role="status">';
        mostrar($_SESSION["mensaje"]);
        echo '</div>';
        unset($_SESSION["mensaje"]);
    }
    if (isset($_SESSION["error"])) {
        echo '<div class="mensaje-error" role="alert">';
        mostrar($_SESSION["error"]);
        echo '</div>';
        unset($_SESSION["error"]);
    }
    ?>

    <main id="contenido" class="contenido" tabindex="-1">

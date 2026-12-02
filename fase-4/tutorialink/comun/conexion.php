<?php
// Conexion con la base de datos MySQL de XAMPP.
// En XAMPP el usuario es root y no tiene clave.
$servidor = "localhost";
$usuario_bd = "root";
$clave_bd = "";
$nombre_bd = "tutorialink";

$conexion = new mysqli($servidor, $usuario_bd, $clave_bd, $nombre_bd);

if ($conexion->connect_error) {
    die("No se pudo conectar con la base de datos. Revisa que MySQL este encendido en XAMPP.");
}

// Para que las tildes y la letra n con tilde se guarden bien.
$conexion->set_charset("utf8mb4");

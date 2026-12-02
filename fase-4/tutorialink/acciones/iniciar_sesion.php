<?php
// Recibe el formulario de index.php y revisa el correo y la clave.
require "../comun/conexion.php";
require "../comun/funciones.php";

$correo = trim($_POST["correo"]);
$clave = $_POST["clave"];

// Se busca al usuario por su correo.
$sql = "SELECT id, nombre, clave, rol, activo FROM usuarios WHERE correo = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("s", $correo);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    volver_con_error("../index.php", "El correo o la contraseña no son correctos.");
}

$usuario = $resultado->fetch_assoc();

// La clave se guardo cifrada con password_hash, por eso se compara con password_verify.
if (!password_verify($clave, $usuario["clave"])) {
    volver_con_error("../index.php", "El correo o la contraseña no son correctos.");
}

if ($usuario["activo"] == 0) {
    volver_con_error("../index.php", "Tu cuenta está desactivada. Habla con el administrador.");
}

// Todo bien: se guardan los datos en la sesion.
session_regenerate_id();
$_SESSION["usuario_id"] = $usuario["id"];
$_SESSION["nombre"] = $usuario["nombre"];
$_SESSION["rol"] = $usuario["rol"];

guardar_registro($conexion, $usuario["id"], "Inicio de sesión");
volver_con_mensaje("../panel.php", "Bienvenido, " . $usuario["nombre"] . ".");

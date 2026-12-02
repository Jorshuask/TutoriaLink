<?php
// Recibe el formulario de registro.php y crea el usuario.
require "../comun/conexion.php";
require "../comun/funciones.php";

$nombre = trim($_POST["nombre"]);
$correo = trim($_POST["correo"]);
$rol = $_POST["rol"];
$clave = $_POST["clave"];
$clave2 = $_POST["clave2"];

// Validaciones del lado del servidor. El HTML tambien valida, pero eso se puede saltar.
if ($nombre == "" || $correo == "") {
    volver_con_error("../registro.php", "Completa tu nombre y tu correo.");
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    volver_con_error("../registro.php", "El correo no es válido.");
}
if ($rol != "estudiante" && $rol != "tutor") {
    volver_con_error("../registro.php", "Elige un tipo de cuenta válido.");
}
if (strlen($clave) < 6) {
    volver_con_error("../registro.php", "La contraseña debe tener mínimo 6 caracteres.");
}
if ($clave != $clave2) {
    volver_con_error("../registro.php", "Las contraseñas no son iguales.");
}

// No pueden existir dos cuentas con el mismo correo.
$sql = "SELECT id FROM usuarios WHERE correo = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("s", $correo);
$consulta->execute();
if ($consulta->get_result()->num_rows > 0) {
    volver_con_error("../registro.php", "Ya existe una cuenta con ese correo.");
}

// La clave nunca se guarda tal cual: se guarda cifrada.
$clave_cifrada = password_hash($clave, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, correo, clave, rol) VALUES (?, ?, ?, ?)";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("ssss", $nombre, $correo, $clave_cifrada, $rol);
$consulta->execute();

$nuevo_id = $conexion->insert_id;
guardar_registro($conexion, $nuevo_id, "Nueva cuenta de " . $rol . ": " . $nombre);

volver_con_mensaje("../index.php", "Cuenta creada. Ya puedes iniciar sesión.");

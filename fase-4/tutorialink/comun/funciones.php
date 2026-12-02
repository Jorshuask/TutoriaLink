<?php
// Funciones que usan varias paginas.
// La sesion se inicia aqui para no repetir session_start en cada archivo.
session_start();

// Hora de Panama para que las fechas de PHP coincidan con las de MySQL.
date_default_timezone_set("America/Panama");

// Muestra un texto en la pagina de forma segura.
// htmlspecialchars evita que alguien meta codigo HTML o JavaScript en un formulario.
function mostrar($texto)
{
    echo htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
}

// Revisa que haya un usuario con sesion y que su rol pueda entrar a la pagina.
// $ruta se usa cuando el archivo esta dentro de la carpeta acciones.
function verificar_sesion($roles_permitidos, $ruta = "")
{
    if (!isset($_SESSION["usuario_id"])) {
        $_SESSION["error"] = "Debes iniciar sesión para entrar.";
        header("Location: " . $ruta . "index.php");
        exit;
    }

    if (!in_array($_SESSION["rol"], $roles_permitidos)) {
        $_SESSION["error"] = "No tienes permiso para entrar a esa sección.";
        header("Location: " . $ruta . "panel.php");
        exit;
    }
}

// Guarda en la tabla registros lo que hizo un usuario.
function guardar_registro($conexion, $usuario_id, $accion)
{
    $sql = "INSERT INTO registros (usuario_id, accion) VALUES (?, ?)";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("is", $usuario_id, $accion);
    $consulta->execute();
}

// Guarda un mensaje y manda al usuario a otra pagina.
function volver_con_mensaje($pagina, $mensaje)
{
    $_SESSION["mensaje"] = $mensaje;
    header("Location: " . $pagina);
    exit;
}

// Igual que la anterior pero el mensaje es de error.
function volver_con_error($pagina, $error)
{
    $_SESSION["error"] = $error;
    header("Location: " . $pagina);
    exit;
}

// Convierte el numero del dia (1 a 7) en su nombre.
function nombre_dia($numero)
{
    $dias = array(1 => "Lunes", 2 => "Martes", 3 => "Miércoles", 4 => "Jueves", 5 => "Viernes", 6 => "Sábado", 7 => "Domingo");
    return $dias[$numero];
}

// MySQL guarda la hora como 14:00:00. Aqui se deja como 14:00
function hora_corta($hora)
{
    return substr($hora, 0, 5);
}

// MySQL guarda la fecha como 2026-12-02. Aqui se deja como 02/12/2026
function fecha_corta($fecha)
{
    $partes = explode("-", $fecha);
    return $partes[2] . "/" . $partes[1] . "/" . $partes[0];
}

// Clase de CSS para pintar el estado de una solicitud.
function clase_estado($estado)
{
    if ($estado == "Pendiente") {
        return "estado pend";
    }
    if ($estado == "Rechazada" || $estado == "Cancelada") {
        return "estado no";
    }
    return "estado ok";
}

// Escribe un enlace del menu y marca el de la pagina actual.
function enlace_menu($archivo, $texto)
{
    $pagina_actual = basename($_SERVER["PHP_SELF"]);
    if ($pagina_actual == $archivo) {
        echo '<a href="' . $archivo . '" class="activo" aria-current="page">' . $texto . '</a>';
    } else {
        echo '<a href="' . $archivo . '">' . $texto . '</a>';
    }
}

// Trae las solicitudes del usuario que tiene la sesion abierta.
// Si es tutor trae las que recibio y si es estudiante las que hizo.
// $filtro es una parte extra del WHERE que escribe cada pagina, por ejemplo solo las aceptadas.
function buscar_solicitudes($conexion, $filtro, $orden)
{
    $sql = "SELECT s.*, m.nombre AS materia, e.nombre AS estudiante, t.nombre AS tutor
            FROM solicitudes s
            JOIN materias m ON m.id = s.materia_id
            JOIN usuarios e ON e.id = s.estudiante_id
            JOIN usuarios t ON t.id = s.tutor_id";

    if ($_SESSION["rol"] == "tutor") {
        $sql = $sql . " WHERE s.tutor_id = ?";
    } else {
        $sql = $sql . " WHERE s.estudiante_id = ?";
    }
    $sql = $sql . " " . $filtro . " ORDER BY " . $orden;

    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $_SESSION["usuario_id"]);
    $consulta->execute();
    return $consulta->get_result();
}

// Devuelve las materias activas que da un tutor (id y nombre).
function materias_del_tutor($conexion, $tutor_id)
{
    $sql = "SELECT m.id, m.nombre FROM tutor_materia tm
            JOIN materias m ON m.id = tm.materia_id
            WHERE tm.tutor_id = ? AND m.activa = 1
            ORDER BY m.nombre";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $tutor_id);
    $consulta->execute();
    $resultado = $consulta->get_result();

    $materias = array();
    while ($fila = $resultado->fetch_assoc()) {
        $materias[] = $fila;
    }
    return $materias;
}

// Devuelve los numeros de los dias en que atiende un tutor, sin repetir.
function dias_del_tutor($conexion, $tutor_id)
{
    $sql = "SELECT DISTINCT dia FROM disponibilidad WHERE tutor_id = ? ORDER BY dia";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $tutor_id);
    $consulta->execute();
    $resultado = $consulta->get_result();

    $dias = array();
    while ($fila = $resultado->fetch_assoc()) {
        $dias[] = $fila["dia"];
    }
    return $dias;
}

// Devuelve las horas en que atiende un tutor, sin repetir. Ejemplo: 14:00
function horas_del_tutor($conexion, $tutor_id)
{
    $sql = "SELECT DISTINCT hora FROM disponibilidad WHERE tutor_id = ? ORDER BY hora";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $tutor_id);
    $consulta->execute();
    $resultado = $consulta->get_result();

    $horas = array();
    while ($fila = $resultado->fetch_assoc()) {
        $horas[] = hora_corta($fila["hora"]);
    }
    return $horas;
}

// Devuelve las franjas del tutor como "dia_hora". Ejemplo: 1_14:00 es lunes a las 14:00
function franjas_del_tutor($conexion, $tutor_id)
{
    $sql = "SELECT dia, hora FROM disponibilidad WHERE tutor_id = ? ORDER BY dia, hora";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $tutor_id);
    $consulta->execute();
    $resultado = $consulta->get_result();

    $franjas = array();
    while ($fila = $resultado->fetch_assoc()) {
        $franjas[] = $fila["dia"] . "_" . hora_corta($fila["hora"]);
    }
    return $franjas;
}

// Arma el horario en texto, cada dia con sus horas. Ejemplo: Lunes 14:00 y 15:00; Martes 09:00
function horario_del_tutor($conexion, $tutor_id)
{
    $sql = "SELECT dia, hora FROM disponibilidad WHERE tutor_id = ? ORDER BY dia, hora";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $tutor_id);
    $consulta->execute();
    $resultado = $consulta->get_result();

    // Se juntan las horas de cada dia
    $por_dia = array();
    while ($fila = $resultado->fetch_assoc()) {
        $por_dia[$fila["dia"]][] = hora_corta($fila["hora"]);
    }

    $partes = array();
    foreach ($por_dia as $dia => $horas) {
        $ultima = array_pop($horas);
        if (count($horas) > 0) {
            $partes[] = nombre_dia($dia) . " " . implode(", ", $horas) . " y " . $ultima;
        } else {
            $partes[] = nombre_dia($dia) . " " . $ultima;
        }
    }

    if (count($partes) == 0) {
        return "Sin horario todavía";
    }
    return implode("; ", $partes);
}

// Convierte una lista de numeros de dia en texto. Ejemplo: Lunes, Martes
function texto_de_dias($dias)
{
    $nombres = array();
    foreach ($dias as $dia) {
        $nombres[] = nombre_dia($dia);
    }
    return implode(", ", $nombres);
}

// Cuenta cuantas filas devuelve una consulta con un solo numero entero como dato.
function contar($conexion, $sql, $numero)
{
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $numero);
    $consulta->execute();
    $resultado = $consulta->get_result();
    $fila = $resultado->fetch_row();
    return $fila[0];
}

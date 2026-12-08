<?php
require_once "seguridad.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: encuesta.php", true, 303);
    exit;
}

// Comprobamos que el envío viene del formulario.
if (!is_string($_POST["csrf"] ?? null)) {
    http_response_code(403);
    exit("Solicitud no válida. Vuelve a abrir la encuesta.");
}
validarCSRF();

$edad = filter_var($_POST["edad"] ?? "", FILTER_VALIDATE_INT);
$aplicaciones = $_POST["aplicaciones"] ?? [];
$horas = $_POST["horas"] ?? [];
$errores = [];
$seleccionadas = [];

// Validaciones de PHP, aunque JavaScript esté desactivado.
if (!$edad || $edad < 1 || $edad > 120) {
    $errores[] = "La edad debe ser un número entero entre 1 y 120.";
}
if (!is_array($aplicaciones) || empty($aplicaciones)) {
    $errores[] = "Selecciona al menos una aplicación.";
    $aplicaciones = [];
}
if (!is_array($horas)) {
    $errores[] = "Revisa las horas de uso.";
    $horas = [];
}

foreach ($aplicaciones as $valor) {
    $id = filter_var($valor, FILTER_VALIDATE_INT);
    if (!$id || $id < 1 || in_array($id, $seleccionadas, true)) {
        $errores[] = "La selección de aplicaciones no es válida.";
        continue;
    }

    $hora = $horas[$id] ?? "";
    if (is_string($hora)) {
        $hora = str_replace(",", ".", trim($hora));
    }
    if (!is_string($hora) || !is_numeric($hora)) {
        $errores[] = "Escribe las horas de cada aplicación seleccionada.";
        continue;
    }
    $hora = (float) $hora;
    if ($hora < 0 || $hora > 24 || round($hora, 2) != $hora) {
        $errores[] = "Las horas deben estar entre 0 y 24, con máximo dos decimales.";
        continue;
    }
    $seleccionadas[] = $id;
    $horas[$id] = $hora;
}

if (empty($errores)) {
    require_once "conexion.php";
    try {
        $consulta = $conexion->query("SELECT id_aplicacion FROM aplicaciones");
        $disponibles = $consulta->fetchAll(PDO::FETCH_COLUMN);
        foreach ($seleccionadas as $id) {
            if (!in_array($id, $disponibles)) {
                $errores[] = "Una aplicación ya no está disponible. Revisa tu selección.";
            }
        }

        if (empty($errores)) {
            // Guardamos todo junto. Si algo falla, se cancela todo.
            $conexion->beginTransaction();
            $consulta = $conexion->prepare("INSERT INTO encuestados (edad) VALUES (?)");
            $consulta->execute([$edad]);
            $idEncuestado = $conexion->lastInsertId();

            $consulta = $conexion->prepare(
                "INSERT INTO respuestas_encuesta
                 (id_encuestado, id_aplicacion, horas_uso, fecha_encuesta)
                 VALUES (?, ?, ?, CURDATE())"
            );
            foreach ($seleccionadas as $id) {
                $consulta->execute([$idEncuestado, $id, $horas[$id]]);
            }
            $conexion->commit();
            $_SESSION["encuesta_exito"] = "Encuesta guardada. ¡Gracias por participar!";
        }
    } catch (PDOException $e) {
        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }
        $errores[] = "No se pudo guardar la encuesta. Inténtalo de nuevo.";
    }
}

$_SESSION["encuesta_errores"] = array_unique($errores);
if (!empty($errores)) {
    unset($_SESSION["encuesta_exito"]);
}
// Regresamos con GET para no reenviar datos al actualizar la página.
header("Location: encuesta.php", true, 303);
exit;

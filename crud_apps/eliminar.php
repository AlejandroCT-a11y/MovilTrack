<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php?mensaje=ID no valido");
    exit;
}

try {
    $consulta = $conexion->prepare(
        "DELETE FROM aplicaciones WHERE id_aplicacion = ?"
    );

    $consulta->execute([$id]);

    if ($consulta->rowCount() > 0) {
        header("Location: index.php?mensaje=Aplicacion eliminada correctamente");
    } else {
        header("Location: index.php?mensaje=La aplicacion no existe");
    }

} catch (PDOException $e) {
    header("Location: index.php?mensaje=No se pudo eliminar la aplicacion");
}

exit;
<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$categoria = $_POST["categoria"] ?? "";

if (
    $nombre === "" ||
    mb_strlen($nombre) > 100 ||
    mb_strlen($descripcion) > 255 ||
    !in_array($categoria, ["Productiva", "No productiva"], true)
) {
    header("Location: index.php?mensaje=Datos incorrectos");
    exit;
}

try {
    $sql = "INSERT INTO aplicaciones
            (nombre, descripcion, categoria)
            VALUES (?, ?, ?)";

    $consulta = $conexion->prepare($sql);

    $consulta->execute([
        $nombre,
        $descripcion,
        $categoria
    ]);

    header("Location: index.php?mensaje=Aplicacion registrada correctamente");
    exit;

} catch (PDOException $e) {

    if ($e->getCode() == "23000") {
        header("Location: index.php?mensaje=La aplicacion ya existe");
    } else {
        header("Location: index.php?mensaje=Error al registrar");
    }

    exit;
}
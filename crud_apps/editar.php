<?php
require_once "conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID no valido");
}

$consulta = $conexion->prepare(
    "SELECT * FROM aplicaciones WHERE id_aplicacion = ?"
);

$consulta->execute([$id]);
$app = $consulta->fetch();

if (!$app) {
    die("La aplicacion no existe");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $categoria = $_POST["categoria"] ?? "";

    if (
        $nombre === "" ||
        mb_strlen($nombre) > 100 ||
        mb_strlen($descripcion) > 255 ||
        !in_array($categoria, ["Productiva", "No productiva"], true)
    ) {
        die("Datos incorrectos");
    }

    try {
        $sql = "UPDATE aplicaciones
                SET nombre = ?, descripcion = ?, categoria = ?
                WHERE id_aplicacion = ?";

        $consulta = $conexion->prepare($sql);

        $consulta->execute([
            $nombre,
            $descripcion,
            $categoria,
            $id
        ]);

        header("Location: index.php?mensaje=Aplicacion modificada correctamente");
        exit;

    } catch (PDOException $e) {
        die("No se pudo modificar la aplicacion");
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar aplicación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <h1>MovilTrack</h1>

    <h2>Editar aplicación</h2>

    <form method="POST">

        <label>Nombre:</label><br>

        <input type="text" name="nombre"
               value="<?= htmlspecialchars($app["nombre"]) ?>"
               maxlength="100" required>

        <br><br>

        <label>Descripción:</label><br>

        <textarea name="descripcion" maxlength="255"><?= htmlspecialchars($app["descripcion"] ?? "") ?></textarea>

        <br><br>

        <label>Clasificación:</label><br>

        <select name="categoria" required>

            <option value="Productiva"
                <?= $app["categoria"] === "Productiva" ? "selected" : "" ?>>
                Productiva
            </option>

            <option value="No productiva"
                <?= $app["categoria"] === "No productiva" ? "selected" : "" ?>>
                No productiva
            </option>

        </select>

        <br><br>

        <button type="submit">Guardar cambios</button>

        <a class="editar" href="index.php">Regresar</a>

    </form>

</body>
</html>
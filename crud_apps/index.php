<?php
require_once "conexion.php";

$filtro = $_GET["filtro"] ?? "";

if ($filtro === "Productiva" || $filtro === "No productiva") {

    $consulta = $conexion->prepare(
        "SELECT * FROM aplicaciones
         WHERE categoria = ?
         ORDER BY id_aplicacion DESC"
    );

    $consulta->execute([$filtro]);

} else {

    $consulta = $conexion->query(
        "SELECT * FROM aplicaciones
         ORDER BY id_aplicacion DESC"
    );
}

$aplicaciones = $consulta->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovilTrack - Aplicaciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <h1>MovilTrack</h1>

    <h2>Registrar aplicación</h2>

    <form action="registrar.php" method="POST">

        <label>Nombre:</label><br>
        <input type="text" name="nombre" maxlength="100" required>

        <br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion" maxlength="255"></textarea>

        <br><br>

        <label>Clasificación:</label><br>

        <select name="categoria" required>
            <option value="">Seleccionar</option>
            <option value="Productiva">Productiva</option>
            <option value="No productiva">No productiva</option>
        </select>

        <br><br>

        <button type="submit">Registrar aplicación</button>

    </form>

    <?php if (isset($_GET["mensaje"])): ?>

        <p class="mensaje">
            <?= htmlspecialchars($_GET["mensaje"]) ?>
        </p>

    <?php endif; ?>

    <hr>

    <h2>Aplicaciones registradas</h2>

    <form method="GET" action="index.php">

        <label>Filtrar aplicaciones:</label><br>

        <select name="filtro">

            <option value="">Todas las aplicaciones</option>

            <option value="Productiva"
                <?= $filtro === "Productiva" ? "selected" : "" ?>>
                Productivas
            </option>

            <option value="No productiva"
                <?= $filtro === "No productiva" ? "selected" : "" ?>>
                No productivas
            </option>

        </select>

        <br><br>

        <button type="submit">Filtrar</button>

    </form>

    <br>

    <div class="tabla">

        <table>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Clasificación</th>
                <th>Acciones</th>
            </tr>

            <?php foreach ($aplicaciones as $app): ?>

            <tr>

                <td><?= $app["id_aplicacion"] ?></td>

                <td><?= htmlspecialchars($app["nombre"]) ?></td>

                <td><?= htmlspecialchars($app["descripcion"] ?? "") ?></td>

                <td><?= htmlspecialchars($app["categoria"]) ?></td>

                <td>

                    <div class="acciones">

                        <a class="editar"
                           href="editar.php?id=<?= $app["id_aplicacion"] ?>">
                            Editar
                        </a>

                        <form action="eliminar.php" method="POST"
                              onsubmit="return confirm('¿Deseas eliminar esta aplicación?');">

                            <input type="hidden" name="id"
                                   value="<?= $app["id_aplicacion"] ?>">

                            <button class="eliminar" type="submit">
                                Eliminar
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            <?php endforeach; ?>

            <?php if (empty($aplicaciones)): ?>

            <tr>
                <td colspan="5">
                    No se encontraron aplicaciones.
                </td>
            </tr>

            <?php endif; ?>

        </table>

    </div>

</body>
</html>
<?php
require_once __DIR__ . "/seguridad.php";

$errores = $_SESSION["encuesta_errores"] ?? [];
$exito = $_SESSION["encuesta_exito"] ?? "";
unset($_SESSION["encuesta_errores"], $_SESSION["encuesta_exito"]);
$aplicaciones = [];
$errorCatalogo = "";

try {
    require_once __DIR__ . "/conexion.php";
    $consulta = $conexion->prepare(
        "SELECT id_aplicacion, nombre, categoria FROM aplicaciones ORDER BY nombre"
    );
    $consulta->execute();
    $aplicaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorCatalogo = "No se pudieron cargar las aplicaciones. Inténtalo más tarde.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encuesta - MovilTrack</title>
    <link rel="stylesheet" href="css/encuesta.css">
    <script src="js/encuesta.js" defer></script>
</head>
<body>
<header>
    <h1>MovilTrack</h1>
    <button id="boton-menu" type="button" aria-controls="menu" aria-expanded="false">☰ Menú</button>
    <nav id="menu" aria-label="Menú principal">
        <a href="encuesta.php" aria-current="page">Encuesta</a>
        <a href="login.php">Iniciar sesión</a>
    </nav>
</header>
<main>
    <h2>Encuesta sobre el uso del móvil</h2>
    <p>Indica qué aplicaciones utilizas y cuántas horas les dedicas en un día habitual.</p>

    <?php if ($exito !== ""): ?>
        <p class="exito" role="status"><?= htmlspecialchars($exito, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <?php if ($errores): ?>
        <ul class="error" role="alert">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($errorCatalogo !== ""): ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorCatalogo, ENT_QUOTES, "UTF-8") ?></p>
    <?php elseif (!$aplicaciones): ?>
        <p role="status">Todavía no hay aplicaciones registradas para responder la encuesta.</p>
    <?php else: ?>
        <form id="formulario-encuesta" action="guardar_encuesta.php" method="POST">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(tokenCSRF(), ENT_QUOTES, "UTF-8") ?>">
            <label for="edad">Edad (obligatoria)</label>
            <input type="number" id="edad" name="edad" min="1" max="120" step="1" required>
            <p>Escribe una edad entre 1 y 120 años.</p>
            <fieldset>
                <legend>Aplicaciones que utilizas</legend>
                <p>Selecciona al menos una. Escribe de 0 a 24 horas por aplicación, con hasta dos decimales.</p>
                <?php foreach ($aplicaciones as $aplicacion): ?>
                    <?php
                    $id = (int) $aplicacion["id_aplicacion"];
                    $nombre = htmlspecialchars($aplicacion["nombre"], ENT_QUOTES, "UTF-8");
                    $categoria = htmlspecialchars($aplicacion["categoria"], ENT_QUOTES, "UTF-8");
                    ?>
                    <div class="aplicacion">
                        <label for="app-<?= $id ?>">
                            <input type="checkbox" class="seleccion-app" id="app-<?= $id ?>"
                                name="aplicaciones[]" value="<?= $id ?>">
                            <?= $nombre ?> (<?= $categoria ?>)
                        </label>
                        <div>
                            <label for="horas-<?= $id ?>">Horas al día en <?= $nombre ?></label>
                            <input type="number" id="horas-<?= $id ?>" name="horas[<?= $id ?>]"
                                min="0" max="24" step="0.01" inputmode="decimal">
                        </div>
                    </div>
                <?php endforeach; ?>
            </fieldset>
            <p id="mensaje-js" class="error" role="alert" tabindex="-1"></p>
            <button id="boton-enviar" type="submit">Guardar encuesta</button>
        </form>
    <?php endif; ?>
</main>
<footer><p>MovilTrack · Encuesta sobre dispositivos móviles</p></footer>
</body>
</html>

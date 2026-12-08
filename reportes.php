
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> | MovilTrack</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="encabezado">
    <button id="btnMenu" aria-label="Abrir menú"
            aria-controls="menu" aria-expanded="false">☰</button>
    <h1>MovilTrack</h1>
    <span>Administrador</span>
</header>

<?php include 'menu.php'; ?>

<main class="contenido">

    <h2><?= htmlspecialchars($titulo) ?></h2>

    <p><?= htmlspecialchars($descripcion) ?></p>

    <p>Datos de ejemplo.</p>

    <section class="grafica">
        <h3>Resultados estadísticos</h3>
        <canvas id="<?= htmlspecialchars($grafica) ?>"></canvas>
    </section>

</main>

<footer>
    MovilTrack © 2026 | Proyecto de Programación
</footer>

<script src="js/menu.js"></script>
<script src="js/graficas.js"></script>

</body>
</html>

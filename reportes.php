<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
    <link rel="stylesheet" href="diseños.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="encabezado">
    <button id="btnMenu">☰</button>
    <h1>Encuesta sobre dispositivos móviles</h1>
    <span>Administrador</span>
</header>

<?php include 'menu.php'; ?>

<main class="contenido">

    <h2>Reporte general</h2>

    <p>Horas de uso de las aplicaciones.</p>
    <p>Datos de ejemplo.</p>

    <section class="grafica">
        <h3>Resultados estadísticos</h3>
        <canvas id="graficaApps"></canvas>
    </section>

</main>

<footer>
    MovilTrack     Trabajo Final German
</footer>

<script src="js/menu.js"></script>
<script src="graficas.js"></script>

</body>
</html>
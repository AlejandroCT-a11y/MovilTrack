
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Encuesta móvil</title>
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

    <h2>Panel principal</h2>
    <p>Estadísticas del uso de dispositivos móviles</p>
    <p>Vista de demostración con datos de ejemplo.</p>

    <section class="tarjetas" aria-label="Resumen">

        <article class="tarjeta">
            <h3>Encuestas realizadas</h3>
            <strong>150</strong>
        </article>

        <article class="tarjeta">
            <h3>Aplicaciones registradas</h3>
            <strong>12</strong>
        </article>

        <article class="tarjeta productiva">
            <h3>Horas productivas</h3>
            <strong>320 h</strong>
        </article>

        <article class="tarjeta no-productiva">
            <h3>Horas no productivas</h3>
            <strong>480 h</strong>
        </article>

    </section>

    <section class="graficas">

        <article class="grafica">
            <h3>Horas de uso por aplicación</h3>
            <canvas id="graficaApps"></canvas>
        </article>

        <article class="grafica">
            <h3>Productividad</h3>
            <canvas id="graficaProductividad"></canvas>
        </article>

        <article class="grafica">
            <h3>Horas de uso por edades</h3>
            <canvas id="graficaEdades"></canvas>
        </article>

    </section>

</main>

<footer>
    <p>MovilTrack  | Proyecto Final de German</p>
</footer>

<script src="js/menu.js"></script>
<script src="graficas.js"></script>

</body>
</html>


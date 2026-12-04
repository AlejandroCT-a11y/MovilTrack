
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Encuesta móvil</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<header>
    <h1>Encuesta sobre dispositivos móviles</h1>
    <p>Panel de administración</p>
</header>

<nav>
    <a href="dashboard.php">Inicio</a>
    <a href="reportes.php">Reportes</a>
    <a href="reporte_productivas.php">Apps productivas</a>
    <a href="reporte_no_productivas.php">Apps no productivas</a>
    <a href="reporte_edades.php">Reportes por edades</a>
</nav>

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
    <p>MovilTrack © 2026 | Proyecto de Programación</p>
</footer>

<script src="js/menu.js"></script>
<script src="js/graficas.js"></script>

</body>
</html>

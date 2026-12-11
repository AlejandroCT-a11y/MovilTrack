<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aplicaciones no productivas</title>
    <link rel="stylesheet" href="diseños.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="encabezado">
    <button id="btnMenu">☰</button>
    <h1>Aplicaciones no productivas</h1>
    <span>Administrador</span>
</header>

<?php include 'menu.php'; ?>

<main class="contenido">

    <h2>Reporte de aplicaciones no productivas</h2>
    <p>Aplicaciones utilizadas para entretenimiento y ocio.</p>

    <section class="tarjetas">

        <article class="tarjeta">
            <h3>Aplicaciones no productivas</h3>
            <strong>3</strong>
        </article>

        <article class="tarjeta">
            <h3>Total de horas no productivas</h3>
            <strong>480 h</strong>
        </article>

    </section>

    <article class="grafica">
        <h3>Horas de uso de aplicaciones no productivas</h3>
        <canvas id="graficaNoProductivas"></canvas>
    </article>

</main>

<footer>
    <p>MovilTrack | Proyecto Final de German</p>
</footer>

<script src="menu.js"></script>

<script>
Chart.defaults.color = "white";

new Chart(document.getElementById("graficaNoProductivas"), {
    type: "bar",
    data: {
        labels: ["TikTok", "WhatsApp", "YouTube"],
        datasets: [{
            label: "Horas de uso",
            data: [250, 80, 150],
            backgroundColor: "orange"
        }]
    }
});
</script>

</body>
</html>
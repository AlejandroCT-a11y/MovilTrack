<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aplicaciones productivas</title>
    <link rel="stylesheet" href="diseños.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="encabezado">
    <button id="btnMenu">☰</button>
    <h1>Aplicaciones productivas</h1>
    <span>Administrador</span>
</header>

<?php include 'menu.php'; ?>

<main class="contenido">

    <h2>Reporte de aplicaciones productivas</h2>
    <p>Aplicaciones utilizadas para estudiar y trabajar.</p>

    <section class="tarjetas">

        <article class="tarjeta">
            <h3>Aplicaciones productivas</h3>
            <strong>2</strong>
        </article>

        <article class="tarjeta">
            <h3>Total de horas productivas</h3>
            <strong>320 h</strong>
        </article>

    </section>

    <article class="grafica">
        <h3>Horas de uso de aplicaciones productivas</h3>
        <canvas id="graficaProductivas"></canvas>
    </article>

</main>

<footer>
    <p>MovilTrack | Proyecto Final de German</p>
</footer>

<script src="menu.js"></script>

<script>
Chart.defaults.color = "white";

new Chart(document.getElementById("graficaProductivas"), {
    type: "bar",
    data: {
        labels: ["Classroom", "Word"],
        datasets: [{
            label: "Horas de uso",
            data: [180, 140],
            backgroundColor: "green"
        }]
    }
});
</script>

</body>
</html>
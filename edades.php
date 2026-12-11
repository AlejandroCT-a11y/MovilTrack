<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes por edades</title>
    <link rel="stylesheet" href="diseños.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="encabezado">
    <button id="btnMenu">☰</button>
    <h1>Reportes por edades</h1>
    <span>Administrador</span>
</header>

<?php include 'menu.php'; ?>

<main class="contenido">

    <h2>Reporte por edades</h2>
    <p>Horas de uso de dispositivos móviles según la edad.</p>

    <section class="tarjetas">

        <article class="tarjeta">
            <h3>Total de horas de uso</h3>
            <strong>800 h</strong>
        </article>

        <article class="tarjeta">
            <h3>Rango de edad con mayor uso</h3>
            <strong>16 a 18 años</strong>
        </article>

    </section>

    <article class="grafica">
        <h3>Horas de uso por edades</h3>
        <canvas id="graficaEdades"></canvas>
    </article>

</main>

<footer>
    <p>MovilTrack | Proyecto Final de German</p>
</footer>

<script src="menu.js"></script>

<script>
Chart.defaults.color = "white";

new Chart(document.getElementById("graficaEdades"), {
    type: "bar",
    data: {
        labels: ["12-15", "16-18", "19-25", "26 o más"],
        datasets: [{
            label: "Horas de uso",
            data: [120, 300, 230, 150],
            backgroundColor: "purple"
        }]
    }
});
</script>

</body>
</html>
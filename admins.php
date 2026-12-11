<?php
require_once "seguridad.php";
require_once "conexion.php";

verificarAdmin();

$totalEncuestas = $conexion->query("
    SELECT COUNT(*) FROM encuestados
")->fetchColumn();

$totalApps = $conexion->query("
    SELECT COUNT(*) FROM aplicaciones
")->fetchColumn();

$horasProductivas = $conexion->query("
    SELECT COALESCE(SUM(r.horas_uso), 0)
    FROM respuestas_encuesta r
    JOIN aplicaciones a
    ON r.id_aplicacion = a.id_aplicacion
    WHERE a.categoria = 'Productiva'
")->fetchColumn();

$horasNoProductivas = $conexion->query("
    SELECT COALESCE(SUM(r.horas_uso), 0)
    FROM respuestas_encuesta r
    JOIN aplicaciones a
    ON r.id_aplicacion = a.id_aplicacion
    WHERE a.categoria = 'No productiva'
")->fetchColumn();

$consulta = $conexion->query("
    SELECT a.nombre, SUM(r.horas_uso) AS horas
    FROM respuestas_encuesta r
    JOIN aplicaciones a
    ON r.id_aplicacion = a.id_aplicacion
    GROUP BY a.id_aplicacion, a.nombre
");

$nombres = [];
$horas = [];

foreach ($consulta as $fila) {
    $nombres[] = $fila["nombre"];
    $horas[] = (float) $fila["horas"];
}

$consultaEdades = $conexion->query("
    SELECT e.edad, SUM(r.horas_uso) AS horas
    FROM respuestas_encuesta r
    JOIN encuestados e
    ON r.id_encuestado = e.id_encuestado
    GROUP BY e.edad
    ORDER BY e.edad
");

$edades = [];
$horasEdades = [];

foreach ($consultaEdades as $fila) {
    $edades[] = $fila["edad"];
    $horasEdades[] = (float) $fila["horas"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Encuesta móvil</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="diseños.css">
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
    <p>Resultados de las encuestas realizadas.</p>

    <section class="tarjetas">

        <article class="tarjeta">
            <h3>Encuestas realizadas</h3>
            <strong><?= $totalEncuestas ?></strong>
        </article>

        <article class="tarjeta">
            <h3>Aplicaciones registradas</h3>
            <strong><?= $totalApps ?></strong>
        </article>

        <article class="tarjeta productiva">
            <h3>Horas productivas</h3>
            <strong><?= number_format($horasProductivas, 2) ?> h</strong>
        </article>

        <article class="tarjeta no-productiva">
            <h3>Horas no productivas</h3>
            <strong><?= number_format($horasNoProductivas, 2) ?> h</strong>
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
    <p>MovilTrack | Proyecto Final de German</p>
</footer>

<script src="menu.js"></script>

<script>

Chart.defaults.color = "white";

new Chart(document.getElementById("graficaApps"), {
    type: "bar",
    data: {
        labels: <?= json_encode($nombres) ?>,
        datasets: [{
            label: "Horas de uso",
            data: <?= json_encode($horas) ?>,
            backgroundColor: "#2196f3"
        }]
    }
});

new Chart(document.getElementById("graficaProductividad"), {
    type: "doughnut",
    data: {
        labels: ["Productivas", "No productivas"],
        datasets: [{
            data: [
                <?= (float) $horasProductivas ?>,
                <?= (float) $horasNoProductivas ?>
            ],
            backgroundColor: ["green", "orange"]
        }]
    }
});

new Chart(document.getElementById("graficaEdades"), {
    type: "bar",
    data: {
        labels: <?= json_encode($edades) ?>,
        datasets: [{
            label: "Horas de uso",
            data: <?= json_encode($horasEdades) ?>,
            backgroundColor: "purple"
        }]
    }
});

</script>

</body>
</html>
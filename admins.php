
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

<main>
    <h2>Bienvenido al Dashboard</h2>
    <p>Resumen general del sistema de encuestas.</p>

    <section class="tarjetas">

        <article class="tarjeta">
            <h3>Total de encuestas</h3>
            <p>0</p>
        </article>

        <article class="tarjeta">
            <h3>Aplicaciones registradas</h3>
            <p>0</p>
        </article>

        <article class="tarjeta">
            <h3>Horas de uso</h3>
            <p>0</p>
        </article>

    </section>

    <section class="contenido">
        <h2>Panel principal</h2>
        <p>Desde este menú puedes consultar los reportes
        del uso de dispositivos móviles.</p>

        <a class="boton" href="reportes.php">
            Ver reportes
        </a>
    </section>
</main>

<footer>
    <p>Proyecto final - Programación - Quinto semestre</p>
</footer>

</body>
</html>

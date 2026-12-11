<?php

require_once "seguridad.php";
require_once "conexion.php";

$mensaje = "";

if (isset($_GET["registro"])) {
    $mensaje = "Cuenta registrada correctamente.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    validarCSRF();

    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)
        || $password === "") {

        $mensaje = "Introduce datos válidos.";

    } else {

        $consulta = $conexion->prepare(
            "SELECT * FROM usuarios WHERE correo = ?"
        );

        $consulta->execute([$correo]);

        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify(
            $password,
            $usuario["contrasena"]
        )) {

            session_regenerate_id(true);

            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"];

            unset($_SESSION["csrf"]);

            header("Location: login.php");
            exit;

        } else {

            $mensaje = "Correo o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - MovilTrack</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body class="auth">

<div class="contenedor">

    <h1>MovilTrack</h1>

    <?php if (isset($_SESSION["id_usuario"])): ?>

        <h2>Bienvenido</h2>

        <p><?= htmlspecialchars($_SESSION["nombre"]) ?></p>

        <?php if ($_SESSION["rol"] === "administrador"): ?>

            <p>Has ingresado como administrador.</p>

            <p>
                <a href="admins.php">
                    Entrar al panel de administrador
                </a>
            </p>

        <?php else: ?>

            <p>Has ingresado como usuario.</p>

        <?php endif; ?>

        <form action="logout.php" method="POST">

            <input type="hidden" name="csrf"
                value="<?= tokenCSRF() ?>">

            <button type="submit">Cerrar sesión</button>

        </form>

    <?php else: ?>

        <h2>Iniciar sesión</h2>

        <p class="mensaje">
            <?= htmlspecialchars($mensaje) ?>
        </p>

        <form method="POST">

            <input type="hidden" name="csrf"
                value="<?= tokenCSRF() ?>">

            <label>Correo electrónico</label>
            <input type="email" name="correo" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <button type="submit">Iniciar sesión</button>

        </form>

        <p>¿No tienes una cuenta?</p>

        <a href="registro.php">Crear cuenta</a>

    <?php endif; ?>

</div>

</body>
</html>
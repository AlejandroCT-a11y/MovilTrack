
<?php

require_once "seguridad.php";
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    validarCSRF();

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nombre === "" || $correo === "" || $password === "") {

        $mensaje = "Completa todos los campos.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Correo electrónico inválido.";

    } elseif (strlen($password) < 8 || strlen($password) > 72) {

        $mensaje = "La contraseña debe tener entre 8 y 72 bytes.";

    } elseif (mb_strlen($nombre) > 100 || strlen($correo) > 150) {

        $mensaje = "Los datos son demasiado largos.";

    } else {

        $consulta = $conexion->prepare(
            "SELECT id_usuario FROM usuarios WHERE correo = ?"
        );

        $consulta->execute([$correo]);

        if ($consulta->fetch()) {

            $mensaje = "El correo ya está registrado.";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $consulta = $conexion->prepare(
                "INSERT INTO usuarios
                (nombre, correo, contrasena, rol)
                VALUES (?, ?, ?, 'usuario')"
            );

            try {

                $consulta->execute([$nombre, $correo, $hash]);

                header("Location: login.php?registro=1");
                exit;

            } catch (PDOException $e) {

                $mensaje = "No se pudo registrar el usuario.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro - MovilTrack</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body class="auth">

<div class="contenedor">

    <h1>MovilTrack</h1>
    <h2>Crear cuenta</h2>

    <p class="mensaje">
        <?= htmlspecialchars($mensaje) ?>
    </p>

    <form method="POST">

        <input type="hidden" name="csrf"
            value="<?= tokenCSRF() ?>">

        <label>Nombre completo</label>
        <input type="text" name="nombre"
            maxlength="100" required>

        <label>Correo electrónico</label>
        <input type="email" name="correo"
            maxlength="150" required>

        <label>Contraseña</label>
        <input type="password" name="password"
            minlength="8" maxlength="72" required>

        <button type="submit">Registrarme</button>

    </form>

    <p>¿Ya tienes una cuenta?</p>

    <a href="login.php">Iniciar sesión</a>

</div>

</body>
</html>

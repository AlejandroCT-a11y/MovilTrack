<?php

$servidor = "localhost";
$base = "moviltrack";
$usuario = "root";
$password = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$base;charset=utf8mb4",
        $usuario,
        $password
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    exit("Error de conexión con la base de datos.");
}
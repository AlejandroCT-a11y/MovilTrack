<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");

    session_set_cookie_params([
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => !empty($_SERVER["HTTPS"])
            && $_SERVER["HTTPS"] !== "off"
    ]);

    session_start();
}

function verificarSesion() {
    if (!isset($_SESSION["id_usuario"])) {
        http_response_code(401);
        exit("Debes iniciar sesión.");
    }
}

function verificarAdmin() {
    verificarSesion();

    if ($_SESSION["rol"] !== "administrador") {
        http_response_code(403);
        exit("Acceso denegado.");
    }
}

function tokenCSRF() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf"];
}

function validarCSRF() {
    if (!hash_equals(
        tokenCSRF(),
        (string) ($_POST["csrf"] ?? "")
    )) {
        http_response_code(403);
        exit("Solicitud no válida.");
    }
}
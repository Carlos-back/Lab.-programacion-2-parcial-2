<?php
// ============================================================
// includes/conexion.php
// Función para conectarse a la base de datos
// ============================================================

function conectar() {
    $host     = "localhost";
    $usuario  = "root";
    $password = "";
    $base     = "lab-prog2_consultora";

    $conexion = mysqli_connect($host, $usuario, $password, $base);

    // Si la conexión falla, detiene el script con un mensaje claro
    if (!$conexion) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    // Configurar el charset para que acepte caracteres especiales (tildes, ñ)
    mysqli_set_charset($conexion, "utf8");

    return $conexion;
}

<?php
// ============================================================
// includes/funciones.php
// Funciones propias del proyecto
// ============================================================

// La conexión a la BD se necesita en consultar(), por eso se carga acá
require_once __DIR__ . "/conexion.php";


// ------------------------------------------------------------
// verificarSesion()
// Arranca la sesión y obliga a estar logueado.
// Si no hay usuario en sesión, redirige al login y frena.
// ------------------------------------------------------------
function verificarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }
}


// ------------------------------------------------------------
// conexionBD()
// Devuelve una única conexión compartida para toda la página.
// La crea una sola vez (static) reusando conectar().
// ------------------------------------------------------------
function conexionBD() {
    static $con = null;
    if ($con === null) {
        $con = conectar();          // reusa la función de conexion.php
    }
    return $con;
}


// ------------------------------------------------------------
// consultar()
// Ejecuta una consulta SQL sobre la conexión compartida.
// Si la consulta falla, frena la ejecución mostrando el error.
// ------------------------------------------------------------
function consultar($sql) {
    $con = conexionBD();
    $resultado = mysqli_query($con, $sql);
    if (!$resultado) {
        die("Error en la consulta: " . mysqli_error($con));
    }
    return $resultado;
}


// ------------------------------------------------------------
// limpiar()
// Sanea un texto recibido del formulario antes de usarlo en SQL.
// ------------------------------------------------------------
function limpiar($texto) {
    return mysqli_real_escape_string(conexionBD(), $texto);
}


// ------------------------------------------------------------
// incluir()
// Toma un archivo y FRENA el script si no existe.
// (la función para tomar archivos debe frenar si hay error)
// ------------------------------------------------------------
function incluir($archivo) {
    if (!file_exists($archivo)) {
        die("Error: no se encontró el archivo " . $archivo);
    }
    require $archivo;
}


// ------------------------------------------------------------
// obtenerColorEstado()
// Devuelve la clase de color Bootstrap según el Id del estado
//   1 = Análisis Iniciado → info    (celeste)
//   2 = En Desarrollo     → warning (amarillo)
//   3 = Terminado         → success (verde)
//   4 = Cancelado         → danger  (rojo)
// ------------------------------------------------------------
function obtenerColorEstado($idEstado) {
    switch ($idEstado) {
        case 1: return "info";
        case 2: return "warning";
        case 3: return "success";
        case 4: return "danger";
        default: return "secondary";
    }
}


// ------------------------------------------------------------
// obtenerBandera()
// Devuelve el nombre del archivo de imagen de la bandera
// según el nombre del país
// ------------------------------------------------------------
function obtenerBandera($nombrePais) {
    switch ($nombrePais) {
        case "Argentina": return "ARG.jpg";
        case "Uruguay":   return "URU.jpg";
        case "Chile":     return "CHI.jpg";
        case "Brasil":    return "BRA.jpg";
        default:          return "";
    }
}


// ------------------------------------------------------------
// formatearFecha()
// Convierte el formato de fecha de la BD (YYYY-MM-DD)
// al formato visual (DD/MM/YYYY)
// ------------------------------------------------------------
function formatearFecha($fecha) {
    // Separa la fecha en sus partes usando el guión como separador
    $partes = explode("-", $fecha);
    // Devuelve en formato DD/MM/YYYY
    return $partes[2] . "/" . $partes[1] . "/" . $partes[0];
}

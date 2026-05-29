<?php
// ============================================================
// includes/funciones.php
// Funciones propias del proyecto
// ============================================================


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

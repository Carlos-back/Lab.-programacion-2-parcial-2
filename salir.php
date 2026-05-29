<?php
// ============================================================
// salir.php
// Destruye la sesión activa y redirige al login
// ============================================================

session_start();

// Elimina todas las variables de sesión
session_unset();

// Destruye la sesión completamente
session_destroy();

// Redirige al login
header("Location: login.php");
exit();

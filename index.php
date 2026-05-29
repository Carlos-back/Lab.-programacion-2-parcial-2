<?php
// ============================================================
// index.php
// Página principal del panel de administración
// ============================================================

session_start();

// Control de sesión: si no hay usuario logueado, redirigir al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "includes/funciones.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Panel - Consultora</title>
    <link rel="shortcut icon" href="img/icons/icon-48x48.png" />
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">

    <?php require_once "includes/lateral.php"; ?>

    <div class="main">

        <?php require_once "includes/encabezado.php"; ?>

        <main class="content">
            <div class="container-fluid p-0">

                <h1 class="h3 mb-3">
                    Bienvenido/a, <strong><?php echo $_SESSION['nombre'] . ' ' . $_SESSION['apellido']; ?></strong>
                </h1>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Panel de Administración</h5>
                                <p>Usá el menú de la izquierda para navegar por las secciones.</p>
                                <p>Rol activo: <strong><?php echo $_SESSION['rol']; ?></strong></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <?php require_once "includes/pie.php"; ?>

    </div>
</div>

<script src="js/app.js"></script>
<script>
    // Inicializar los íconos Feather
    document.addEventListener("DOMContentLoaded", function () {
        feather.replace();
    });
</script>
</body>
</html>

<?php
// ============================================================
// carga_empresa.php
// Formulario para registrar una nueva empresa en la BD
// Solo accesible para Admin (IdRol=1)
// ============================================================

session_start();

// Control de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Control de permisos: solo Admin puede cargar empresas
if ($_SESSION['id_rol'] != 1) {
    header("Location: listado_empresas.php");
    exit();
}

require_once "includes/conexion.php";
require_once "includes/funciones.php";

$mensaje     = "";
$tipoMensaje = "";

// ---- PROCESAMIENTO DEL FORMULARIO ----
if (isset($_POST['registrar'])) {

    $denominacion  = $_POST['denominacion'];
    $id_pais       = $_POST['id_pais'];
    $observaciones = $_POST['observaciones'];

    // Validar campos obligatorios
    if (empty($denominacion) || empty($id_pais)) {
        $mensaje     = "Faltan completar campos obligatorios.";
        $tipoMensaje = "danger";

    } else {
        $con = conectar();

        $denominacion  = mysqli_real_escape_string($con, $denominacion);
        $observaciones = mysqli_real_escape_string($con, $observaciones);

        // Fecha actual del servidor
        $fecha_carga = date("Y-m-d");

        // Usuario que carga el registro (de la sesión)
        $id_usuario_carga = $_SESSION['id'];

        $sql = "INSERT INTO empresas
                    (Denominacion, IdPais, Observaciones, FechaCarga, IdUsuarioCarga)
                VALUES
                    ('$denominacion', $id_pais, '$observaciones', '$fecha_carga', $id_usuario_carga)";

        $insercion = mysqli_query($con, $sql);

        if ($insercion) {
            $mensaje     = "Registro cargado correctamente.";
            $tipoMensaje = "success";
        } else {
            $mensaje     = "No se pudo guardar la empresa. Intenta de nuevo.";
            $tipoMensaje = "danger";
        }

        mysqli_close($con);
    }
}

// ---- CARGAR PAÍSES PARA EL SELECTOR ----
// Ordenados alfabéticamente
$con       = conectar();
$sqlPaises = "SELECT Id, Denominacion FROM paises ORDER BY Denominacion ASC";
$resPaises = mysqli_query($con, $sqlPaises);
mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cargar Empresa - Panel</title>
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

                <h1 class="h3 d-inline align-middle mb-3">Cargar Nueva Empresa</h1>

                <div class="row">
                    <div class="col-12 col-lg-6">

                        <!-- Mensajes de resultado -->
                        <div class="card-header mb-2">
                            <?php if (!empty($mensaje)) : ?>
                                <?php if ($tipoMensaje == "success") : ?>
                                    <h4 class="text-success">
                                        <i class="align-middle" data-feather="check-square"></i>
                                        <?php echo $mensaje; ?>
                                    </h4>
                                <?php else : ?>
                                    <h4 class="text-danger">
                                        <i class="align-middle me-2" data-feather="alert-circle"></i>
                                        <?php echo $mensaje; ?>
                                    </h4>
                                <?php endif; ?>
                            <?php endif; ?>

                            <h4 class="text-info">
                                Los campos con <i class="align-middle me-2" data-feather="command"></i> son obligatorios
                            </h4>
                        </div>

                        <div class="card">

                            <!-- Formulario -->
                            <form method="post" action="">

                                <div class="card-body">
                                    <h5 class="card-title mb-0">
                                        Denominación <i class="align-middle me-2" data-feather="command"></i>
                                    </h5>
                                    <input type="text"
                                           class="form-control"
                                           name="denominacion"
                                           placeholder="Ingresa el nombre"
                                           value="<?php echo isset($_POST['denominacion']) ? $_POST['denominacion'] : ''; ?>">
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title mb-0">
                                        Pais <i class="align-middle me-2" data-feather="command"></i>
                                    </h5>
                                    <select class="form-select mb-3" name="id_pais">
                                        <option value="">Elige una opción</option>
                                        <?php while ($pais = mysqli_fetch_assoc($resPaises)) : ?>
                                            <option value="<?php echo $pais['Id']; ?>"
                                                <?php
                                                if (isset($_POST['id_pais']) && $_POST['id_pais'] == $pais['Id']) {
                                                    echo "selected";
                                                }
                                                ?>>
                                                <?php echo $pais['Denominacion']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title mb-0">Observaciones</h5>
                                    <textarea class="form-control" name="observaciones" rows="2"
                                              placeholder="Comentarios generales..."><?php echo isset($_POST['observaciones']) ? $_POST['observaciones'] : ''; ?></textarea>
                                </div>

                                <div class="card-body">
                                    <input type="submit" name="registrar"
                                           class="btn btn-primary"
                                           value="Registrar Datos" />
                                </div>

                            </form>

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
    document.addEventListener("DOMContentLoaded", function () {
        feather.replace();
    });
</script>
</body>
</html>

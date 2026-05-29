<?php
// ============================================================
// carga_proyecto.php
// Formulario para registrar un nuevo proyecto en la BD
// Valida campos obligatorios y guarda el registro
// ============================================================

session_start();

// Control de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "includes/conexion.php";
require_once "includes/funciones.php";

// Variable que guarda el mensaje para el usuario
$mensaje     = "";
$tipoMensaje = "";

// ---- PROCESAMIENTO DEL FORMULARIO ----
if (isset($_POST['registrar'])) {

    // Recibir los datos del formulario
    $denominacion  = $_POST['denominacion'];
    $id_empresa    = $_POST['id_empresa'];
    $id_lider      = $_POST['id_lider'];
    $observaciones = $_POST['observaciones'];
    // El checkbox devuelve "1" si está marcado, o no existe si no lo está
    $prioridad     = isset($_POST['prioridad']) ? 1 : 0;

    // ---- VALIDACIÓN DE CAMPOS OBLIGATORIOS ----
    if (empty($denominacion) || empty($id_empresa) || empty($id_lider)) {
        $mensaje     = "Faltan completar campos obligatorios.";
        $tipoMensaje = "danger";

    } else {
        // Campos OK, proceder a guardar en la BD
        $con = conectar();

        // Sanear los datos antes de insertar
        $denominacion  = mysqli_real_escape_string($con, $denominacion);
        $observaciones = mysqli_real_escape_string($con, $observaciones);

        // El estado al crear siempre es 1 = "Análisis Iniciado"
        $id_estado = 1;

        // Fecha actual del servidor
        $fecha_carga = date("Y-m-d");

        // Usuario que carga el registro (tomado de la sesión)
        $id_usuario_carga = $_SESSION['id'];

        $sql = "INSERT INTO proyectos
                    (Denominacion, IdEmpresa, IdLider, Observaciones, Prioridad, IdEstado, FechaCarga, IdUsuarioCarga)
                VALUES
                    ('$denominacion', $id_empresa, $id_lider, '$observaciones', $prioridad, $id_estado, '$fecha_carga', $id_usuario_carga)";

        $insercion = mysqli_query($con, $sql);

        if ($insercion) {
            $mensaje     = "Proyecto registrado correctamente.";
            $tipoMensaje = "success";
        } else {
            $mensaje     = "No se pudo guardar el proyecto. Intenta de nuevo.";
            $tipoMensaje = "danger";
        }

        mysqli_close($con);
    }
}

// ---- CARGAR DATOS PARA LOS SELECTORES ----
$con = conectar();

// Empresas ordenadas alfabéticamente para el selector
$sqlEmpresas = "SELECT Id, Denominacion FROM empresas ORDER BY Denominacion ASC";
$resEmpresas = mysqli_query($con, $sqlEmpresas);

// Lideres: solo usuarios con IdRol = 2, ordenados alfabéticamente
$sqlLideres = "SELECT Id, Nombre, Apellido FROM usuarios WHERE IdRol = 2 ORDER BY Apellido ASC";
$resLideres = mysqli_query($con, $sqlLideres);

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cargar Proyecto - Panel</title>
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
                    <strong>Proyectos</strong> Cargar nuevo.
                </h1>

                <div class="row">
                    <div class="col-12 col-lg-6">
                        <div class="card">

                            <div class="card-header">

                                <!-- Mensaje de resultado (solo se muestra si $mensaje no está vacío) -->
                                <?php if (!empty($mensaje)) : ?>
                                    <?php if ($tipoMensaje == "success") : ?>
                                        <h4 class="text-success">
                                            <i class="align-middle me-2" data-feather="check-square"></i>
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

                            <!-- Formulario -->
                            <form method="post" action="">

                                <div class="card-body">
                                    <h5 class="card-title mb-0">
                                        Denominación <i class="align-middle me-2" data-feather="command"></i>
                                    </h5>
                                    <input type="text"
                                           class="form-control"
                                           name="denominacion"
                                           placeholder="Ingresa el nombre del Proyecto"
                                           value="<?php echo isset($_POST['denominacion']) ? $_POST['denominacion'] : ''; ?>">
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title mb-0">
                                        Empresa <i class="align-middle me-2" data-feather="command"></i>
                                    </h5>
                                    <select class="form-select mb-3" name="id_empresa">
                                        <option value="">Para quien trabajaremos...</option>
                                        <?php while ($empresa = mysqli_fetch_assoc($resEmpresas)) : ?>
                                            <option value="<?php echo $empresa['Id']; ?>"
                                                <?php
                                                // Mantener seleccionada la opción si hubo error de validación
                                                if (isset($_POST['id_empresa']) && $_POST['id_empresa'] == $empresa['Id']) {
                                                    echo "selected";
                                                }
                                                ?>>
                                                <?php echo $empresa['Denominacion']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title mb-0">
                                        Líder <i class="align-middle me-2" data-feather="command"></i>
                                    </h5>
                                    <select class="form-select mb-3" name="id_lider">
                                        <option value="">Selecciona una opción</option>
                                        <?php while ($lider = mysqli_fetch_assoc($resLideres)) : ?>
                                            <option value="<?php echo $lider['Id']; ?>"
                                                <?php
                                                if (isset($_POST['id_lider']) && $_POST['id_lider'] == $lider['Id']) {
                                                    echo "selected";
                                                }
                                                ?>>
                                                <?php echo $lider['Apellido'] . ', ' . $lider['Nombre']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title mb-0">Observaciones</h5>
                                    <textarea class="form-control" name="observaciones" rows="2"
                                              placeholder="Observaciones del tema..."><?php echo isset($_POST['observaciones']) ? $_POST['observaciones'] : ''; ?></textarea>
                                </div>

                                <div class="card-body">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               name="prioridad" value="1"
                                               <?php echo (isset($_POST['prioridad'])) ? 'checked' : ''; ?>>
                                        <span class="form-check-label">
                                            Tildar si es solicitado con prioridad
                                        </span>
                                    </label>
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

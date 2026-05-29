<?php
// ============================================================
// listado_proyectos.php
// Muestra el listado de proyectos con sus estados y acciones
// La acción "Cancelar" actualiza el estado a "Cancelado" (Id=4)
// Solo el Admin puede cancelar proyectos
// ============================================================

session_start();

// Control de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "includes/conexion.php";
require_once "includes/funciones.php";

$mensaje     = "";
$tipoMensaje = "";

// ---- ACCIÓN: CANCELAR PROYECTO ----
// Se activa cuando se hace clic en el botón "Cancelar" de un proyecto
if (isset($_GET['cancelar'])) {

    // Verificar que el usuario sea Admin (IdRol=1)
    if ($_SESSION['id_rol'] == 1) {
        $id_proyecto = $_GET['cancelar'];
        $con = conectar();

        // Actualizar el estado del proyecto a 4 = "Cancelado"
        $sql = "UPDATE proyectos SET IdEstado = 4 WHERE Id = $id_proyecto";
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $mensaje     = "El proyecto fue cancelado correctamente.";
            $tipoMensaje = "success";
        } else {
            $mensaje     = "No se pudo cancelar el proyecto.";
            $tipoMensaje = "danger";
        }

        mysqli_close($con);
    } else {
        $mensaje     = "No tenés permisos para cancelar proyectos.";
        $tipoMensaje = "danger";
    }
}

// ---- CONSULTA PRINCIPAL ----
// JOIN entre proyectos, empresas, paises, estados y usuarios (lider)
// Ordenado por FechaCarga ascendente (el más antiguo primero)
$con = conectar();

$sql = "SELECT p.Id,
               p.Denominacion,
               p.FechaCarga,
               p.Prioridad,
               e.Denominacion  AS Empresa,
               pa.Denominacion AS Pais,
               est.Id          AS IdEstado,
               est.Denominacion AS Estado,
               u.Nombre        AS LiderNombre,
               u.Apellido      AS LiderApellido,
               u.Foto          AS LiderFoto
        FROM proyectos p
        JOIN empresas e   ON p.IdEmpresa = e.Id
        JOIN paises pa    ON e.IdPais    = pa.Id
        JOIN estados est  ON p.IdEstado  = est.Id
        JOIN usuarios u   ON p.IdLider   = u.Id
        ORDER BY p.FechaCarga ASC";

$resultado     = mysqli_query($con, $sql);
$cantRegistros = mysqli_num_rows($resultado);

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Proyectos - Panel</title>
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
                    <strong>Proyectos</strong> Listado general.
                </h1>

                <div class="row">
                    <div class="col-12">
                        <div class="card flex-fill">

                            <div class="card-header">

                                <!-- Mensaje de resultado de la acción cancelar -->
                                <?php if (!empty($mensaje)) : ?>
                                    <h4 class="text-<?php echo $tipoMensaje; ?>">
                                        <?php echo $mensaje; ?>
                                    </h4>
                                <?php endif; ?>

                                <!-- Cantidad de registros encontrados -->
                                <h4 class="text-info">
                                    Visualizando <?php echo $cantRegistros; ?> registros
                                </h4>

                            </div>

                            <table class="table table-hover my-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Denominación</th>
                                        <th class="d-none d-md-table-cell">Fecha Carga</th>
                                        <th class="d-none d-md-table-cell">Empresa</th>
                                        <th>Estado</th>
                                        <th class="d-none d-md-table-cell">Lider</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php
                                $contador = 1;
                                while ($proyecto = mysqli_fetch_assoc($resultado)) :
                                    // Obtener el color del badge según el estado
                                    $color = obtenerColorEstado($proyecto['IdEstado']);
                                    // Obtener el archivo de bandera según el país de la empresa
                                    $bandera = obtenerBandera($proyecto['Pais']);
                                ?>
                                    <tr>
                                        <td><?php echo $contador; ?></td>

                                        <td><?php echo $proyecto['Denominacion']; ?></td>

                                        <td class="d-none d-md-table-cell">
                                            <?php echo formatearFecha($proyecto['FechaCarga']); ?>
                                        </td>

                                        <!-- Empresa con bandera del país -->
                                        <td class="d-none d-md-table-cell">
                                            <?php if (!empty($bandera)) : ?>
                                                <img src="img/countries/<?php echo $bandera; ?>"
                                                     width="36" height="36"
                                                     class="rounded-circle me-2">
                                            <?php endif; ?>
                                            <?php echo $proyecto['Empresa']; ?>
                                        </td>

                                        <!-- Estado con color según condición -->
                                        <td>
                                            <span class="badge bg-<?php echo $color; ?>">
                                                <?php echo strtoupper($proyecto['Estado']); ?>
                                            </span>
                                        </td>

                                        <!-- Lider con foto -->
                                        <td class="d-none d-md-table-cell">
                                            <img src="img/avatars/<?php echo $proyecto['LiderFoto']; ?>"
                                                 width="36" height="36"
                                                 class="rounded-circle me-2">
                                            <?php echo $proyecto['LiderNombre'] . ' ' . $proyecto['LiderApellido']; ?>
                                        </td>

                                        <!-- Acciones -->
                                        <td>
                                            <!-- Editar: arma la URL con el Id del proyecto -->
                                            <a class="btn btn-primary btn-sm"
                                               href="editar_proyecto.php?id=<?php echo $proyecto['Id']; ?>">
                                                <span data-feather="edit"></span> Editar
                                            </a>

                                            <!-- Cancelar: solo disponible para Admin -->
                                            <?php if ($_SESSION['id_rol'] == 1) : ?>
                                                <a class="btn btn-warning btn-sm"
                                                   href="listado_proyectos.php?cancelar=<?php echo $proyecto['Id']; ?>"
                                                   onclick="return confirm('¿Confirmar cancelar este proyecto?')">
                                                    <span data-feather="alert-triangle"></span> Cancelar
                                                </a>
                                            <?php else : ?>
                                                <!-- Lider: ve el botón pero deshabilitado -->
                                                <button class="btn btn-warning btn-sm" disabled>
                                                    <span data-feather="alert-triangle"></span> Cancelar
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php
                                $contador++;
                                endwhile;
                                ?>

                                </tbody>
                            </table>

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

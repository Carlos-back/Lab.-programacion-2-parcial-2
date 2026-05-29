<?php
// ============================================================
// listado_empresas.php
// Muestra el listado de empresas ordenadas alfabéticamente
// Borrar: solo Admin. Editar: solo Admin (arma la URL)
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

// ---- ACCIÓN: BORRAR EMPRESA ----
// Se activa cuando Admin hace clic en "Borrar"
if (isset($_GET['borrar'])) {

    if ($_SESSION['id_rol'] == 1) {
        $id_empresa = $_GET['borrar'];
        $con = conectar();

        // Borrado físico del registro
        $sql       = "DELETE FROM empresas WHERE Id = $id_empresa";
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $mensaje     = "Empresa eliminada correctamente.";
            $tipoMensaje = "success";
        } else {
            $mensaje     = "No se pudo eliminar la empresa. Puede tener proyectos asociados.";
            $tipoMensaje = "danger";
        }

        mysqli_close($con);
    } else {
        $mensaje     = "No tenés permisos para eliminar empresas.";
        $tipoMensaje = "danger";
    }
}

// ---- CONSULTA PRINCIPAL ----
// JOIN con paises (para la bandera) y usuarios (para "cargada por")
// Ordenado alfabéticamente por denominación
$con = conectar();

$sql = "SELECT e.Id,
               e.Denominacion,
               e.FechaCarga,
               p.Denominacion  AS Pais,
               u.Nombre        AS CargadoPorNombre,
               u.Apellido      AS CargadoPorApellido,
               u.Foto          AS CargadoPorFoto
        FROM empresas e
        JOIN paises   p ON e.IdPais          = p.Id
        JOIN usuarios u ON e.IdUsuarioCarga  = u.Id
        ORDER BY e.Denominacion ASC";

$resultado     = mysqli_query($con, $sql);
$cantRegistros = mysqli_num_rows($resultado);

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Empresas - Panel</title>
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
                    <strong>Empresas</strong> Listado general.
                </h1>

                <div class="row">
                    <div class="col-12">
                        <div class="card flex-fill">

                            <div class="card-header">

                                <?php if (!empty($mensaje)) : ?>
                                    <h4 class="text-<?php echo $tipoMensaje; ?>">
                                        <?php echo $mensaje; ?>
                                    </h4>
                                    <hr />
                                <?php endif; ?>

                                <h4 class="text-info">
                                    Visualizando <?php echo $cantRegistros; ?> registros
                                </h4>
                                <hr />

                            </div>

                            <table class="table table-hover my-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Denominación</th>
                                        <th>Fecha de carga</th>
                                        <th>Cargada por</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php
                                $contador = 1;
                                while ($empresa = mysqli_fetch_assoc($resultado)) :
                                    $bandera = obtenerBandera($empresa['Pais']);
                                ?>
                                    <tr>
                                        <td><?php echo $contador; ?></td>

                                        <!-- Denominación con bandera del país -->
                                        <td>
                                            <?php if (!empty($bandera)) : ?>
                                                <img src="img/countries/<?php echo $bandera; ?>"
                                                     width="36" height="36"
                                                     class="rounded-circle me-2"
                                                     title="<?php echo $bandera; ?>"
                                                     alt="<?php echo $bandera; ?>">
                                            <?php endif; ?>
                                            <?php echo $empresa['Denominacion']; ?>
                                        </td>

                                        <td><?php echo formatearFecha($empresa['FechaCarga']); ?></td>

                                        <!-- Usuario que cargó el registro -->
                                        <td>
                                            <img src="img/avatars/<?php echo $empresa['CargadoPorFoto']; ?>"
                                                 width="36" height="36"
                                                 class="rounded-circle me-2"
                                                 alt="<?php echo $empresa['CargadoPorNombre']; ?>">
                                            <?php echo $empresa['CargadoPorNombre'] . ' ' . $empresa['CargadoPorApellido']; ?>
                                        </td>

                                        <!-- Acciones -->
                                        <td>
                                            <!-- Editar: arma la URL con el Id -->
                                            <?php if ($_SESSION['id_rol'] == 1) : ?>
                                                <a class="btn btn-primary btn-sm"
                                                   href="editar_empresa.php?id=<?php echo $empresa['Id']; ?>">
                                                    <span data-feather="edit"></span> Editar
                                                </a>
                                                <a class="btn btn-danger btn-sm"
                                                   href="listado_empresas.php?borrar=<?php echo $empresa['Id']; ?>"
                                                   onclick="return confirm('¿Confirmar eliminación de esta empresa?')">
                                                    <span data-feather="trash-2"></span> Borrar
                                                </a>
                                            <?php else : ?>
                                                <!-- Lider: ve los botones pero deshabilitados -->
                                                <button class="btn btn-primary btn-sm" disabled>
                                                    <span data-feather="edit"></span> Editar
                                                </button>
                                                <button class="btn btn-danger btn-sm" disabled>
                                                    <span data-feather="trash-2"></span> Borrar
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

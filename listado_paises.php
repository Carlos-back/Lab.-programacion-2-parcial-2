<?php
// ============================================================
// listado_paises.php
// Muestra el listado de países ordenados alfabéticamente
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

// ---- ACCIÓN: BORRAR PAÍS ----
if (isset($_GET['borrar'])) {

    if ($_SESSION['id_rol'] == 1) {
        $id_pais = $_GET['borrar'];
        $con     = conectar();

        // Borrado físico del registro
        $sql       = "DELETE FROM paises WHERE Id = $id_pais";
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $mensaje     = "País eliminado correctamente.";
            $tipoMensaje = "success";
        } else {
            $mensaje     = "No se pudo eliminar el país. Puede tener empresas asociadas.";
            $tipoMensaje = "danger";
        }

        mysqli_close($con);
    } else {
        $mensaje     = "No tenés permisos para eliminar países.";
        $tipoMensaje = "danger";
    }
}

// ---- CONSULTA PRINCIPAL ----
// Ordenado alfabéticamente por denominación
$con = conectar();

$sql = "SELECT Id, Denominacion
        FROM paises
        ORDER BY Denominacion ASC";

$resultado     = mysqli_query($con, $sql);
$cantRegistros = mysqli_num_rows($resultado);

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Países - Panel</title>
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
                    <strong>Paises con que trabajamos.</strong> Listado general.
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
                                        <th class="d-none d-md-table-cell">Pais</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php
                                $contador = 1;
                                while ($pais = mysqli_fetch_assoc($resultado)) :
                                    $bandera = obtenerBandera($pais['Denominacion']);
                                ?>
                                    <tr>
                                        <td><?php echo $contador; ?></td>

                                        <td><?php echo $pais['Denominacion']; ?></td>

                                        <!-- Bandera del país -->
                                        <td class="d-none d-md-table-cell">
                                            <?php if (!empty($bandera)) : ?>
                                                <img src="img/countries/<?php echo $bandera; ?>"
                                                     width="36" height="36"
                                                     class="rounded-circle me-2"
                                                     alt="<?php echo $bandera; ?>">
                                            <?php endif; ?>
                                        </td>

                                        <!-- Acciones -->
                                        <td>
                                            <?php if ($_SESSION['id_rol'] == 1) : ?>
                                                <!-- Editar: arma la URL con el Id -->
                                                <a class="btn btn-primary btn-sm"
                                                   href="editar_pais.php?id=<?php echo $pais['Id']; ?>">
                                                    <span data-feather="edit"></span> Editar
                                                </a>
                                                <!-- Borrar: elimina el registro -->
                                                <a class="btn btn-danger btn-sm"
                                                   href="listado_paises.php?borrar=<?php echo $pais['Id']; ?>"
                                                   onclick="return confirm('¿Confirmar eliminación de este país?')">
                                                    <span data-feather="trash-2"></span> Borrar
                                                </a>
                                            <?php else : ?>
                                                <!-- Lider: ve los botones deshabilitados -->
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

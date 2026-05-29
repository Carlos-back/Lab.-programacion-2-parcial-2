<?php
// ============================================================
// listado_usuarios.php
// Muestra el listado de todos los usuarios del sistema
// ============================================================

session_start();

// Control de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "includes/conexion.php";
require_once "includes/funciones.php";

// ---- CONSULTA A LA BASE DE DATOS ----
// Trae todos los usuarios haciendo JOIN con la tabla roles
// para mostrar el nombre del rol en lugar del número
$con = conectar();

$sql = "SELECT u.Id, u.Nombre, u.Apellido, u.Usuario, u.Foto,
               r.Denominacion AS Rol
        FROM usuarios u
        JOIN roles r ON u.IdRol = r.Id
        ORDER BY u.Apellido ASC";

$resultado = mysqli_query($con, $sql);

// Contar cuántos registros devolvió la consulta
$cantRegistros = mysqli_num_rows($resultado);

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Usuarios - Panel</title>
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
                    <strong>Usuarios</strong> Listado general.
                </h1>

                <div class="row">
                    <div class="col-12">
                        <div class="card flex-fill">

                            <table class="table table-hover my-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Apellido y Nombre</th>
                                        <th>Rol</th>
                                        <th>Usuario</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php
                                $contador = 1;
                                // Recorrer cada fila de resultados
                                while ($usuario = mysqli_fetch_assoc($resultado)) :
                                ?>
                                    <tr>
                                        <td><?php echo $contador; ?></td>

                                        <td>
                                            <img src="img/avatars/<?php echo $usuario['Foto']; ?>"
                                                 width="36" height="36"
                                                 class="rounded-circle me-2"
                                                 alt="<?php echo $usuario['Usuario']; ?>">
                                            <?php echo $usuario['Apellido'] . ' ' . $usuario['Nombre']; ?>
                                        </td>

                                        <td><?php echo $usuario['Rol']; ?></td>

                                        <td><?php echo $usuario['Usuario']; ?></td>

                                        <td>
                                            <!-- Editar: solo Admin puede editar usuarios -->
                                            <?php if ($_SESSION['id_rol'] == 1) : ?>
                                                <a class="btn btn-primary btn-sm"
                                                   href="editar_usuario.php?id=<?php echo $usuario['Id']; ?>">
                                                    <span data-feather="edit"></span> Editar
                                                </a>
                                                <a class="btn btn-danger btn-sm"
                                                   href="borrar_usuario.php?id=<?php echo $usuario['Id']; ?>">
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

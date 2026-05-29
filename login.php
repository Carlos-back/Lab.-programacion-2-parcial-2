<?php
// ============================================================
// login.php
// Formulario de ingreso al panel
// Controla credenciales y permisos según rol
// ============================================================

session_start();

// Si ya hay sesión activa, redirige directo al panel
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

require_once "includes/conexion.php";

// Variable que guarda el tipo de error (vacía = sin error)
$error = "";

// ---- PROCESAMIENTO DEL FORMULARIO ----
if (isset($_POST['ingresar'])) {

    $login    = $_POST['login'];
    $password = $_POST['password'];

    // Conectar a la base de datos
    $con = conectar();

    // Sanear el input para evitar problemas con caracteres especiales
    $login    = mysqli_real_escape_string($con, $login);
    $password = mysqli_real_escape_string($con, $password);

    // Buscar el usuario por nombre de usuario O por email
    // JOIN con roles para traer el nombre del rol
    $sql = "SELECT u.*, r.Denominacion AS Rol
            FROM usuarios u
            JOIN roles r ON u.IdRol = r.Id
            WHERE u.Usuario = '$login' OR u.Email = '$login'";

    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        // Usuario encontrado, verificar la contraseña
        $usuario = mysqli_fetch_assoc($resultado);

        if ($usuario['Password'] == $password) {
            // Contraseña correcta. Verificar si tiene permiso de acceso al panel.
            // Solo pueden ingresar: Administrador (IdRol=1) y Lider (IdRol=2)
            if ($usuario['IdRol'] == 1 || $usuario['IdRol'] == 2) {
                // Guardar datos del usuario en la sesión
                $_SESSION['id']       = $usuario['Id'];
                $_SESSION['usuario']  = $usuario['Usuario'];
                $_SESSION['nombre']   = $usuario['Nombre'];
                $_SESSION['apellido'] = $usuario['Apellido'];
                $_SESSION['id_rol']   = $usuario['IdRol'];
                $_SESSION['rol']      = $usuario['Rol'];
                $_SESSION['foto']     = $usuario['Foto'];

                // Redirigir al panel principal
                mysqli_close($con);
                header("Location: index.php");
                exit();

            } else {
                // El usuario existe pero su rol no tiene acceso al panel
                $error = "permisos";
            }

        } else {
            // La contraseña no coincide
            $error = "credenciales";
        }

    } else {
        // No se encontró ningún usuario con ese login o email
        $error = "credenciales";
    }

    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Ingreso al Panel</title>
    <link rel="shortcut icon" href="img/icons/icon-48x48.png" />
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">

                        <div class="card">
                            <div class="card-body">
                                <div class="m-sm-3">

                                    <div class="text-center mt-4">
                                        <img src="img/avatars/login.png" width="150" height="150">
                                        <h1 class="h2 mt-2">Ingresa tus datos.</h1>
                                    </div>

                                    <!-- Mensajes de error: solo se muestran si hay un error -->
                                    <?php if ($error == "credenciales") : ?>
                                        <div class="card-header">
                                            <h4 class="text-danger">Datos incorrectos, intenta de nuevo.</h4>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($error == "permisos") : ?>
                                        <div class="card-header">
                                            <h4 class="text-danger">No tienes permisos asignados para ingresar al panel.</h4>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Formulario de login -->
                                    <form method="post" action="">

                                        <div class="mb-3 mt-3">
                                            <label class="form-label">Login</label>
                                            <input class="form-control form-control-lg"
                                                   type="text"
                                                   name="login"
                                                   placeholder="Ingresa tu email o usuario"
                                                   value="<?php echo isset($_POST['login']) ? $_POST['login'] : ''; ?>" />
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Password</label>
                                            <input class="form-control form-control-lg"
                                                   type="password"
                                                   name="password"
                                                   placeholder="Ingresa tu password" />
                                        </div>

                                        <div class="d-grid gap-2 mt-3">
                                            <input class="btn btn-lg btn-primary"
                                                   type="submit"
                                                   name="ingresar"
                                                   value="Ingresar">
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="js/app.js"></script>
</body>
</html>

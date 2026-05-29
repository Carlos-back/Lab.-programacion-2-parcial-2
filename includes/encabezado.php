<?php
// ============================================================
// includes/encabezado.php
// Barra superior con datos del usuario logueado en sesión
// Usa: $_SESSION['nombre'], $_SESSION['apellido'],
//      $_SESSION['rol'], $_SESSION['foto']
// ============================================================
?>

<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">

            <!-- Dropdown del usuario logueado -->
            <li class="nav-item dropdown">

                <!-- Botón que muestra foto y nombre -->
                <a class="nav-link dropdown-toggle d-none d-sm-inline-block"
                   href="#" data-bs-toggle="dropdown">
                    <img src="img/avatars/<?php echo $_SESSION['foto']; ?>"
                         class="avatar img-fluid rounded me-1"
                         alt="<?php echo $_SESSION['nombre'] . ' ' . $_SESSION['apellido']; ?>" />
                    <span class="text-dark">
                        <?php echo $_SESSION['nombre'] . ' ' . $_SESSION['apellido']; ?>
                    </span>
                </a>

                <!-- Menú desplegable -->
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- Muestra el rol del usuario -->
                    <a class="dropdown-item" href="#">
                        <i class="align-middle me-1" data-feather="user"></i>
                        <?php echo strtoupper($_SESSION['rol']); ?>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="index.php">
                        <i class="align-middle me-1" data-feather="settings"></i>
                        Settings &amp; Privacy
                    </a>
                    <div class="dropdown-divider"></div>
                    <!-- Salir destruye la sesión -->
                    <a class="dropdown-item" href="salir.php">Salir</a>
                </div>

            </li>
        </ul>
    </div>
</nav>

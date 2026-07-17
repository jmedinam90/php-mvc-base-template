<header class="app-navbar">
    <nav class="navbar navbar-expand">
        <div class="container-fluid">
            <!-- LEFT -->
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link nav-toggle" id="btnToggleSidebar" href="#" aria-label="Abrir o cerrar menú lateral">
                        <i class="fa-solid fa-bars"></i>
                    </a>
                </li>
            </ul>

            <!-- CENTER -->
            <div class="navbar-center">
                <span class="navbar-system-name navbar-system-name-full">
                    Nombre completo del sistema
                </span>

                <span class="navbar-system-name navbar-system-name-short">SIGLAS - UAI</span>
            </div>

            <!-- RIGHT -->
            <ul class="navbar-nav align-items-center right-nav-link ms-auto">
                <!-- Mensajes -->
                <!-- <li class="nav-item dropdown navbar-action-desktop">
                    <a class="nav-action position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false" title="Mensajes">
                        <i class="fa-solid fa-envelope"></i>
                        <span class="nav-badge">3</span>
                    </a>

                    <ul class="dropdown-menu navbar-dropdown">
                        <li class="dropdown-header navbar-header-default">Mensajes</li>

                        <li class="navbar-message-wrapper">
                            <button type="button" class="navbar-message-item" data-tipo="mensaje" data-action="abrir-mensaje" data-id="2">
                                <span class="navbar-message-icon"><i class="fa-solid fa-envelope"></i></span>

                                <span class="navbar-message-content">
                                    <span class="navbar-message-title">Nuevo Mensaje</span>

                                    <span class="navbar-message-from">Demo</span>

                                    <span class="navbar-message-text">Muestra de mensaje dentro de aplicativos</span>
                                </span>
                            </button>
                        </li>

                        <li class="navbar-message-wrapper">
                            <button type="button" class="navbar-message-item" data-tipo="mensaje" data-action="abrir-mensaje" data-id="1">
                                <span class="navbar-message-icon"><i class="fa-solid fa-envelope"></i></span>

                                <span class="navbar-message-content">
                                    <span class="navbar-message-title">Nuevo mensaje</span>

                                    <span class="navbar-message-from">Sistema SIAP</span>

                                    <span class="navbar-message-text">Tienes un mensaje pendiente de revisar</span>
                                </span>
                            </button>
                        </li>

                        <li class="text-center">
                            <button type="button" class="btn btn-primary justify-content-center" data-tipo="mensaje" data-action="ver-todos-mensajes">
                                Ver todos
                            </button>
                        </li>
                    </ul>
                </li> -->

                <!-- Notificaciones -->
                <!-- <li class="nav-item dropdown ms-3 navbar-action-desktop">
                    <a class="nav-action position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false" title="Notificaciones">
                        <i class="fa-solid fa-bell"></i>
                        <span class="nav-dot"></span>
                    </a>

                    <ul class="dropdown-menu navbar-dropdown">
                        <li class="dropdown-header navbar-header-default">Notificaciones</li>

                        <li class="navbar-notification-wrapper">
                            <div class="navbar-notification-card" data-tipo="notificacion" data-evento="personal_registrado" data-id="1">
                                <span class="navbar-notification-icon"><i class="fa-solid fa-folder-open"></i></span>

                                <span class="navbar-notification-content">
                                    <span class="navbar-notification-title">Personal Registrado</span>

                                    <span class="navbar-notification-text">Generar usuario clave empleado: 123456789</span>
                                </span>

                                <button type="button" class="btn btn-success justify-content-center" title="Marcar como atendida" data-action="atender-notificacion" data-id="1">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </div>
                        </li>

                        <li class="navbar-notification-wrapper">
                            <div class="navbar-notification-card" data-tipo="notificacion" data-evento="personal_registrado" data-id="1">
                                <span class="navbar-notification-icon"><i class="fa-solid fa-user-shield"></i></span>

                                <span class="navbar-notification-content">
                                    <span class="navbar-notification-title">Cambio de Contraseña</span>

                                    <span class="navbar-notification-text">Tienes una actualización pendiente</span>
                                </span>

                                <button type="button" class="btn btn-success justify-content-center" title="Marcar como atendida" data-action="atender-notificacion" data-id="1">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </div>
                        </li>
                    </ul>
                </li> -->

                <!-- USER -->
                <li class="nav-item dropdown ms-3">
                    <a class="user-trigger" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-trigger-inner">
                            <!-- <span class="user-profile-alert"></span> -->

                            <span class="user-avatar"><img src="../assets/img/<?php echo $_SESSION['user']['sexo']; ?>.png" alt="Usuario"></span>

                            <span class="user-info">
                                <span class="user-name">
                                    <?= $_SESSION['user']['usuario'] ?? 'Usuario' ?>
                                </span>

                                <span class="user-role">
                                    <?= $_SESSION['user']['perfilActivo']['nombrePerfil'] ?? 'Seleccione Perfil' ?>
                                </span>
                            </span>

                            <span class="user-caret"><i class="fa-solid fa-chevron-down"></i></span>
                        </span>
                    </a>

                    <ul class="dropdown-menu navbar-dropdown navbar-profile-dropdown dropdown-body">
                        <li class="dropdown-header navbar-header-default navbar-profile-header">
                            <span class="navbar-profile-avatar"><img src="../assets/img/<?php echo $_SESSION['user']['sexo']; ?>.png" alt="Usuario"></span>

                            <span class="navbar-profile-info">
                                <span class="navbar-profile-name">
                                    <?= $_SESSION['user']['nombre'] ?? ($_SESSION['user']['nombre'] ?? 'Usuario') ?>
                                </span>

                                <span class="navbar-profile-role">
                                    <?= $_SESSION['user']['perfilActivo']['nombrePerfil'] ?? 'Seleccione Perfil' ?>
                                </span>
                            </span>
                        </li>

                        <li>
                            <span class="navbar-profile-switch-container">
                                <div class="form-floating-uai">
                                    <select class="form-select" id="perfiles_usuario">
                                        <option value="0" selected>Seleccione Perfil</option>
                                    </select>

                                    <label for="perfiles_usuario" class="required">Perfiles</label>

                                    <i class="fa-solid fa-building form-icon"></i>
                                </div>
                            </span>
                        </li>
                        <!-- Mensajes y Notificaciones -->
                        <!-- <li class="navbar-profile-mobile-actions">
                            <button type="button" class="navbar-profile-mobile-action" data-action="abrir-mensajes">
                                <span class="navbar-profile-mobile-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                    <span class="navbar-profile-mobile-badge">3</span>
                                </span>

                                <span>Mensajes</span>
                            </button>

                            <button type="button" class="navbar-profile-mobile-action" data-action="abrir-notificaciones">
                                <span class="navbar-profile-mobile-icon">
                                    <i class="fa-solid fa-bell"></i>
                                    <span class="navbar-profile-mobile-dot"></span>
                                </span>

                                <span>Notificaciones</span>
                            </button>
                        </li> -->

                        <li>
                            <button type="button" class="navbar-profile-action" id="btn-my-count">
                                <i class="fa-solid fa-user"></i>Mi cuenta
                            </button>
                        </li>

                        <li class="navbar-profile-footer text-center">
                            <button type="button" class="btn btn-danger" id="btn-logout">
                                <i class="fa-solid fa-right-from-bracket"></i>Cerrar sesión
                            </button>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
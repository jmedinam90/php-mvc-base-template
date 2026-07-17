<!-- Back To Top -->
<a href="javascript:void(0);" class="back-to-top">
    <i class="fa-solid fa-angles-up"></i>
</a>

<footer class="app-footer">
    <div class="container-fluid d-flex align-items-center gap-3">
        <div class="footer-left">
            © <?= date('Y') ?> Sistemas JM
            <span class="footer-version">v1.0</span>
        </div>
    </div>
</footer>

<!-- Theme Switcher -->
<div id="themeSwitcher">
    <button id="btnThemeToggle" class="theme-btn" type="button">
        <i class="fa-solid fa-gear fa-spin"></i>
    </button>

    <div id="themePanel" class="theme-panel">
        <p class="mb-0">Temas</p>
        <hr>

        <button type="button" class="theme-option" data-theme="theme-default">
            <span class="theme-preview theme-default-preview"></span>
        </button>

        <button type="button" class="theme-option" data-theme="theme-blue">
            <span class="theme-preview theme-blue-preview"></span>
        </button>

        <button type="button" class="theme-option" data-theme="theme-green">
            <span class="theme-preview theme-green-preview"></span>
        </button>
    </div>
</div>
<!-- End Theme Switcher -->

</div><!-- End wrapper -->

<div id="uaiToastContainer" class="uai-toast-container"></div>

<!-- Loader Global -->
<div id="appLoader" class="app-loader">
    <div class="app-loader-content">
        <img src="../assets/img/core/logo-3i.gif" alt="Cargando" class="app-loader-img">

        <div class="loader-bar">
            <div class="loader-bar-progress"></div>
        </div>

        <p id="appLoaderText">Cargando...</p>
    </div>
</div>

<!-- Libraries -->
<script src="/assets/js/libraries/jquery/jquery.min.js"></script>
<script src="/assets/js/libraries/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/assets/js/libraries/sweetalert/sweetalert2.all.min.js"></script>
<script src="/assets/js/libraries/select2/select2.min.js"></script>
<script src="/assets/js/libraries/tempusdominus/popper.min.js"></script>
<script src="/assets/js/libraries/tempusdominus/tempus-dominus.min.js"></script>
<script src="/assets/js/libraries/Chartjs/Chart.min.js"></script>

<!-- Componentes -->
<script src="/assets/js/core/components/fileinput.js"></script>

<!-- Calendario -->
<script src="/assets/js/core/components/calendar.js"></script>
<script src="/assets/js/libraries/fullcalendar/index.global.min.js"></script>

<!-- Core -->
<script src="/assets/js/core/main.js"></script>
<script src="/assets/js/core/index.js"></script>
</body>

</html>
$(function () {
    'use strict';

    /* ==========================================
     * INITIAL LOAD
    ========================================= */

    loadSavedTheme();

    showLoader();

    setTimeout(function () {
        hideLoader();
    }, 2000);

    /* ==========================================
     * SIDEBAR
    ========================================= */

    $('#btnToggleSidebar').on('click', function (e) {
        toggleSidebar(e);
    });

    /* ==========================================
     * NAVIGATION
    ========================================= */

    $('#sidebar').on('click', '.js-nav', function (e) {
        e.preventDefault();

        const title = $(this).data('title') || '';
        const view = $(this).data('view');

        if (!view) {
            return;
        }

        $('.js-nav').removeClass('active');
        $(this).addClass('active');

        if (title) {
            $('#pageTitle').text(title);
        }

        loadView(view, title);

        if (window.matchMedia('(max-width: 768px)').matches) {
            $('#wrapper').removeClass('mobile-sidebar-open');
        }
    });

    /* ==========================================
     * THEME SWITCHER
    ========================================= */

    $('#btnThemeToggle').on('click', function (e) {
        e.preventDefault();
        $('#themePanel').toggleClass('open');
    });

    $('.theme-option').on('click', function () {
        const theme = $(this).data('theme');

        if (!theme) {
            return;
        }

        applyTheme(theme);
    });

    /* ==========================================
     * BACK TO TOP
    ========================================= */

    $(window).on('scroll resize', toggleBackToTop);

    $('.back-to-top').on('click', function (e) {
        e.preventDefault();

        $('html, body').animate({ scrollTop: 0 }, 500);
    });

    toggleBackToTop();

    /* ==========================================
     * COMPONENTS INIT
    ========================================= */
    selectPerfilesSistema();

    $('#perfiles_usuario').on('change', function () {
        $('.user-role').text('Seleccione Perfil');
        $('.navbar-profile-role').text('Seleccione Perfil');
        let perfil = $(this).val().trim();

        if (perfil === '') {
            limpiarPerfilSistema();
            return;
        }

        selectPerfilSistema(perfil);
    });

    $('.back-to-top').trigger('click');

    $('#btn-logout').on('click', function () {
        logout();
    });
});

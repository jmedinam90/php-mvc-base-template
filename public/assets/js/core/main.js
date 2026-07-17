'use strict';

$.ajaxSetup({
    cache: false
});

/* ==========================================
 * SIDEBAR
========================================= */
const toggleSidebar = function (e) {
    e.preventDefault();

    if (window.matchMedia('(max-width: 768px)').matches) {
        $('#wrapper').toggleClass('mobile-sidebar-open');
        return;
    }

    $('#wrapper').toggleClass('toggled');
};

const closeSidebarSiblingCollapses = function (clickedElement) {
    const $clicked = $(clickedElement);
    const target = $clicked.attr('href');

    if (!target || !target.startsWith('#')) {
        return;
    }

    const $targetCollapse = $(target);

    if (!$targetCollapse.length) {
        return;
    }

    const $currentLi = $clicked.closest('li.nav-item');
    const $currentLevel = $currentLi.parent();

    $currentLevel.children('li.nav-item').not($currentLi).find('> .collapse.show').collapse('hide');
};

$(document).on('click', '#sidebar [data-bs-toggle="collapse"]', function () {
    closeSidebarSiblingCollapses(this);
});

const closeSidebarAllCollapses = function () {
    $('#sidebar .collapse.show').collapse('hide');
};

$(document).on('click', '#sidebar .js-nav', function () {
    const $clicked = $(this);

    if ($clicked.closest('.collapse').length) {
        const $currentLi = $clicked.closest('li.nav-item');
        const $currentLevel = $currentLi.parent();

        $currentLevel.children('li.nav-item').not($currentLi).find('> .collapse.show').collapse('hide');

        return;
    }

    closeSidebarAllCollapses();
});

/* ==========================================
 * BACK TO TOP
========================================= */
const toggleBackToTop = function () {
    const hasScroll = $(document).height() > $(window).height() + 150;
    const scrollTop = $(window).scrollTop();

    if (hasScroll && scrollTop > 150) {
        $('.back-to-top').css({
            opacity: 1,
            visibility: 'visible'
        });
    } else {
        $('.back-to-top').css({
            opacity: 0,
            visibility: 'hidden'
        });
    }
};

/* ==========================================
 * GLOBAL LOADER
========================================= */
let loaderCounter = 0;

const getLoaderElements = function () {
    return {
        loader: $('#appLoader'),
        text: $('#appLoaderText')
    };
};

const showLoader = function (message = 'Cargando...') {
    const el = getLoaderElements();

    loaderCounter++;

    el.text.text(message);

    if (!el.loader.is(':visible')) {
        el.loader.css('display', 'flex').hide().fadeIn(220);
    }
};

const hideLoader = function () {
    const el = getLoaderElements();

    loaderCounter--;

    if (loaderCounter <= 0) {
        loaderCounter = 0;

        el.loader.fadeOut(220, function () {
            el.text.text('Cargando...');
        });
    }
};

/* ==========================================
 * THEME
========================================= */
const applyTheme = function (theme) {
    const themes = 'theme-default theme-blue theme-green';

    $('body').removeClass(themes).addClass(theme);
    localStorage.setItem('uai-theme', theme);
};

const loadSavedTheme = function () {
    const savedTheme = localStorage.getItem('uai-theme');

    if (savedTheme) {
        applyTheme(savedTheme);
    }
};

/* ==========================================
 * MENUS - VIEWS
========================================= */
const buildSidebarItems = function (items, level) {
    let html = '';

    for (let i = 0; i < items.length; i++) {
        let item = items[i];
        let hasChildren = item.children && item.children.length > 0;
        let collapseId = 'menu-dyn-' + level + '-' + i + '-' + item.titulo.replace(/\s+/g, '-').toLowerCase();

        html += '<li class="nav-item">';

        if (hasChildren) {
            html += `
                <a class="nav-link" data-bs-toggle="collapse" href="#${collapseId}" role="button" aria-expanded="false">
                    <i class="${item.icono}"></i>
                    <span>${item.titulo}</span>
                    <i class="fa-solid fa-chevron-right submenu-arrow ms-auto"></i>
                </a>

                <div class="collapse" id="${collapseId}">
                    <ul class="nav flex-column sidebar-submenu">
                        ${buildSidebarItems(item.children, level + 1)}
                    </ul>
                </div>
            `;
        } else {
            html += `
                <a href="#" class="nav-link js-nav" data-view="${item.clave}" data-title="${item.titulo}">
                    <i class="${item.icono}"></i>
                    <span>${item.titulo}</span>
                </a>
            `;
        }

        html += '</li>';
    }

    return html;
};

const renderSidebarMenu = function (menu) {
    $('#sidebar-menu').html(buildSidebarItems(menu, 0));
};

const loadMenuSistema = function () {
    $.ajax({
        type: 'POST',
        url: '../src/services/menus/MenusService.php',
        async: false,
        dataType: 'json',
        data: { accion: 'loadMenuSistema' },
        beforeSend: function () { showLoader('Cargando menú...'); },
        success: function (json) {
            if (json.status === 'success') {

                renderSidebarMenu(json.data);

            } else {
                Swal.fire('No se pudo cargar el menú', '', 'error');
            }
        },
        error: function () {
            Swal.fire('Ocurrió un error al cargar el menú', '', 'error');
        },
        complete: function () { hideLoader(); }
    });
};

const loadView = function (view, title) {
    let dataSend = { view: view, _: new Date().getTime() };

    $.ajax({
        type: 'GET',
        url: '../../src/services/views/ViewsService.php',
        async: true,
        dataType: 'html',
        data: dataSend,
        beforeSend: function () { showLoader('Cargando...'); },
        success: function (response) {
            if (title) {
                $('#pageTitle').text(title);
            }

            $('#workspace').html(response);
        },
        error: function () {
            $('#workspace').html('<div class="alert alert-danger">Error al cargar la vista</div>');
        },
        complete: function () { hideLoader(); }
    });
};

$("#btn-my-count").on("click", function () {
    loadView("Mi_cuenta", "Mi cuenta");
});

/* ==========================================
 * VALIDACIONES
========================================= */
const validarTexto = function (texto, conNum = false) {
    if (conNum) {
        const regex = /^[a-zA-Z0-9._]+$/;
        return regex.test(texto);
    }

    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ,\s]+$/;
    return regex.test(texto);
};

const validarPassword = function (password) {
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[#@$.!%*?&])[A-Za-z\d#@$.!%*?&]{8,}$/;
    return regex.test(password);
};

const validarEmail = function (email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
};

const validarTelefono = function (telefono) {
    const regex = /^\d{7,15}$/;
    return regex.test(telefono);
};

const validarRuta = function (ruta) {
    const regex = /^([a-zA-Z]+\/)+[a-zA-Z]+\.php$/;
    return regex.test(ruta);
};

const validarCURP = function (curp) {
    const regexCURP = /^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[A-Z0-9]{2}$/;
    return regexCURP.test(curp);
};

const validarRFC = function (rfc) {
    const regexRFC = /^([A-ZÑ&]{3,4})\d{6}([A-Z0-9]{3})?$/;
    return regexRFC.test(rfc);
};

const validarFecha = function (fecha) {
    const regex = /^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/\d{4}$/;
    return regex.test(fecha);
};

const validarFechaHora = function (fecha) {
    const regex = /^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/\d{4} ([01][0-9]|2[0-3]):[0-5][0-9]$/;
    return regex.test(fecha);
};

const validarNumeros = function (valor) {
    const regex = /^[0-9]+$/;
    return regex.test(valor);
};

const calcularEdad = function (fechaNacimiento) {
    const hoy = new Date();
    const fecha = new Date(fechaNacimiento);

    let edad = hoy.getFullYear() - fecha.getFullYear();

    const mes = hoy.getMonth() - fecha.getMonth();

    if (mes < 0 || (mes === 0 && hoy.getDate() < fecha.getDate())) {
        edad--;
    }

    return edad;
};

/* ==========================================
 * CONFIRMACIONES
========================================= */
const confirmFunction = function (msj, text = '', functionCall, functionCancel = null) {
    const titulo = '¿' + msj + '?';

    Swal.fire({
        title: titulo,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        cancelButtonColor: 'linear-gradient(135deg, #f59e0b, #facc15)',
        confirmButtonColor: 'linear-gradient(135deg, #0f766e, #14b8a6)',
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            functionCall();
        }
    });
};

/* ==========================================
 * TOASTS
========================================= */
const showToast = function (type, title, message, timeout = 4000, copy = false) {
    const icons = {
        success: 'fa-solid fa-circle-check',
        warning: 'fa-solid fa-triangle-exclamation',
        error: 'fa-solid fa-circle-xmark',
        info: 'fa-solid fa-circle-info'
    };

    const icon = icons[type] || icons.info;

    const copyButton = copy
        ?   `<button type="button" class="uai-toast-copy" title="Copiar">
                <i class="fa-solid fa-copy"></i>
            </button>` : '';

    const toast = $(`<div class="uai-toast ${type}">
                        <i class="${icon}"></i>

                        <div class="uai-toast-content">
                            <div class="uai-toast-title">${title}</div>
                            <div class="uai-toast-message">${message}</div>
                        </div>

                        ${copyButton}

                        <button type="button" class="uai-toast-close" title="Cerrar">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>`);

    $('#uaiToastContainer').append(toast);

    let timer = null;

    function closeToast() {
        if (timer) clearTimeout(timer);

        toast.css('animation', 'toastOut 0.2s ease forwards');

        setTimeout(function () {
            toast.remove();
        }, 200);
    }

    toast.find('.uai-toast-close').on('click', closeToast);

    toast.find('.uai-toast-copy').on('click', function () {
        navigator.clipboard.writeText(message);

        $(this).html('<i class="fa-solid fa-check"></i>');

        setTimeout(() => { $(this).html('<i class="fa-solid fa-copy"></i>'); }, 1200);
    });

    if (timeout !== false && timeout !== 0) {
        timer = setTimeout(closeToast, timeout);
    }

    toast.on('mouseenter', function () {
        if (timer) clearTimeout(timer);
    });

    toast.on('mouseleave', function () {
        if (timeout !== false && timeout !== 0) {
            timer = setTimeout(closeToast, 2000);
        }
    });
};

/* ==========================================
 * DATE TIME INIT
========================================= */
const initDateTimePicker = function (selector, tipo = 'fecha', fechaActual = false) {
    const elemento = document.querySelector(selector);

    if (!elemento) return null;

    const esFechaHora = tipo === 'fechaHora';

    return new tempusDominus.TempusDominus(elemento, {
        defaultDate: fechaActual ? new Date() : undefined,

        localization: {
            locale: 'es-MX',
            format: esFechaHora ? 'dd/MM/yyyy HH:mm' : 'dd/MM/yyyy'
        },

        display: {
            viewMode: 'calendar',
            components: {
                calendar: true,
                date: true,
                month: true,
                year: true,
                decades: true,

                clock: esFechaHora,
                hours: esFechaHora,
                minutes: esFechaHora,
                seconds: false
            }
        }
    });
};

/* ==========================================
 * COMPONENT INIT HELPERS
========================================= */
const initSelect2 = function (context = document) {
    if (typeof $.fn.select2 !== 'function') {
        return;
    }

    $(context).find('.select2-uai').select2({
        width: '100%',
        placeholder: 'Seleccione una opción'
    });
};

const initDateRanges = function (context = document) {
    if (typeof flatpickr !== 'function') {
        return;
    }

    const elements = $(context).find('.date-range-uai');

    if (!elements.length) {
        return;
    }

    flatpickr(elements, {
        mode: 'range',
        dateFormat: 'Y-m-d',
        locale: 'es'
    });
};

const initBootstrapHelpers = function (context = document) {
    $(context).find('[data-bs-toggle="tooltip"]').tooltip();
    $(context).find('[data-bs-toggle="popover"]').popover();
};

const initWizardUai = function () {
    const wizard = $('#wizardUai');

    if (!wizard.length) {
        return;
    }

    let currentStep = 1;
    const totalSteps = wizard.find('.uai-step').length;

    const renderWizard = function () {
        wizard.find('.uai-step').each(function () {
            const step = Number($(this).data('step'));

            $(this)
                .removeClass('active completed')
                .toggleClass('active', step === currentStep)
                .toggleClass('completed', step < currentStep);
        });

        wizard
            .find('.uai-step-content')
            .removeClass('active')
            .filter(`[data-step-content="${currentStep}"]`)
            .addClass('active');

        $('#btnWizardPrev').prop('disabled', currentStep === 1);

        if (currentStep === totalSteps) {
            $('#btnWizardNext')
                .removeClass('btn-success')
                .addClass('btn-primary')
                .html('<i class="fa-solid fa-check"></i> Finalizar');
        } else {
            $('#btnWizardNext')
                .removeClass('btn-primary')
                .addClass('btn-success')
                .html('Siguiente <i class="fa-solid fa-arrow-right"></i>');
        }
    };

    $('#btnWizardPrev').on('click', function () {
        if (currentStep > 1) {
            currentStep--;
            renderWizard();
        }
    });

    $('#btnWizardNext').on('click', function () {
        if (currentStep < totalSteps) {
            currentStep++;
            renderWizard();
            return;
        }

        showToast('success', 'Correcto', 'Wizard finalizado correctamente.');
    });

    renderWizard();
};

/* ==========================================
 * COMPONENT NAVBAR
========================================= */
const selectPerfilesSistema = function () {
    $.ajax({
        type: 'POST',
        url: '../src/services/auth/AuthService.php',
        async: false,
        dataType: 'json',
        data: { accion: 'selectPerfilesSistema' },
        success: function (json) {
            if (json.status === 'success') {
                let options = '<option value="" selected>Seleccione Perfil</option>';

                for (let i = 0; i < json.totalCount; i++) {
                    options += '<option value="' + json.data[i] + '">' + json.data[i] + '</option>';
                }

                $('#perfiles_usuario').html(options);

                if (json.perfilActivo) {
                    $('#perfiles_usuario').closest('.navbar-profile-switch-container').hide();
                    loadMenuSistema();
                    loadView('Inicio', 'Inicio');
                } else {
                    $('.user-role').text('Seleccion Perfil');
                    $('.navbar-profile-role').text('Seleccione Perfil');
                    $('#perfiles_usuario').closest('.navbar-profile-switch-container').show();
                }
            }
        }
    });
};

const selectPerfilSistema = function (perfil) {
    $.ajax({
        type: 'POST',
        url: '../src/services/auth/AuthService.php',
        async: false,
        dataType: 'json',
        data: {
            accion: 'selectPerfilSistema',
            perfil: perfil
        },
        beforeSend: function () { showLoader('Cargando datos del perfil...'); },
        success: function (json) {
            if (json.status === 'success') {
                $('.user-role').text(json.data.nombrePerfil);
                $('.navbar-profile-role').text(json.data.nombrePerfil);
                
                loadMenuSistema();
                loadView('Inicio', 'Inicio');
            } else {
                Swal.fire(json.msj, '', 'error');
            }
        },
        complete: function () { hideLoader(); }
    });
};

const limpiarPerfilSistema = function () {
    $.ajax({
        type: 'POST',
        url: '../src/services/auth/AuthService.php',
        async: true,
        dataType: 'json',
        data: { accion: 'limpiarPerfilSistema' },
        beforeSend: function () { },
        success: function (json) {
            if (json.status === 'success') {
                $('#workspace').html('');
                $('#pageTitle').text('Bienvenido al Sistema, Elija un Perfil para poder continuar');
                $('#sidebar-menu').empty();
            }
        },
        complete: function () { }
    });
};

const logout = function () {
    $.ajax({
        type: 'POST',
        url: '../src/services/auth/AuthService.php',
        async: true,
        dataType: 'json',
        data: { accion: 'logout' },
        beforeSend: function () { showLoader('Saliendo...'); },
        success: function (json) {
            if (json.status === 'success') {
                window.location.href = json.redirect;
            } else {
                console.error('Error en logout:', response.message);
            }
        },
        error: function () {
            $('#workspace').html('<div class="alert alert-danger">Error al cerrar sesión</div>');
        },

        complete: function () { hideLoader(); }
    });
};

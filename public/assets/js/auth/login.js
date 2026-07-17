var Login = function () {
    return {
        initTogglePassword() {
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');

            if (!password || !toggle) {
                return;
            }

            toggle.addEventListener('click', function () {
                const icon = toggle.querySelector('i');
                const isHidden = password.type === 'password';

                password.type = isHidden ? 'text' : 'password';

                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);

                toggle.setAttribute('aria-label', isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña');
            });
        },
        login: function () {
            console.log('LOGIN ', AUTH_CONTEXT);

            if (typeof AUTH_CONTEXT === 'undefined' || AUTH_CONTEXT === '') {
                showToast('error', 'Error', 'No se pudo determinar el contexto de autenticación', 4000);
                return;
            }

            let error = false;
            let msj = new Array();

            let usuario = $('#usuario').val().trim();
            let passwd = $('#password').val().trim();

            if (usuario === '') {
                error = true;
                msj.push('Campo Usuario requerido');
            } else if (!validarTexto(usuario, true) || usuario.length < 5) {
                error = true;
                msj.push('Usuario cuenta con caracteres especiales no validos o no es valido');
            }

            if (passwd === '') {
                error = true;
                msj.push('Campo Contraseña requerido');
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 4000);
                }
                return;
            }

            $('#btn-auth-login').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '../auth/index.php',
                dataType: 'json',
                data: {
                    accion: 'login',
                    usuario: usuario,
                    passwd: passwd
                },
                beforeSend: function () {
                    showLoader('Validando Usuario y Contraseña');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        window.location.href = 'index.php';
                    } else {
                        hideLoader();
                        Swal.fire(
                            '<div class="swal-uai-justify">' + json.msj + '</div>' || 'No fue posible iniciar sesión.',
                            '',
                            'error'
                        );
                    }
                },
                error: function () {
                    hideLoader();
                    Swal.fire('Ocurrió un error al comunicarse con el servidor.', '', 'error');
                },
                complete: function () {
                    $('#btn-auth-login').prop('disabled', false);
                }
            });
        },
        init: function () {
            let self = this;

            self.initTogglePassword();

            $('#usuario, #password').on('keypress', function (e) {
                if (e.which === 13) {
                    e.preventDefault();
                    self.login();
                }
            });
            $('#btn-auth-login').on('click', function () {
                self.login();
            });
        }
    };
};

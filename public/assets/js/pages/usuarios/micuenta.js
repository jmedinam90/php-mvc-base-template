var Micuenta = function () {
    return {
        URLservice: '../src/services/micuenta/MicuentaService.php',
        mostrarDatos: function () {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'mostrarDatos'
                },
                beforeSend: function () {
                    showLoader('Consultando datos de la cuenta');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        $('#nombres').text(data.nombre || '');
                        $('#paterno').text(data.paterno || '');
                        $('#materno').text(data.materno || '');
                        $('#telefono').val(data.telefono || '');
                        $('#correo').val(data.correo || '');
                        $('#usuario').text(data.usuario || '');
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire(
                        'Ocurrio un error al consultar la información de la cuenta, volver a intentarlo',
                        '',
                        'error'
                    );
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        mostrarCampos: function (op = 0) {
            if (op === 0) {
                $('#telefono').prop('disabled', true);
                $('#correo').prop('disabled', true);
                $('#div-change-passwd').addClass('d-none');
                $('#div-actions-profile').addClass('d-none');
                $('#switch-change').prop('checked', false);
                $('.change-passwd').addClass('d-none');
            } else if (op === 1) {
                $('#telefono').prop('disabled', false);
                $('#correo').prop('disabled', false);
                $('#div-change-passwd').removeClass('d-none');
                $('#div-actions-profile').removeClass('d-none');
            } else if (op === 2) {
                $('.change-passwd').removeClass('d-none');
            } else if (op === 3) {
                $('.change-passwd').addClass('d-none');
            }
        },
        guardarPerfil: function (data) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Actualizando la información del perfil...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        self.mostrarDatos(data.idUsuario);

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al guardar el usuario', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarDatos: function () {
            let self = this;

            let msj = new Array();
            let error = false;

            let correo = $('#correo').val().trim();
            let telefono = $('#telefono').val().trim();

            if (correo === '' && telefono === '') {
                showToast('info', 'Información: ', 'Para guardar necesitas agregar al menos un dato disponible');
                return;
            }

            if (correo !== '') {
                if (!validarEmail(correo)) {
                    error = true;
                    msj.push('Correo no válido');
                }
            }
            if (telefono !== '') {
                if (!validarTelefono(telefono)) {
                    error = true;
                    msj.push('Teléfono no válido');
                }
            }

            let data = {
                accion: 'guardarPerfil',
                correo: correo,
                telefono: telefono
            };

            confirmFunction('Estas seguro de actualizar la información de tu perfil', 'El cambio afectara a todos los sistemas a los que tengas acceso', () =>
                self.guardarPerfil(data)
            );
        },
        guardarPassword: function (data) {
            let self = this;
            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Cambiando Contraseña...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        self.mostrarCampos(0);

                        Swal.fire(json.msj, '', 'success');
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire(
                        'Ocurrio un error al actualizar la contraseña del usuario, volver a intentarlo',
                        '',
                        'error'
                    );
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarCambio: function () {
            let self = this;
            let passwd = $('#passwd').val().trim();
            let passwdConfirm = $('#passwdConfirm').val().trim();

            let msj = new Array();
            let error = false;

            if (passwd === '') {
                error = true;
                msj.push('Ingrese la contraseña.');
            }

            if (passwdConfirm === '') {
                error = true;
                msj.push('Repita la contraseña.');
            }

            if (passwd !== '' && passwdConfirm !== '' && passwd !== passwdConfirm) {
                error = true;
                msj.push('Las contraseñas no coinciden.');
            }

            if (passwd !== '' && !validarPassword(passwd)) {
                error = true;
                msj.push(
                    'La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.'
                );
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            let data = {
                accion: 'cambiarPasswdPerfil',
                passwd: passwd
            };

            confirmFunction(
                'Desea actualizar su contraseña',
                'El cambio afectara a todos los sistemas a los que tengas acceso. La próxima vez que inicie sesión deberá usar la nueva contraseña.',
                function () {
                    self.guardarPassword(data);
                }
            );
        },
        init: function () {
            console.log('modulo cuenta');
            let self = this;

            self.mostrarDatos();

            $('#btn-profile-edit').on('click', function () {
                self.mostrarCampos(1);
            });

            $('#btn-cancel-profile').on('click', function () {
                self.mostrarCampos(0);
            });

            $('#switch-change').on('change', function () {
                let op = $(this).is(':checked') === true ? 2 : 3;
                self.mostrarCampos(op);
            });

            $('#btn-save-passwd').on('click', function () {
                self.validarCambio();
            });

            $('#btn-save-profile').on('click', function () {
                self.validarDatos();
            });
        }
    };
};

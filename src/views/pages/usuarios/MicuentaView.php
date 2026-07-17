<style>
    .mi-cuenta-card { margin: auto; width: 40%; border-radius: 10px; overflow: hidden; }
    .mi-cuenta-table { border-radius: 10px; overflow: hidden; border: 1px solid var(--mi-cuenta-border); }
    .mi-cuenta-row { font-weight: 700; min-height: 58px; }
    .mi-cuenta-label, .mi-cuenta-value,
    .mi-cuenta-input { border-bottom: 1px solid var(--mi-cuenta-border); }
    .mi-cuenta-row:last-child .mi-cuenta-label, .mi-cuenta-row:last-child .mi-cuenta-value,
    .mi-cuenta-row:last-child .mi-cuenta-input { border-bottom: none; }
    .mi-cuenta-label {
        display: flex;
        align-items: center;
        padding: 14px 20px;
        color: #ffffff;
        border-right: 1px solid var(--mi-cuenta-border);
    }
    .mi-cuenta-value, .mi-cuenta-input { display: flex; align-items: center; padding: 14px 32px; word-break: break-word; }
    .mi-cuenta-input { padding: 14px 18px; }

    /* DEFAULT */
    body.theme-default .mi-cuenta-table { --mi-cuenta-border: rgba(7, 31, 69, 0.12); background: #ffffff; }
    body.theme-default .mi-cuenta-label { background: linear-gradient(135deg, #071f45, #0b3b75); color: #ffffff; }
    body.theme-default .mi-cuenta-value, body.theme-default .mi-cuenta-input { background: #ffffff; color: #071f45; }
    body.theme-default .mi-cuenta-input .form-control { background-color: #eef3f8; color: #071f45; border-color: rgba(7, 31, 69, 0.18); }

    /* BLUE */
    body.theme-blue .mi-cuenta-table { --mi-cuenta-border: rgba(255, 255, 255, 0.18); }
    body.theme-blue .mi-cuenta-label { background: rgba(255, 255, 255, 0.14); color: #ffffff; }
    body.theme-blue .mi-cuenta-value, body.theme-blue .mi-cuenta-input { color: #ffffff; }
    body.theme-blue .mi-cuenta-input .form-control {
        background-color: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.22);
    }
    body.theme-blue .mi-cuenta-input .form-control::placeholder { color: rgba(255, 255, 255, 0.65); }

    /* GREEN */
    body.theme-green .mi-cuenta-table { --mi-cuenta-border: rgba(255, 255, 255, 0.18); }
    body.theme-green .mi-cuenta-label { background: rgba(255, 255, 255, 0.14); color: #ffffff; }
    body.theme-green .mi-cuenta-value, body.theme-green .mi-cuenta-input { color: #ffffff; }
    body.theme-green .mi-cuenta-input .form-control {
        background-color: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.22);
    }
    body.theme-green .mi-cuenta-input .form-control::placeholder { color: rgba(255, 255, 255, 0.65); }

    /* RESPONSIVE */
    @media (max-width: 1280px) { .mi-cuenta-card { width: 60%; } }
    @media (max-width: 768px) {
        .mi-cuenta-card { width: 80%; }
        .mi-cuenta-table { border-radius: 10px; }
        .mi-cuenta-row { display: block; min-height: auto; }
        .mi-cuenta-label { display: block; border-right: none; }
        .mi-cuenta-value, .mi-cuenta-input { display: block; min-height: 45px; padding: 13px 18px; }
        .uai-actions { flex-direction: column; }
        .uai-actions .btn { width: 100%; }
    }
    @media (max-width: 576px) { .mi-cuenta-card { width: 100%; } }
</style>
<div class="card mb-4 mi-cuenta-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Datos de Usuario</strong>

        <button type="button" class="btn btn-primary" id="btn-profile-edit">
            <i class="fa-solid fa-user-pen"></i>
        </button>
    </div>

    <div class="card-body">
        <div class="row mi-cuenta-table">
            <div class="col-12">
                <div class="row d-flex mi-cuenta-row">
                    <div class="col-12 col-md-6 mi-cuenta-label">NOMBRE(S)</div>
                    <div class="col-12 col-md-6 mi-cuenta-value" id="nombres"></div>
                </div>

                <div class="row d-flex mi-cuenta-row">
                    <div class="col-12 col-md-6 mi-cuenta-label">A. PATERNO</div>
                    <div class="col-12 col-md-6 mi-cuenta-value" id="paterno"></div>
                </div>

                <div class="row d-flex mi-cuenta-row">
                    <div class="col-12 col-md-6 mi-cuenta-label">A. MATERNO</div>
                    <div class="col-12 col-md-6 mi-cuenta-value" id="materno"></div>
                </div>

                <div class="row d-flex mi-cuenta-row">
                    <div class="col-12 col-md-6 mi-cuenta-label">TELÉFONO</div>
                    <div class="col-12 col-md-6 mi-cuenta-input">
                        <input type="text" id="telefono" class="form-control" disabled>
                    </div>
                </div>

                <div class="row d-flex mi-cuenta-row">
                    <div class="col-12 col-md-6 mi-cuenta-label">CORREO</div>
                    <div class="col-12 col-md-6 mi-cuenta-input">
                        <input type="text" id="correo" class="form-control" disabled>
                    </div>
                </div>

                <div class="row d-flex mi-cuenta-row">
                    <div class="col-12 col-md-6 mi-cuenta-label">USUARIO</div>
                    <div class="col-12 col-md-6 mi-cuenta-value" id="usuario"></div>
                </div>

                <div class="row d-flex mi-cuenta-row d-none" id="div-change-passwd">
                    <div class="col-12 col-md-6 mi-cuenta-label">CAMBIAR CONTRASEÑA</div>
                    <div class="col-12 col-md-6 mi-cuenta-value">
                        <div class="form-check form-switch m-0 m-auto">
                            <input class="form-check-input switch-lg" type="checkbox" id="switch-change">
                        </div>
                    </div>
                </div>

                <div class="row d-flex mi-cuenta-row d-none change-passwd">
                    <div class="col-12 col-md-6 mi-cuenta-label">* INGRESAR CONTRASEÑA</div>
                    <div class="col-12 col-md-6 mi-cuenta-input">
                        <input type="text" id="passwd" class="form-control">
                    </div>
                </div>

                <div class="row d-flex mi-cuenta-row d-none change-passwd">
                    <div class="col-12 col-md-6 mi-cuenta-label">* REPETIR CONTRASEÑA</div>
                    <div class="col-12 col-md-6 mi-cuenta-input">
                        <input type="text" id="passwdConfirm" class="form-control">
                    </div>
                </div>

                <div class="row d-flex mi-cuenta-row d-none change-passwd">
                    <div class="col-12 col-md-6 mi-cuenta-label"></div>
                    <div class="col-12 col-md-6 mi-cuenta-value justify-content-center">
                        <button type="button" class="btn btn-success" id="btn-save-passwd">
                            <i class="fa-solid fa-key"></i>
                            <span>Guardar contraseña</span>
                        </button>
                    </div>
                </div>

                <div class="row d-flex mi-cuenta-row d-none" id="div-actions-profile">
                    <div class="col-12 mi-cuenta-value justify-content-center gap-2 uai-actions">
                        <button type="button" class="btn btn-danger" id="btn-cancel-profile">
                            <i class="fa-solid fa-xmark"></i> Cancelar
                        </button>

                        <button type="button" class="btn btn-success" id="btn-save-profile">
                            <i class="fa-solid fa-key"></i>
                            <span>Guardar Perfil</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/pages/usuarios/micuenta.js"></script>
<script>
    $(function() {
        let micuenta = new Micuenta();
        window.micuenta = micuenta;
        micuenta.init();
    });
</script>
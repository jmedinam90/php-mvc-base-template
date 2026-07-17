<style>
    .inicio-hero-card, .inicio-card, .inicio-stat-card { border-radius: 12px; overflow: hidden; }
    .inicio-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 105px;
        padding: 18px;
        color: var(--theme-text);
        background: var(--theme-card-bg);
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.10);
    }
    .inicio-stat-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 22px;
    }
    .inicio-stat-value { font-size: 26px; font-weight: 800; line-height: 1.1; }
    .inicio-stat-small { font-size: 15px; }
    .inicio-stat-label { margin-top: 4px; font-size: 13px; opacity: 0.75; }
    .inicio-info-box {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        font-weight: 600;
        line-height: 1.4;
    }
    .inicio-info-box i {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    /* ---------- HERO / BIENVENIDA ---------- */
    .inicio-hero h3 { margin-bottom: 8px; font-weight: 800; }
    .inicio-hero p { margin-bottom: 0; }
    .inicio-hero-icon {
        width: 70px;
        height: 70px;
        flex: 0 0 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        font-size: 34px;
    }

    /* ---------- LISTA DE ACCESOS ---------- */
    .inicio-access-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .inicio-access-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px;
        border: 1px solid var(--theme-border);
        border-radius: 10px;
        background: transparent;
        color: var(--theme-text);
        font-weight: 700;
        text-align: left;
        transition: var(--transition-base);
    }
    .inicio-access-item:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12); }

    /* ---------- RESUMEN POR SISTEMA ---------- */
    .dashboard-sistemas-charts { margin: 0; }
    .dashboard-system-chart-card {
        padding: 18px;
        border: 1px solid var(--theme-border);
        border-radius: 14px;
        background: var(--theme-card-bg);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    }
    .dashboard-system-title {
        margin-bottom: 14px;
        color: var(--theme-text);
        font-weight: 800;
        line-height: 1.25;
        text-transform: uppercase;
    }
    .dashboard-system-chart-wrap { position: relative; height: 170px; }

    /* ---------- MÉTRICAS DE APOYO (si luego las reutilizas) ---------- */
    .dashboard-system-metric {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        color: var(--theme-text);
        border-bottom: 1px solid var(--theme-border);
    }
    .dashboard-system-metric:last-child { border-bottom: none; }
    .dashboard-system-metric span { font-size: 0.9rem; font-weight: 700; }
    .dashboard-system-metric strong { font-size: 1.1rem; font-weight: 900; }
    .metric-blue::before, .metric-green::before, .metric-gray::before {
        content: "";
        width: 10px;
        height: 10px;
        flex: 0 0 10px;
        border-radius: 50%;
    }
    .metric-blue::before { background: #0b3b75; }
    .metric-green::before { background: #168a73; }
    .metric-gray::before { background: #6b7280; }

    /* ---------- COMPARATIVA ENTRE SISTEMAS ---------- */
    .dashboard-comparativa-wrapper { position: relative; height: 280px; }

    /* ---------- DEFAULT ---------- */
    body.theme-default .inicio-hero-icon, body.theme-default .inicio-stat-icon {
        color: #ffffff;
        background: linear-gradient(135deg, #071f45, #0b3b75);
    }
    body.theme-default .inicio-hero-card { border: none; background: linear-gradient(135deg, #071f45, #0b3b75); }
    body.theme-default .inicio-hero-card .card-body, body.theme-default .inicio-hero-card h3,
    body.theme-default .inicio-hero-card p, body.theme-default .inicio-hero-card strong { color: #ffffff; }
    body.theme-default .inicio-hero-card .inicio-hero-icon {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.14);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.18);
    }
    body.theme-default .inicio-access-item:hover { background: #f1f5f9; }
    body.theme-default .dashboard-system-chart-card { background: #ffffff; }
    body.theme-default .inicio-info-box {
        color: #071f45;
        background: linear-gradient(90deg, rgba(7, 31, 69, 0.08), rgba(11, 59, 117, 0.03));
        border: 1px solid rgba(7, 31, 69, 0.14);
        border-left: 5px solid #0b3b75;
    }
    body.theme-default .inicio-info-box i { color: #ffffff; background: linear-gradient(135deg, #071f45, #0b3b75); }

    /* ---------- BLUE / GREEN ---------- */
    body.theme-blue .inicio-hero-icon, body.theme-blue .inicio-stat-icon,     body.theme-green .inicio-hero-icon,
    body.theme-green .inicio-stat-icon { color: #ffffff; background: rgba(255, 255, 255, 0.14); }
    body.theme-blue .inicio-access-item:hover, body.theme-green .inicio-access-item:hover {
        background: rgba(255, 255, 255, 0.12);
    }
    body.theme-blue .dashboard-system-chart-card, body.theme-green .dashboard-system-chart-card {
        background: rgba(0, 0, 0, 0.12);
    }
    body.theme-blue .inicio-info-box, body.theme-green .inicio-info-box {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-left: 5px solid rgba(255, 255, 255, 0.45);
    }
    body.theme-blue .inicio-info-box i, body.theme-green .inicio-info-box i {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.16);
    }

    /* =========================================================
     * RESPONSIVE
     * ========================================================= */
    @media (max-width: 768px) {
        .inicio-hero { align-items: flex-start; }
        .inicio-hero-icon { display: none; }
        .inicio-access-list { grid-template-columns: 1fr; }
        .dashboard-system-chart-wrap { height: 190px; }
        .dashboard-comparativa-wrapper { height: 340px; }
        .inicio-info-box { align-items: flex-start; }
    }
</style>

<div class="inicio-dashboard">
    <div class="card mb-4 inicio-hero-card">
        <div class="card-body">
            <div class="inicio-hero d-flex justify-content-between gap-2">
                <div class="text-start">
                    <h3 id="inicio-nombre-usuario">Bienvenido</h3>
                    <p class="mb-0" id="inicio-descripcion"></p>
                </div>

                <div class="inicio-hero-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="inicio-stat-card">
                <div class="inicio-stat-icon"><i class="fa-solid fa-user-check"></i></div>
                <div>
                    <div class="inicio-stat-value inicio-stat-small" id="inicio-adscripcion-cuenta">-</div>
                    <div class="inicio-stat-label">Adscripción</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="inicio-stat-card">
                <div class="inicio-stat-icon"><i class="fa-solid fa-id-badge"></i></div>
                <div>
                    <div class="inicio-stat-value" id="inicio-perfiles-count">0</div>
                    <div class="inicio-stat-label">Perfiles asignados</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="inicio-stat-card">
                <div class="inicio-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                <div>
                    <div class="inicio-stat-value" id="inicio-vistas-count">0</div>
                    <div class="inicio-stat-label">Vistas disponibles</div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="row g-4">
        <div class="col-12">
            <div class="card inicio-card">
                <div class="card-header">Información del sistema</div>
                <div class="card-body">
                    <p>SIAP centraliza la administración de usuarios, perfiles, menús, permisos y accesos de los sistemas internos de la UAI.</p>

                    <div class="inicio-info-box">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Los módulos visibles dependen del perfil activo y de los permisos asignados.</span>
                    </div>

                    <div class="inicio-info-box">
                        <i class="fa-solid fa-lock"></i>
                        <span>Las acciones disponibles dentro de cada módulo se controlan mediante permisos CRUD.</span>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
</div>

<!-- <div class="card inicio-card mt-4">
    <div class="card-header">Resumen operativo del sistema</div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="inicio-stat-card">
                    <div class="inicio-stat-icon"><i class="fa-solid fa-diagram-project"></i></div>
                    <div>
                        <div class="inicio-stat-value" id="dash-total-sistemas">0</div>
                        <div class="inicio-stat-label">Sistemas activos</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="inicio-stat-card">
                    <div class="inicio-stat-icon"><i class="fa-solid fa-id-card"></i></div>
                    <div>
                        <div class="inicio-stat-value" id="dash-total-perfiles">0</div>
                        <div class="inicio-stat-label">Perfiles activos</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="inicio-stat-card">
                    <div class="inicio-stat-icon"><i class="fa-solid fa-user-check"></i></div>
                    <div>
                        <div class="inicio-stat-value" id="dash-total-usuarios-hab">0</div>
                        <div class="inicio-stat-label">Usuarios habilitados</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="inicio-stat-card">
                    <div class="inicio-stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <div class="inicio-stat-value" id="dash-total-usuarios">0</div>
                        <div class="inicio-stat-label">Usuarios registrados</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<script src="../assets/js/pages/inicio/inicio.js"></script>
<script>
    $(function() {
        let inicio = new Inicio();
        inicio.init();
    });
</script>
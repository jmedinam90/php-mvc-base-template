var Inicio = function () {
    return {
        chartsSistema: [],
        chartComparativa: null,
        getChartTheme: function () {
            let isBlue = $('body').hasClass('theme-blue');
            let isGreen = $('body').hasClass('theme-green');

            if (isBlue) {
                return {
                    text: '#ffffff',
                    grid: 'rgba(255, 255, 255, 0.16)',
                    tooltipBg: 'rgba(7, 31, 69, 0.96)',
                    tooltipText: '#ffffff',
                    metricColors: {
                        perfiles: 'rgba(255, 255, 255, 0.92)',
                        usuariosHabilitados: 'rgba(94, 234, 212, 0.90)',
                        usuariosRegistrados: 'rgba(203, 213, 225, 0.85)'
                    },
                    metricBorders: {
                        perfiles: 'rgba(255, 255, 255, 1)',
                        usuariosHabilitados: 'rgba(94, 234, 212, 1)',
                        usuariosRegistrados: 'rgba(226, 232, 240, 1)'
                    },
                    systemColors: [
                        'rgba(255, 255, 255, 0.88)',
                        'rgba(56, 189, 248, 0.88)',
                        'rgba(20, 184, 166, 0.88)',
                        'rgba(251, 191, 36, 0.88)',
                        'rgba(248, 113, 113, 0.88)',
                        'rgba(196, 181, 253, 0.88)',
                        'rgba(244, 114, 182, 0.88)',
                        'rgba(45, 212, 191, 0.88)'
                    ],
                    systemBorders: [
                        'rgba(255, 255, 255, 1)',
                        'rgba(125, 211, 252, 1)',
                        'rgba(94, 234, 212, 1)',
                        'rgba(253, 224, 71, 1)',
                        'rgba(252, 165, 165, 1)',
                        'rgba(221, 214, 254, 1)',
                        'rgba(249, 168, 212, 1)',
                        'rgba(94, 234, 212, 1)'
                    ]
                };
            }

            if (isGreen) {
                return {
                    text: '#ffffff',
                    grid: 'rgba(255, 255, 255, 0.16)',
                    tooltipBg: 'rgba(15, 111, 92, 0.96)',
                    tooltipText: '#ffffff',
                    metricColors: {
                        perfiles: 'rgba(255, 255, 255, 0.92)',
                        usuariosHabilitados: 'rgba(94, 234, 212, 0.90)',
                        usuariosRegistrados: 'rgba(203, 213, 225, 0.85)'
                    },
                    metricBorders: {
                        perfiles: 'rgba(255, 255, 255, 1)',
                        usuariosHabilitados: 'rgba(153, 246, 228, 1)',
                        usuariosRegistrados: 'rgba(226, 232, 240, 1)'
                    },
                    systemColors: [
                        'rgba(255, 255, 255, 0.88)',
                        'rgba(94, 234, 212, 0.88)',
                        'rgba(251, 191, 36, 0.88)',
                        'rgba(248, 113, 113, 0.88)',
                        'rgba(203, 213, 225, 0.88)',
                        'rgba(196, 181, 253, 0.88)',
                        'rgba(244, 114, 182, 0.88)',
                        'rgba(14, 165, 233, 0.88)'
                    ],
                    systemBorders: [
                        'rgba(255, 255, 255, 1)',
                        'rgba(153, 246, 228, 1)',
                        'rgba(253, 224, 71, 1)',
                        'rgba(252, 165, 165, 1)',
                        'rgba(226, 232, 240, 1)',
                        'rgba(221, 214, 254, 1)',
                        'rgba(249, 168, 212, 1)',
                        'rgba(125, 211, 252, 1)'
                    ]
                };
            }

            return {
                text: '#071f45',
                grid: 'rgba(7, 31, 69, 0.12)',
                tooltipBg: 'rgba(7, 31, 69, 0.94)',
                tooltipText: '#ffffff',
                metricColors: {
                    perfiles: 'rgba(7, 31, 69, 0.95)',
                    usuariosHabilitados: 'rgba(11, 59, 117, 0.88)',
                    usuariosRegistrados: 'rgba(107, 114, 128, 0.82)'
                },
                metricBorders: {
                    perfiles: 'rgba(7, 31, 69, 1)',
                    usuariosHabilitados: 'rgba(11, 59, 117, 1)',
                    usuariosRegistrados: 'rgba(75, 85, 99, 1)'
                },
                systemColors: [
                    'rgba(7, 31, 69, 0.92)',
                    'rgba(22, 138, 115, 0.88)',
                    'rgba(107, 114, 128, 0.82)',
                    'rgba(245, 158, 11, 0.85)',
                    'rgba(139, 92, 246, 0.85)',
                    'rgba(220, 38, 38, 0.85)',
                    'rgba(14, 165, 233, 0.85)',
                    'rgba(236, 72, 153, 0.85)'
                ],
                systemBorders: [
                    'rgba(7, 31, 69, 1)',
                    'rgba(15, 111, 92, 1)',
                    'rgba(75, 85, 99, 1)',
                    'rgba(180, 83, 9, 1)',
                    'rgba(109, 40, 217, 1)',
                    'rgba(153, 27, 27, 1)',
                    'rgba(3, 105, 161, 1)',
                    'rgba(190, 24, 93, 1)'
                ]
            };
        },
        getSystemColor: function (idSistema, theme) {
            let idx = (parseInt(idSistema, 10) - 1) % theme.systemColors.length;

            return {
                background: theme.systemColors[idx],
                border: theme.systemBorders[idx]
            };
        },
        renderCardsSistemasChart: function (sistemas) {
            let self = this;
            let html = '';

            if (!sistemas || sistemas.length === 0) {
                $('#dashboard-sistemas-charts').html(`
                    <div class="alert alert-info mb-0">
                        No existen sistemas disponibles para mostrar en el dashboard.
                    </div>
                `);
                return;
            }

            for (let i = 0; i < self.chartsSistema.length; i++) {
                self.chartsSistema[i].destroy();
            }

            self.chartsSistema = [];

            for (let i = 0; i < sistemas.length; i++) {
                let sistema = sistemas[i];
                let canvasId = 'chart-sistema-' + sistema.idSistema;

                html += `<div class="col-12 col-md-6 col-lg-4 dashboard-system-chart-card">
                            <div class="row dashboard-system-title text-center">${sistema.nombreSistema}</div>

                            <div class="row g-3 align-items-center">
                                <div class="col-12">
                                    <div class="dashboard-system-chart-wrap"><canvas id="${canvasId}"></canvas></div>
                                </div>
                            </div>
                        </div>`;
            }

            $('#dashboard-sistemas-charts').html(html);

            setTimeout(function () {
                for (let i = 0; i < sistemas.length; i++) {
                    self.buildSystemChart('chart-sistema-' + sistemas[i].idSistema, sistemas[i]);
                }
            }, 100);
        },
        buildSystemChart: function (canvasId, sistema) {
            let ctx = document.getElementById(canvasId);

            if (!ctx) {
                return;
            }

            let theme = this.getChartTheme();

            let chart = new Chart(ctx, {
                type: 'horizontalBar',
                data: {
                    labels: ['Perfiles', 'Usuarios habilitados', 'Usuarios registrados'],
                    datasets: [
                        {
                            data: [sistema.totalPerfiles, sistema.usuariosHabilitados, sistema.usuariosRegistrados],
                            backgroundColor: [
                                theme.metricColors.perfiles,
                                theme.metricColors.usuariosHabilitados,
                                theme.metricColors.usuariosRegistrados
                            ],
                            borderColor: [
                                theme.metricBorders.perfiles,
                                theme.metricBorders.usuariosHabilitados,
                                theme.metricBorders.usuariosRegistrados
                            ],
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { display: false },
                    tooltips: {
                        enabled: true,
                        backgroundColor: theme.tooltipBg,
                        titleFontColor: theme.tooltipText,
                        bodyFontColor: theme.tooltipText
                    },
                    scales: {
                        xAxes: [
                            {
                                ticks: {
                                    beginAtZero: true,
                                    precision: 0,
                                    fontColor: theme.text
                                },
                                gridLines: { color: theme.grid }
                            }
                        ],
                        yAxes: [
                            {
                                gridLines: { display: false },
                                ticks: {
                                    fontSize: 11,
                                    fontColor: theme.text
                                }
                            }
                        ]
                    },
                    layout: {
                        padding: {
                            top: 5,
                            right: 15,
                            bottom: 5,
                            left: 5
                        }
                    }
                }
            });

            this.chartsSistema.push(chart);
        },
        renderComparativaSistemasChart: function (sistemas) {
            if (!sistemas || sistemas.length === 0) {
                return;
            }

            let ctx = document.getElementById('chart-comparativa-sistemas');

            if (!ctx) {
                return;
            }

            let theme = this.getChartTheme();

            if (this.chartComparativa) {
                this.chartComparativa.destroy();
            }

            let labels = ['Perfiles', 'Usuarios registrados', 'Usuarios habilitados'];
            let datasets = [];
            for (let i = 0; i < sistemas.length; i++) {
                let sistema = sistemas[i];
                let systemColor = this.getSystemColor(sistema.idSistema, theme);

                datasets.push({
                    label: sistema.nombreSistema,
                    data: [sistema.totalPerfiles, sistema.usuariosRegistrados, sistema.usuariosHabilitados],
                    backgroundColor: systemColor.background,
                    borderColor: systemColor.border,
                    borderWidth: 1
                });
            }

            this.chartComparativa = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            fontColor: theme.text,
                            boxWidth: 14,
                            fontSize: 11
                        }
                    },
                    tooltips: {
                        enabled: true,
                        mode: 'index',
                        intersect: false,
                        backgroundColor: theme.tooltipBg,
                        titleFontColor: theme.tooltipText,
                        bodyFontColor: theme.tooltipText
                    },
                    scales: {
                        yAxes: [
                            {
                                ticks: {
                                    beginAtZero: true,
                                    precision: 0,
                                    fontColor: theme.text
                                },
                                gridLines: { color: theme.grid }
                            }
                        ],
                        xAxes: [
                            {
                                ticks: {
                                    fontSize: 11,
                                    fontColor: theme.text
                                },
                                gridLines: { display: false }
                            }
                        ]
                    },
                    layout: {
                        padding: {
                            top: 10,
                            right: 15,
                            bottom: 5,
                            left: 5
                        }
                    }
                }
            });
        },
        dashboard: function () {
            let self = this;

            $.ajax({
                type: 'POST',
                url: '../src/services/inicio/InicioService.php',
                async: true,
                dataType: 'json',
                data: { accion: 'dataProfile' },
                beforeSend: function () {
                    showLoader('Cargando inicio...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        // let dash = data.dashboardSistema;

                        $('#inicio-nombre-usuario').text('Bienvenido, ' + data.nombreUsuario);

                        let descripcion = 'Actualmente trabaja con el perfil <strong>' + data.perfil;
                        descripcion += '</strong> dentro de <strong>' + data.sistema + '</strong>';
                        $('#inicio-descripcion').html(descripcion);

                        $('#inicio-perfiles-count').text(data.totalPerfiles);
                        $('#inicio-vistas-count').text(data.totalVistas);
                        $('#inicio-adscripcion-cuenta').text(data.adscripcion);

                        // self.renderCardsSistemasChart(dash.sistemas);
                        // self.renderComparativaSistemasChart(dash.sistemas);
                    } else {
                        showToast('error', 'Error', json.msj);
                    }
                },
                error: function () {
                    showToast('error', 'Error', 'No se pudo cargar la información de inicio');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        init: function () {
            console.log('modulo inicio');

            let self = this;
            self.dashboard();
        }
    };
};

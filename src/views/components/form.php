<div class="card mb-4">
    <div class="card-header">
        Componentes de formulario
    </div>

    <div class="card-body">
        <div class="row g-4">

            <!-- INPUT TEXT -->
            <div class="col-md-6">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="inputTexto" placeholder=" ">
                    <label for="inputTexto" class="required">Texto</label>
                    <i class="fa-solid fa-keyboard form-icon"></i>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="col-md-6">
                <div class="form-floating-uai">
                    <input type="email" class="form-control" id="inputEmail" placeholder=" ">
                    <label for="inputEmail">Correo electrónico</label>
                    <i class="fa-solid fa-envelope form-icon"></i>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="col-md-6">
                <div class="form-floating-uai">
                    <input type="password" class="form-control" id="inputPassword" placeholder=" ">
                    <label for="inputPassword">Contraseña</label>
                    <i class="fa-solid fa-lock form-icon"></i>
                </div>
            </div>

            <!-- NUMBER -->
            <div class="col-md-6">
                <div class="form-floating-uai">
                    <input type="number" class="form-control" id="inputNumero" placeholder=" ">
                    <label for="inputNumero">Número</label>
                    <i class="fa-solid fa-hashtag form-icon"></i>
                </div>
            </div>

            <!-- DATE -->
            <div class="col-md-6">
                <div class="form-floating-uai">
                    <input type="date" class="form-control" id="inputFecha" placeholder=" ">
                    <label for="inputFecha">Fecha</label>
                    <i class="fa-solid fa-calendar-days form-icon"></i>
                </div>
            </div>

            <!-- TEXTAREA -->
            <div class="col-12">
                <div class="form-floating-uai textarea">
                    <textarea class="form-control" id="inputObservaciones" placeholder=" "></textarea>
                    <label for="inputObservaciones">Observaciones</label>
                    <i class="fa-solid fa-message form-icon"></i>
                </div>
            </div>

            <!-- SELECT -->
            <?php include_once __DIR__ . "/../components/select.php"; ?>

            <!-- CHECKBOX -->
            <div class="col-md-4">
                <label class="form-label-uai">Checkbox</label>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="checkActivo">
                    <label class="form-check-label" for="checkActivo">
                        Activo
                    </label>
                </div>
            </div>

            <!-- RADIO -->
            <div class="col-md-4">
                <label class="form-label-uai">Radio</label>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radioEstado" id="radioSi">
                    <label class="form-check-label" for="radioSi">
                        Sí
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radioEstado" id="radioNo">
                    <label class="form-check-label" for="radioNo">
                        No
                    </label>
                </div>
            </div>

            <!-- SWITCHES -->
            <div class="col-md-4">
                <label class="form-label-uai">Switch</label>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input switch-sm" type="checkbox" id="switchSmall">
                    <label class="form-check-label" for="switchSmall">
                        Pequeño
                    </label>
                </div>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="switchNormal" checked>
                    <label class="form-check-label" for="switchNormal">
                        Normal
                    </label>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input switch-lg" type="checkbox" id="switchLarge">
                    <label class="form-check-label" for="switchLarge">
                        Grande
                    </label>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- File input -->
<?php include_once __DIR__ . "/../components/fileinput.php"; ?>

<div class="card mb-4">
    <div class="card-header">
        Botones
    </div>

    <div class="card-body">

        <button class="btn btn-primary me-2">
            <i class="fa-solid fa-magnifying-glass"></i>
            Consultar
        </button>

        <button class="btn btn-success me-2">
            <i class="fa-solid fa-check"></i>
            Guardar
        </button>

        <button class="btn btn-warning me-2">
            <i class="fa-solid fa-pen"></i>
            Editar
        </button>

        <button class="btn btn-danger">
            <i class="fa-solid fa-trash"></i>
            Eliminar
        </button>

    </div>
</div>
<div class="card mb-4">
    <div class="card-header">
        Wizard institucional
    </div>

    <div class="card-body">

        <div class="uai-wizard" id="wizardUai">

            <div class="uai-steps mb-4">
                <div class="uai-step active" data-step="1">
                    <span>1</span>
                    <p>Datos generales</p>
                </div>

                <div class="uai-step" data-step="2">
                    <span>2</span>
                    <p>Revisión</p>
                </div>

                <div class="uai-step" data-step="3">
                    <span>3</span>
                    <p>Confirmación</p>
                </div>
            </div>

            <div class="uai-step-content active" data-step-content="1">
                <h5>Datos generales</h5>
                <p>Captura la información inicial del trámite o registro.</p>
            </div>

            <div class="uai-step-content" data-step-content="2">
                <h5>Revisión</h5>
                <p>Verifica que la información capturada sea correcta.</p>
            </div>

            <div class="uai-step-content" data-step-content="3">
                <h5>Confirmación</h5>
                <p>Confirma la operación antes de guardar.</p>
            </div>

            <div class="uai-wizard-actions mt-4">
                <button type="button" class="btn btn-primary" id="btnWizardPrev" disabled>
                    <i class="fa-solid fa-arrow-left"></i>
                    Anterior
                </button>

                <button type="button" class="btn btn-success" id="btnWizardNext">
                    Siguiente
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

        </div>

    </div>
</div>
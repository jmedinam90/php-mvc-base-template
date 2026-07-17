<div class="card mb-4">
    <div class="card-header">
        Modales
    </div>

    <div class="card-body">
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#modalUaiDefault">
            <i class="fa-solid fa-window-restore"></i>
            Abrir modal
        </button>

        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalUaiConfirm">
            <i class="fa-solid fa-triangle-exclamation"></i>
            Confirmación
        </button>
    </div>
</div>

<!-- Modal base -->
<div class="modal fade" id="modalUaiDefault" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-uai">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Modal institucional
                </h5>

                <button type="button" class="btn-close btn-close-uai" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <p>
                    Este modal se adapta al tema activo y puede usarse para formularios,
                    vistas de detalle o edición de información.
                </p>

                <div class="form-floating-uai mt-4">
                    <input type="text" class="form-control" placeholder=" ">
                    <label>Nombre del registro</label>
                    <i class="fa-solid fa-file-lines form-icon"></i>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark"></i>
                    Cancelar
                </button>

                <button type="button" class="btn btn-success">
                    <i class="fa-solid fa-check"></i>
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal confirmación -->
<div class="modal fade" id="modalUaiConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-uai modal-uai-danger">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Confirmar acción
                </h5>

                <button type="button" class="btn-close btn-close-uai" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                ¿Seguro que deseas eliminar este registro? Esta acción no se puede deshacer.
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i>
                    Regresar
                </button>

                <button type="button" class="btn btn-danger">
                    <i class="fa-solid fa-trash"></i>
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>
(function () {
    const box = $('#uaiFileBox');
    const input = $('#uaiFileInput');

    const drop = box.find('.uai-file-drop');
    const info = box.find('.uai-file-info');
    const preview = box.find('.uai-file-preview');

    const fileName = box.find('.file-name');
    const removeBtn = box.find('.remove-file');

    // Click abrir
    drop.on('click', function () {
        input.click();
    });

    // Selección manual
    input.on('change', function () {
        handleFile(this.files[0]);
    });

    // Drag events
    drop.on('dragover', function (e) {
        e.preventDefault();
        box.addClass('dragover');
    });

    drop.on('dragleave', function () {
        box.removeClass('dragover');
    });

    drop.on('drop', function (e) {
        e.preventDefault();
        box.removeClass('dragover');

        const file = e.originalEvent.dataTransfer.files[0];
        handleFile(file);
    });

    // Manejo archivo
    function handleFile(file) {
        if (!file) return;

        fileName.text(file.name);

        info.removeClass('d-none');

        // Preview si es imagen
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.find('img').attr('src', e.target.result);
                preview.removeClass('d-none');
            };

            reader.readAsDataURL(file);
        } else {
            preview.addClass('d-none');
        }
    }

    // Eliminar archivo
    removeBtn.on('click', function () {
        input.val('');
        info.addClass('d-none');
        preview.addClass('d-none');
    });
})();

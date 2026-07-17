
/* ------------------------------------------------------------------------
| Convención de nomenclatura de campos
|--------------------------------------------------------------------------
|
| Catálogos:
| - Llave primaria:
|     cveNombreCatalogo
|
| - Descripción visible:
|     desNombreCampo
|
| Ejemplo:
|     cveTipoAdscripcion
|     desTipoAdscripcion
|
|--------------------------------------------------------------------------
|
| Tablas operativas / referenciales:
| - Llave primaria:
|     idNombreTabla
|
| - Campo descriptivo principal:
|     nombreTabla
|
| Ejemplo:
|     idAdscripcion
|     nombreAdscripcion
|
|--------------------------------------------------------------------------
|
| Regla de modelado:
| - Campos con únicamente dos opciones:
|     utilizar CHAR(1) con valores S / N.
|
| - Campos con más de dos opciones:
|     modelar mediante catálogo o tabla relacionada.
|
| - Evitar ENUM para opciones configurables.
|
|------------------------------------------------------------------------ */

-- =========================
-- ACCIONES
-- =========================
CREATE TABLE acciones (
    cveAccion INT AUTO_INCREMENT PRIMARY KEY,
    desAccion VARCHAR(150) NOT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    INDEX idx_acciones_activo (activo),
    INDEX idx_acciones_registro (fechaRegistro)
) ENGINE=InnoDB;

-- =========================
-- BITACORA SISTEMA
-- =========================
CREATE TABLE bitacora_movimientos (
    idBitacoraMovimiento INT AUTO_INCREMENT PRIMARY KEY,
    cveAccion INT NOT NULL,
    txtAccion VARCHAR(255) NOT NULL,
    estatus VARCHAR(20) NOT NULL,
    idUsuario INT NULL,
    ipOrigen VARCHAR(45) NULL,
    tipo VARCHAR(20) NOT NULL, -- TEXTO / JSON
    observaciones TEXT NULL, -- Texto o JSON con el detalle del movimiento
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_bm_accion (cveAccion),
    INDEX idx_bm_usuario (idUsuario),
    INDEX idx_bm_estatus (estatus),
    INDEX idx_bm_fecha (fechaRegistro),
    INDEX idx_bm_activo (activo),
    
    CONSTRAINT fk_bm_accion FOREIGN KEY (cveAccion) REFERENCES acciones(cveAccion),
    -- CONSTRAINT fk_bm_usuario FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario)
) ENGINE=InnoDB;










/*
-- PostGreSql
-- Creación de la BD
-- Author: Rafael Morones Burgos.
-- Version: 1.1.0
-- Since: 05/10/2026
*/

-- -----------------------------------------------------
-- Tabla "Rol"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS rol (
    id_rol       SERIAL PRIMARY KEY,
    nombre       VARCHAR(50) NOT NULL UNIQUE,
    descripcion  VARCHAR(255)
);

-- -----------------------------------------------------
-- Tabla "Muelle"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS muelle (
    id_muelle       SERIAL PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL, 
    descripcion     TEXT,
    direccion       VARCHAR(255),
    localidad       VARCHAR(100),
    provincia       VARCHAR(100) DEFAULT 'Málaga',
    codigo_postal   VARCHAR(10),
    latitud         DECIMAL(10,7),
    longitud        DECIMAL(10,7),
    telefono        VARCHAR(20),
    email           VARCHAR(255),
    horario         VARCHAR(100),
    activo          BOOLEAN DEFAULT TRUE, 
    fecha_alta      TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);

-- -----------------------------------------------------
-- Tabla "Usuario"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario        SERIAL PRIMARY KEY, 
    nombre            VARCHAR(100) NOT NULL,
    apellidos         VARCHAR(150) NOT NULL,
    email             VARCHAR(255) NOT NULL UNIQUE, 
    password          VARCHAR(255) NOT NULL, 
    telefono          VARCHAR(20), 
    documento_tipo    VARCHAR(20) NOT NULL,
    numero_documento  VARCHAR(30) NOT NULL UNIQUE, 
    direccion         VARCHAR(255), 
    fecha_registro    TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
    activo            BOOLEAN DEFAULT TRUE, 
    id_rol            INT NOT NULL, 
    id_muelle         INT, 
    CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol)
        REFERENCES rol(id_rol)
        ON DELETE RESTRICT 
        ON UPDATE CASCADE,
    CONSTRAINT fk_usuario_muelle FOREIGN KEY (id_muelle)
        REFERENCES muelle(id_muelle)
        ON DELETE SET NULL 
        ON UPDATE CASCADE,
    CONSTRAINT chk_documento_tipo CHECK (documento_tipo IN ('DNI', 'NIE', 'Pasaporte'))
);

-- -----------------------------------------------------
-- Tabla "Embarcacion"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS embarcacion (
    id_embarcacion   SERIAL PRIMARY KEY, 
    nombre           VARCHAR(100) NOT NULL, 
    matricula        VARCHAR(50) NOT NULL UNIQUE, 
    tipo             VARCHAR(50), -- El tipo es opcional (Velero, Motora, Superyate, etc.)
    eslora           DECIMAL(5,2) NOT NULL, 
    manga            DECIMAL(5,2) NOT NULL, 
    calado           DECIMAL(5,2) NOT NULL, 
    bandera          VARCHAR(50), 
    numero_poliza_seguro VARCHAR(50), 
    vencimiento_seguro DATE, 
    mmsi             VARCHAR(20), 
    capacidad        INT, 
    fecha_alta       TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);

-- -----------------------------------------------------
-- Tabla "usuario_embarcacion"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS usuario_embarcacion (
    id_usuario       INT NOT NULL, 
    id_embarcacion   INT NOT NULL, 
    rol              VARCHAR(30) NOT NULL DEFAULT 'propietario', 
    fecha_asociacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
    PRIMARY KEY (id_usuario, id_embarcacion), 
    CONSTRAINT fk_ue_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_ue_embarcacion FOREIGN KEY (id_embarcacion)
        REFERENCES embarcacion(id_embarcacion)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT chk_ue_rol CHECK (rol IN ('propietario', 'copropietario', 'gestor'))
);

-- -----------------------------------------------------
-- Tabla "Amarre"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS amarre (
    id_amarre       SERIAL PRIMARY KEY, 
    id_muelle       INT NOT NULL,       
    numero          VARCHAR(20) NOT NULL, 
    eslora_max      DECIMAL(5,2) NOT NULL,  
    manga_max       DECIMAL(5,2) NOT NULL,  
    calado_max      DECIMAL(5,2) NOT NULL,
    estado          VARCHAR(20) NOT NULL DEFAULT 'disponible', 
    tarifa_base     DECIMAL(8,2) NOT NULL, 
    observaciones   TEXT,                  
    activo          BOOLEAN DEFAULT TRUE,  
    fecha_alta      TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
    CONSTRAINT fk_amarre_muelle FOREIGN KEY (id_muelle) 
        REFERENCES muelle(id_muelle)
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    CONSTRAINT uq_amarre_muelle_numero UNIQUE (id_muelle, numero),
    CONSTRAINT chk_amarre_estado CHECK (estado IN ('disponible', 'ocupado', 'mantenimiento', 'reservado')),
    CONSTRAINT chk_amarre_dimensiones CHECK (eslora_max > 0 AND manga_max > 0 AND calado_max > 0),
    CONSTRAINT chk_amarre_tarifa CHECK (tarifa_base >= 0)
);

-- -----------------------------------------------------
-- Tabla "Servicio"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS servicio (
    id_servicio     SERIAL PRIMARY KEY, 
    nombre          VARCHAR(100) NOT NULL UNIQUE, 
    descripcion     TEXT, 
    categoria       VARCHAR(50) NOT NULL,
    precio_base     DECIMAL(8,2) NOT NULL DEFAULT 0,
    unidad_cobro    VARCHAR(30) NOT NULL DEFAULT 'por servicio', 
    activo          BOOLEAN DEFAULT TRUE, 
    fecha_alta      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_servicio_categoria CHECK (categoria IN (
        'suministro', 'limpieza', 'mantenimiento', 'combustible', 'alquiler', 'personal', 'otro'
    )),
    CONSTRAINT chk_servicio_unidad CHECK (unidad_cobro IN (
        'por servicio', 'por día', 'por hora', 'por consumo', 'por metro'
    )),
    CONSTRAINT chk_servicio_precio CHECK (precio_base >= 0)
);

-- -----------------------------------------------------
-- Tabla "muelle_servicio"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS muelle_servicio (
    id_muelle       INT NOT NULL,
    id_servicio     INT NOT NULL,
    precio          DECIMAL(8,2),      
    disponible      BOOLEAN DEFAULT TRUE,   
    observaciones   TEXT, 
    PRIMARY KEY (id_muelle, id_servicio), 
    CONSTRAINT fk_ms_muelle FOREIGN KEY (id_muelle)
        REFERENCES muelle(id_muelle)
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    CONSTRAINT fk_ms_servicio FOREIGN KEY (id_servicio)
        REFERENCES servicio(id_servicio)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT chk_ms_precio CHECK (precio IS NULL OR precio >= 0)
);

-- -----------------------------------------------------
-- Tabla "reserva"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS reserva (
    id_reserva      SERIAL PRIMARY KEY, 
    codigo_reserva  VARCHAR(20) NOT NULL UNIQUE, 
    id_usuario      INT NOT NULL,
    id_embarcacion  INT NOT NULL,
    id_amarre       INT NOT NULL,
    fecha_entrada   DATE NOT NULL,
    fecha_salida    DATE NOT NULL,
    estado          VARCHAR(20) NOT NULL DEFAULT 'pendiente',
    precio_total    DECIMAL(10,2) NOT NULL DEFAULT 0,
    observaciones   TEXT, 
    fecha_creacion  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reserva_usuario FOREIGN KEY (id_usuario) 
      REFERENCES usuario(id_usuario) 
      ON DELETE RESTRICT 
      ON UPDATE CASCADE,
    CONSTRAINT fk_reserva_embarcacion FOREIGN KEY (id_embarcacion)
      REFERENCES embarcacion(id_embarcacion) 
      ON DELETE RESTRICT
      ON UPDATE CASCADE,
    CONSTRAINT fk_reserva_amarre FOREIGN KEY (id_amarre)
     REFERENCES amarre(id_amarre)
      ON DELETE RESTRICT 
      ON UPDATE CASCADE,
    CONSTRAINT chk_reserva_fechas CHECK (fecha_salida > fecha_entrada),
    CONSTRAINT chk_reserva_estado CHECK (estado IN ('pendiente', 'confirmada', 'cancelada', 'finalizada')),
    CONSTRAINT chk_reserva_precio CHECK (precio_total >= 0)
);

/*
CORRECCIÓN U03: el profesor indicó que nada en la BD impedía dos reservas
del mismo amarre con fechas solapadas. Se añade exclusión GiST sobre
(id_amarre, rango de fechas). Requiere btree_gist. Las canceladas no bloquean.
Rango [fecha_entrada, fecha_salida) — quien sale el día D libera ese día.
*/
CREATE EXTENSION IF NOT EXISTS btree_gist;

ALTER TABLE reserva DROP CONSTRAINT IF EXISTS excl_reserva_amarre_fechas;
ALTER TABLE reserva
    ADD CONSTRAINT excl_reserva_amarre_fechas
    EXCLUDE USING gist (
        id_amarre WITH =,
        daterange(fecha_entrada, fecha_salida, '[)') WITH &&
    )
    WHERE (estado <> 'cancelada');

-- -----------------------------------------------------
-- Tabla "reserva_servicio"
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS reserva_servicio (
    id_reserva       INT NOT NULL,
    id_servicio      INT NOT NULL,
    cantidad         INT NOT NULL DEFAULT 1,
    precio_unitario  DECIMAL(8,2) NOT NULL,
    subtotal         DECIMAL(10,2) NOT NULL,
    fecha_contratacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_reserva, id_servicio),
    CONSTRAINT fk_rs_reserva FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_rs_servicio FOREIGN KEY (id_servicio)
        REFERENCES servicio(id_servicio)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT chk_rs_cantidad CHECK (cantidad > 0),
    CONSTRAINT chk_rs_precio CHECK (precio_unitario >= 0),
    CONSTRAINT chk_rs_subtotal CHECK (subtotal >= 0)
);
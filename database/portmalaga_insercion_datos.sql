/*
-- PostGreSql
-- Insercción de datos
-- Author: Rafael Morones Burgos.
-- Version: 1.1.0
-- Since: 17/10/2026
*/

/*
CORRECCIÓN U03: el script de inserción no era repetible (claves duplicadas).
TRUNCATE + RESTART IDENTITY permite reconstruir el entorno cuantas veces haga falta.
*/
TRUNCATE TABLE
    reserva_servicio,
    reserva,
    muelle_servicio,
    usuario_embarcacion,
    amarre,
    embarcacion,
    usuario,
    servicio,
    muelle,
    rol
RESTART IDENTITY CASCADE;

-- 1. TABLA ROL
INSERT INTO rol (
    nombre,
    descripcion
) VALUES

(
    'cliente',
    'Usuario que consulta disponibilidad y realiza reservas de amarres'
),
(
    'empleado',
    'Personal de puerto que gestiona amarres, reservas y tarifas'
),
(
    'administrador',
    'Acceso total al sistema, gestión de usuarios y configuración global'
)
;

-- 2. TABLA MUELLE 
INSERT INTO muelle (
    nombre,
    descripcion,
    direccion,
    localidad,
    provincia,
    codigo_postal,
    latitud,
    longitud,
    telefono,
    email,
    horario
) VALUES

(
    'Puerto Deportivo de Benalmádena',
    'Puerto deportivo con más de 1000 amarres',
    'Edificio de Capitanía, 29630 Benalmádena Costa',
    'Benalmádena',
    'Málaga',
    '29630',
    36.5972172,
    -4.5104814,
    '952577022',
    'info@puertobenalmadena.es',
    'L-D 08:00-20:00'
),
(
    'Puerto Deportivo de Fuengirola',
    'Puerto con 226 atraques y servicios de marinería',
    'Paseo Marítimo, s/n',
    'Fuengirola',
    'Málaga',
    '29640',
    36.5417,
    -4.6167,
    '952468000',
    'puertofuengirola@hotmail.com',
    'L-D 08:00-21:00'
),
(
    'Puerto de Cabopino',
    'Puerto deportivo con 169 puestos de amarre',
    'Puerto de Cabopino, s/n',
    'Marbella',
    'Málaga',
    '29604',
    36.4847503,
    -4.7398260,
    '952831975',
    'info@eppa.es',
    'L-D 09:00-19:00'
),
(
    'Puerto Deportivo de Marbella',
    'Puerto deportivo con servicios de agua y electricidad',
    'Puerto Deportivo, s/n',
    'Marbella',
    'Málaga',
    '29602',
    36.5047,
    -4.8915,
    '952000000',
    'puertodeportivo@marbella.es',
    'L-D 08:00-20:00'
),
(
    'Puerto Banús',
    'Puerto de lujo con zona comercial y de ocio',
    'José Banús, s/n',
    'Marbella',
    'Málaga',
    '29660',
    36.4869237,
    -4.9517075,
    '952000000',
    'info@puertobanus.es',
    'L-D 10:00-22:00'
),
(
    'Puerto Deportivo de Estepona',
    'Puerto con 443 amarres y servicios de combustible',
    'Puerto Deportivo, s/n',
    'Estepona',
    'Málaga',
    '29680',
    36.4150160,
    -5.1571628,
    '952801800',
    'info@puertodeportivoestepona.com',
    'L-D 08:00-20:00'
),
(
    'Puerto de La Duquesa',
    'Puerto deportivo con 325 amarres',
    'Puerto de La Duquesa, s/n',
    'Manilva',
    'Málaga',
    '29692',
    36.3557024,
    -5.2299005,
    '982890100',
    'info@puertodeladuquesa.com',
    'L-D 09:00-19:00'
),
(
    'Real Club El Candado',
    'Puerto náutico con 280 amarres',
    'Playa de Almellones, 29720 El Palo',
    'Málaga',
    'Málaga',
    '29720',
    36.7145065,
    -4.3451495,
    '952296097',
    'administracion@clubelcandado.com',
    'L-D 08:00-20:00'
),
(
    'Puerto Deportivo Caleta de Vélez',
    'Puerto pesquero y deportivo de la Axarquía',
    'Paseo Marítimo, s/n',
    'Vélez-Málaga',
    'Málaga',
    '29700',
    36.7481731,
    -4.0667963,
    '952500000',
    'info@caletadevelez.es',
    'L-D 08:00-20:00'
),
(
    'Muelle Uno',
    'Muelle de lujo para superyates en el puerto de Málaga',
    'Paseo del Palmeral, s/n',
    'Málaga',
    'Málaga',
    '29016',
    36.7174685,
    -4.4154848,
    '951000000',
    'info@muelleuno.com',
    'L-D 00:00-24:00'
)
;

-- 3. TABLA SERVICIO
INSERT INTO servicio (
    nombre,
    descripcion,
    categoria,
    precio_base,
    unidad_cobro
) VALUES

(
    'Agua potable',
    'Suministro de agua potable en el amarre',
    'suministro',
    5.00,
    'por consumo'
),
(
    'Electricidad 220V',
    'Suministro eléctrico en el amarre',
    'suministro',
    8.00,
    'por consumo'
),
(
    'Limpieza de embarcación',
    'Limpieza exterior e interior',
    'limpieza',
    40.00,
    'por servicio'
),
(
    'Mantenimiento básico',
    'Revisión y pequeñas reparaciones',
    'mantenimiento',
    60.00,
    'por hora'
),
(
    'Gasolina',
    'Suministro de combustible en pantalán',
    'combustible',
    1.80,
    'por consumo'
),
(
    'Alquiler de aparejos',
    'Alquiler de equipamiento de pesca o navegación',
    'alquiler',
    25.00,
    'por día'
),
(
    'Marinería',
    'Servicio de marinería para atraque y desatraque',
    'personal',
    30.00,
    'por servicio'
),
(
    'Concierge / Catering',
    'Servicio exclusivo de atención a bordo',
    'personal',
    150.00,
    'por servicio'
)
;

-- 4. TABLA USUARIO
INSERT INTO usuario (
    nombre,
    apellidos,
    email,
    password,
    telefono,
    documento_tipo,
    numero_documento,
    direccion,
    id_rol,
    id_muelle
) VALUES

(
    'Carlos',
    'Ruiz Gómez',
    'carlos.ruiz@email.com',
    '$2y$10$hash_de_prueba_1',
    '600111222',
    'DNI',
    '12345678A',
    'Calle Larios, 1, Málaga',
    1,
    NULL
),
(
    'María',
    'López Fernández',
    'maria.lopez@email.com',
    '$2y$10$hash_de_prueba_2',
    '600333444',
    'DNI',
    '87654321B',
    'Av. Andalucía, 2, Málaga',
    1,
    NULL
),
(
    'Javier',
    'Moreno Díaz',
    'javier.moreno@email.com',
    '$2y$10$hash_de_prueba_3',
    '600555666',
    'NIE',
    'X1234567L',
    'Calle Nueva, 3, Marbella',
    1,
    NULL
),
(
    'Ana',
    'García Soler',
    'ana.garcia@puertobenalmadena.es',
    '$2y$10$hash_de_prueba_4',
    '952577000',
    'DNI',
    '11223344C',
    'Puerto de Benalmádena',
    2,
    1
),
(
    'Pedro',
    'Sánchez Vega',
    'pedro.sanchez@puertofuengirola.es',
    '$2y$10$hash_de_prueba_5',
    '952468001',
    'DNI',
    '55667788D',
    'Puerto de Fuengirola',
    2,
    2
),
(
    'Admin',
    'PortMálaga',
    'admin@portmalaga.com',
    '$2y$10$hash_de_prueba_6',
    '951000000',
    'DNI',
    '00000000T',
    'Oficina Central, Málaga',
    3,
    NULL
)
;

-- 5. TABLA EMBARCACION
INSERT INTO embarcacion (
    nombre,
    matricula,
    tipo,
    eslora,
    manga,
    calado,
    bandera,
    numero_poliza_seguro,
    vencimiento_seguro,
    mmsi,
    capacidad
) VALUES

(
    'El Corsario',
    'MAT-1234',
    'Velero',
    12.50,
    4.20,
    1.80,
    'Española',
    'POL-987654',
    '2027-06-30',
    '123456789',
    8
),
(
    'La Sirena',
    'MAT-5678',
    'Motora',
    8.00,
    3.00,
    1.20,
    'Española',
    'POL-123456',
    '2026-12-31',
    '987654321',
    6
),
(
    'Poseidón',
    'MAT-9012',
    'Catamarán',
    15.00,
    6.50,
    2.10,
    'Española',
    'POL-555555',
    '2028-03-15',
    '456789123',
    12
),
(
    'Estrella del Sur',
    'MAT-3456',
    'Yate',
    20.00,
    5.50,
    2.50,
    'Española',
    'POL-777777',
    '2027-09-20',
    '789123456',
    10
),
(
    'Titan',
    'MAT-0001',
    'Superyate',
    45.00,
    9.00,
    4.50,
    'Española',
    'POL-999999',
    '2029-01-01',
    '111111111',
    25
)
;

-- 6. TABLA AMARRE 
-- Muelle 1: Benalmádena 
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    1,
    'A-01',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    1,
    'A-02',
    10.00,
    3.50,
    1.50,
    'ocupado',
    30.00
),
(
    1,
    'A-03',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    1,
    'A-04',
    15.00,
    5.00,
    2.00,
    'disponible',
    50.00
),
(
    1,
    'A-05',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    1,
    'A-06',
    20.00,
    6.00,
    2.50,
    'disponible',
    70.00
),
(
    1,
    'A-07',
    10.00,
    3.50,
    1.50,
    'disponible',
    30.00
),
(
    1,
    'A-08',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    1,
    'A-09',
    15.00,
    5.00,
    2.00,
    'disponible',
    50.00
),
(
    1,
    'A-10',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
)
;

-- Muelle 2: Fuengirola
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    2,
    'F-01',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    2,
    'F-02',
    10.00,
    3.50,
    1.50,
    'mantenimiento',
    28.00
),
(
    2,
    'F-03',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    2,
    'F-04',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    2,
    'F-05',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    2,
    'F-06',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    2,
    'F-07',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    2,
    'F-08',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    2,
    'F-09',
    20.00,
    6.00,
    2.50,
    'disponible',
    65.00
),
(
    2,
    'F-10',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
)
;

-- Muelle 3: Cabopino
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    3,
    'C-01',
    12.00,
    4.00,
    1.80,
    'disponible',
    32.00
),
(
    3,
    'C-02',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    3,
    'C-03',
    15.00,
    5.50,
    2.10,
    'disponible',
    48.00
),
(
    3,
    'C-04',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    3,
    'C-05',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    3,
    'C-06',
    12.00,
    4.00,
    1.80,
    'disponible',
    32.00
),
(
    3,
    'C-07',
    20.00,
    6.00,
    2.50,
    'disponible',
    65.00
),
(
    3,
    'C-08',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    3,
    'C-09',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    3,
    'C-10',
    12.00,
    4.00,
    1.80,
    'disponible',
    32.00
)
;

-- Muelle 4: Marbella
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    4,
    'M-01',
    20.00,
    5.50,
    2.50,
    'disponible',
    65.00
),
(
    4,
    'M-02',
    15.00,
    5.00,
    2.00,
    'disponible',
    50.00
),
(
    4,
    'M-03',
    12.00,
    4.00,
    1.80,
    'disponible',
    40.00
),
(
    4,
    'M-04',
    10.00,
    3.50,
    1.50,
    'disponible',
    35.00
),
(
    4,
    'M-05',
    8.00,
    3.00,
    1.20,
    'disponible',
    30.00
),
(
    4,
    'M-06',
    15.00,
    5.00,
    2.00,
    'disponible',
    50.00
),
(
    4,
    'M-07',
    20.00,
    5.50,
    2.50,
    'disponible',
    65.00
),
(
    4,
    'M-08',
    12.00,
    4.00,
    1.80,
    'disponible',
    40.00
),
(
    4,
    'M-09',
    10.00,
    3.50,
    1.50,
    'disponible',
    35.00
),
(
    4,
    'M-10',
    8.00,
    3.00,
    1.20,
    'disponible',
    30.00
)
;

-- Muelle 5: Puerto Banús
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    5,
    'B-01',
    25.00,
    6.50,
    3.00,
    'disponible',
    120.00
),
(
    5,
    'B-02',
    20.00,
    6.00,
    2.50,
    'disponible',
    90.00
),
(
    5,
    'B-03',
    15.00,
    5.00,
    2.00,
    'disponible',
    70.00
),
(
    5,
    'B-04',
    12.00,
    4.00,
    1.80,
    'disponible',
    50.00
),
(
    5,
    'B-05',
    10.00,
    3.50,
    1.50,
    'disponible',
    40.00
),
(
    5,
    'B-06',
    25.00,
    6.50,
    3.00,
    'disponible',
    120.00
),
(
    5,
    'B-07',
    20.00,
    6.00,
    2.50,
    'disponible',
    90.00
),
(
    5,
    'B-08',
    15.00,
    5.00,
    2.00,
    'disponible',
    70.00
),
(
    5,
    'B-09',
    12.00,
    4.00,
    1.80,
    'disponible',
    50.00
),
(
    5,
    'B-10',
    10.00,
    3.50,
    1.50,
    'disponible',
    40.00
)
;

-- Muelle 6: Estepona 
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    6,
    'E-01',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    6,
    'E-02',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    6,
    'E-03',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    6,
    'E-04',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    6,
    'E-05',
    20.00,
    6.00,
    2.50,
    'disponible',
    65.00
),
(
    6,
    'E-06',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    6,
    'E-07',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    6,
    'E-08',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    6,
    'E-09',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    6,
    'E-10',
    20.00,
    6.00,
    2.50,
    'disponible',
    65.00
)
;

-- Muelle 7: La Duquesa
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    7,
    'D-01',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    7,
    'D-02',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    7,
    'D-03',
    20.00,
    6.00,
    2.50,
    'disponible',
    65.00
),
(
    7,
    'D-04',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    7,
    'D-05',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    7,
    'D-06',
    12.00,
    4.00,
    1.80,
    'disponible',
    35.00
),
(
    7,
    'D-07',
    15.00,
    5.00,
    2.00,
    'disponible',
    45.00
),
(
    7,
    'D-08',
    20.00,
    6.00,
    2.50,
    'disponible',
    65.00
),
(
    7,
    'D-09',
    10.00,
    3.50,
    1.50,
    'disponible',
    28.00
),
(
    7,
    'D-10',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
)
;

-- Muelle 8: El Candado 
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    8,
    'K-01',
    10.00,
    3.50,
    1.50,
    'disponible',
    30.00
),
(
    8,
    'K-02',
    12.00,
    4.00,
    1.80,
    'disponible',
    40.00
),
(
    8,
    'K-03',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    8,
    'K-04',
    15.00,
    5.00,
    2.00,
    'disponible',
    50.00
),
(
    8,
    'K-05',
    20.00,
    6.00,
    2.50,
    'disponible',
    70.00
),
(
    8,
    'K-06',
    10.00,
    3.50,
    1.50,
    'disponible',
    30.00
),
(
    8,
    'K-07',
    12.00,
    4.00,
    1.80,
    'disponible',
    40.00
),
(
    8,
    'K-08',
    8.00,
    3.00,
    1.20,
    'disponible',
    25.00
),
(
    8,
    'K-09',
    15.00,
    5.00,
    2.00,
    'disponible',
    50.00
),
(
    8,
    'K-10',
    20.00,
    6.00,
    2.50,
    'disponible',
    70.00
)
;

-- Muelle 9: Caleta de Vélez
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    9,
    'V-01',
    8.00,
    3.00,
    1.20,
    'disponible',
    20.00
),
(
    9,
    'V-02',
    10.00,
    3.50,
    1.50,
    'disponible',
    25.00
),
(
    9,
    'V-03',
    12.00,
    4.00,
    1.80,
    'disponible',
    30.00
),
(
    9,
    'V-04',
    15.00,
    5.00,
    2.00,
    'disponible',
    40.00
),
(
    9,
    'V-05',
    8.00,
    3.00,
    1.20,
    'disponible',
    20.00
),
(
    9,
    'V-06',
    10.00,
    3.50,
    1.50,
    'disponible',
    25.00
),
(
    9,
    'V-07',
    12.00,
    4.00,
    1.80,
    'disponible',
    30.00
),
(
    9,
    'V-08',
    15.00,
    5.00,
    2.00,
    'disponible',
    40.00
),
(
    9,
    'V-09',
    8.00,
    3.00,
    1.20,
    'disponible',
    20.00
),
(
    9,
    'V-10',
    10.00,
    3.50,
    1.50,
    'disponible',
    25.00
)
;

-- Muelle 10: Muelle Uno (Superyates) (IDs 91-100)
INSERT INTO amarre (
    id_muelle,
    numero,
    eslora_max,
    manga_max,
    calado_max,
    estado,
    tarifa_base
) VALUES

(
    10,
    'S-01',
    50.00,
    10.00,
    5.00,
    'disponible',
    300.00
),
(
    10,
    'S-02',
    40.00,
    8.00,
    4.00,
    'disponible',
    250.00
),
(
    10,
    'S-03',
    35.00,
    7.50,
    3.50,
    'disponible',
    200.00
),
(
    10,
    'S-04',
    30.00,
    7.00,
    3.00,
    'disponible',
    150.00
),
(
    10,
    'S-05',
    25.00,
    6.50,
    3.00,
    'disponible',
    120.00
),
(
    10,
    'S-06',
    50.00,
    10.00,
    5.00,
    'disponible',
    300.00
),
(
    10,
    'S-07',
    40.00,
    8.00,
    4.00,
    'disponible',
    250.00
),
(
    10,
    'S-08',
    35.00,
    7.50,
    3.50,
    'disponible',
    200.00
),
(
    10,
    'S-09',
    30.00,
    7.00,
    3.00,
    'disponible',
    150.00
),
(
    10,
    'S-10',
    25.00,
    6.50,
    3.00,
    'disponible',
    120.00
)
;

-- 7. TABLA USUARIO_EMBARCACION
INSERT INTO usuario_embarcacion (
    id_usuario,
    id_embarcacion,
    rol
) VALUES

(
    1,
    1,
    'propietario'
),
(
    1,
    2,
    'propietario'
),
(
    2,
    1,
    'copropietario'
),
(
    3,
    3,
    'propietario'
),
(
    3,
    4,
    'propietario'
),
(
    1,
    5,
    'gestor'
)
; -- Carlos gestiona el superyate

-- 8. TABLA MUELLE_SERVICIO (Servicios en todos los muelles)
INSERT INTO muelle_servicio (
    id_muelle,
    id_servicio,
    precio,
    disponible
) VALUES

(
    1,
    1,
    5.00,
    TRUE
),
(
    1,
    2,
    8.00,
    TRUE
),
(
    1,
    4,
    65.00,
    TRUE
),
(
    2,
    1,
    6.00,
    TRUE
),
(
    2,
    3,
    45.00,
    TRUE
),
(
    3,
    1,
    5.50,
    TRUE
),
(
    3,
    6,
    30.00,
    FALSE
),
/* CORRECCIÓN U03: se añade oferta de mantenimiento en Banús (muelle 5)
   para que RES-2026-002 pueda contratar el servicio 4 en un muelle que sí lo ofrece.
   Antes se contrataba mantenimiento en un muelle sin esa fila en muelle_servicio. */
(
    5,
    4,
    65.00,
    TRUE
),
(
    9,
    1,
    5.00,
    TRUE
),
(
    9,
    2,
    8.00,
    TRUE
),
(
    10,
    1,
    10.00,
    TRUE
),
(
    10,
    2,
    15.00,
    TRUE
),
(
    10,
    3,
    80.00,
    TRUE
),
(
    10,
    8,
    150.00,
    TRUE
)
;

/*
CORRECCIÓN U03: datos de reserva originales incoherentes (comentario del profesor).
ANTES (incorrecto):
  RES-2026-001: amarre 1 (A-01 max 12 m) con eslora 12,5; precio_total 140 (solo noches, sin servicios 52)
  RES-2026-002: amarre 22 (manga max 5) con manga 6,5; precio 250; servicio 4 en muelle que no lo ofrecía a 60 €
  RES-2026-003: amarre 11 (max 8 m) con eslora 12,5; limpieza a 40 € (en muelle_servicio Fuengirola son 45 €)

AHORA (coherente: barco cabe, precio = noches×tarifa + servicios al precio del muelle):
  RES-2026-001: amarre 4 A-04 (15×5×2, 50 €/n) × 4 noches = 200 + agua 20 + luz 32 = 252
  RES-2026-002: amarre 41 B-01 (25×6,5×3, 120 €/n) × 5 noches = 600 + mant. 2×65 = 730
  RES-2026-003: amarre 14 F-04 (15×5×2, 45 €/n) × 2 noches = 90 + limpieza 45 = 135
*/
-- 9. TABLA RESERVA
INSERT INTO reserva (
    codigo_reserva,
    id_usuario,
    id_embarcacion,
    id_amarre,
    fecha_entrada,
    fecha_salida,
    estado,
    precio_total
) VALUES

(
    'RES-2026-001',
    1,
    1,
    4,
    '2026-07-01',
    '2026-07-05',
    'confirmada',
    252.00
),
(
    'RES-2026-002',
    3,
    3,
    41,
    '2026-08-10',
    '2026-08-15',
    'pendiente',
    730.00
),
(
    'RES-2026-003',
    2,
    1,
    14,
    '2026-09-01',
    '2026-09-03',
    'confirmada',
    135.00
)
;

-- 10. TABLA RESERVA_SERVICIO
INSERT INTO reserva_servicio (
    id_reserva,
    id_servicio,
    cantidad,
    precio_unitario,
    subtotal
) VALUES

(
    1,
    1,
    4,
    5.00,
    20.00
),
(
    1,
    2,
    4,
    8.00,
    32.00
),
(
    2,
    4,
    2,
    65.00,
    130.00
),
(
    3,
    3,
    1,
    45.00,
    45.00
)
;

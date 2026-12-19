/*
-- PostGreSql
-- Creación de roles y privilegios para los usuarios
-- Author: Rafael Morones Burgos.
-- Version: 1.0.0
-- Since: 05/10/2026
*/

-- Creamos las cuentas de usuarios en la BD
--Usuario que usará nuestra aplicacion con permisos para conectarse a la base de datos
--se crea un usuario en postgresql que el usuario de laravel se pueda conectar a la bd 
--sin necesidad de usar el usuario root postgres

/*
CORRECCIÓN U03: CREATE ROLE fallaba si el rol ya existía; se hace idempotente.
Además, las contraseñas '1234' / 'otro1234' eran triviales: se usan claves de DEMO
más fuertes (rotar en producción; no son secretos reales).
*/
DO $$
BEGIN
    CREATE ROLE app_user LOGIN PASSWORD 'AppUser_Demo_2026!';
EXCEPTION
    WHEN duplicate_object THEN
        RAISE NOTICE 'Rol app_user ya existe; se omite CREATE ROLE';
END
$$;
--creamos un usuario de solo consulta
DO $$
BEGIN
    CREATE ROLE readonly_user LOGIN PASSWORD 'Readonly_Demo_2026!';
EXCEPTION
    WHEN duplicate_object THEN
        RAISE NOTICE 'Rol readonly_user ya existe; se omite CREATE ROLE';
END
$$;

/*
CORRECCIÓN U03: el documento describía tres roles (incl. admin_user)
pero el script solo creaba app_user y readonly_user.
*/
DO $$
BEGIN
    CREATE ROLE admin_user LOGIN PASSWORD 'AdminUser_Demo_2026!';
EXCEPTION
    WHEN duplicate_object THEN
        RAISE NOTICE 'Rol admin_user ya existe; se omite CREATE ROLE';
END
$$;

--El usuario de la aplicación necesita leer, insertar, modificar y eliminar
--con grant ortogamos permisos
GRANT CONNECT ON DATABASE port_management_malaga TO app_user;
GRANT USAGE ON SCHEMA public TO app_user;
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO app_user;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO app_user;

-- el usuario de consulta solo necesita leer
GRANT CONNECT ON DATABASE port_management_malaga TO readonly_user;
GRANT USAGE ON SCHEMA public TO readonly_user;
GRANT SELECT ON ALL TABLES IN SCHEMA public TO readonly_user;

/*
CORRECCIÓN U03: privilegios de admin_user (mantenimiento / migraciones).
*/
GRANT CONNECT ON DATABASE port_management_malaga TO admin_user;
GRANT USAGE ON SCHEMA public TO admin_user;
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO admin_user;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO admin_user;
GRANT CREATE ON SCHEMA public TO admin_user;

/*
CORRECCIÓN U03: sin ALTER DEFAULT PRIVILEGES, las tablas/secuencias creadas
después de este script no eran accesibles para estos roles.
*/
ALTER DEFAULT PRIVILEGES IN SCHEMA public
    GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO app_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public
    GRANT USAGE, SELECT ON SEQUENCES TO app_user;

ALTER DEFAULT PRIVILEGES IN SCHEMA public
    GRANT SELECT ON TABLES TO readonly_user;
    
ALTER DEFAULT PRIVILEGES IN SCHEMA public
    GRANT ALL PRIVILEGES ON TABLES TO admin_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public
    GRANT ALL PRIVILEGES ON SEQUENCES TO admin_user;

--quitamos por defecto los permisos a todo el mundo
--con revoke los revocamos
REVOKE ALL ON DATABASE port_management_malaga FROM PUBLIC;
REVOKE ALL ON SCHEMA public FROM PUBLIC;

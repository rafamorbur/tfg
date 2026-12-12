    /*
    -- PostGreSql
    -- Creación de roles y privilegios para los usuarios
    -- Author: Rafael Morones Burgos.
    -- Version: 1.0.0
    -- Since: 05/10/2026
    */

    /*
    Creamos el rol "app_user" con una contraseña medianamente segura para
    la revisión y ejecución de pruebas en la web.
    */
    BEGIN
        CREATE ROLE app_user LOGIN PASSWORD 'UsuarioTFGRafa_2026';
    EXCEPTION
        WHEN duplicate_object THEN
            RAISE NOTICE 'El rol app_user ya existe, se omite la creación.'

    /*
    Creamos las cuentas de usuarios en la BD, será el "Usuario" que usará nuestra aplicacion
    con permisos para conectarse a la base de datos se crea un usuario en postgresql que el
    usuario de laravel se pueda conectar a la bd sin necesidad de usar el usuario root
    postgres creamos un usuario de solo consulta.
    */
    BEGIN
        CREATE ROLE readonly_user LOGIN PASSWORD 'ReandolyTFGRafa_2026';
    EXCEPTION
        WHEN duplicate_object THEN
            RAISE NOTICE 'El rol duplicate_object ya existe, se omite la creación.'

    /*
    Creamos el usuario "admin_user", es el administrador de la aplicación, puede gestionar
    todo lo relacionado con servicios, muelles, historicos, informes, etc.
    */
    BEGIN
        CREATE ROLE admin_user LOGIN PASSWORD 'AdminTFGRafa_2026';
    EXCEPTION
        WHEN duplicate_object THEN
            RAISE NOTICE 'El rol admin_user ya existe, se omite la creación.'

    /*
    El usuario de la aplicación necesita leer, insertar, modificar y eliminar
    con grant ortogamos permisos para ello.
    */
    GRANT CONNECT ON DATABASE port_management_malaga TO app_user;
    GRANT USAGE ON SCHEMA public TO app_user;
    GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO app_user;
    GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO app_user;

    /*
    El usuario de consulta necesita "leer", poco más, para ello usamos "grant" y le
    otorgamos los permisos.
    */
    GRANT CONNECT ON DATABASE port_management_malaga TO readonly_user;
    GRANT USAGE ON SCHEMA public TO readonly_user;
    GRANT SELECT ON ALL TABLES IN SCHEMA public TO readonly_user;

    /*
    NOTA: Corección de privilegios del "admin_user".

    El usuario de administración necesita permisos de "admin" para el mantenimiento y las
    migraciones de la aplicación, se le dan todos los privilegios.
    */
    GRANT CONNECT ON DATABASE port_management_malaga TO admin_user;
    GRANT USAGE ON SCHEMA public TO admin_user;
    GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO admin_user;
    GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO admin_user;
    GRANT CREATE ON SCHEMA public TO admin_usert;

    /*
    Alteramos los privilegios por defecto para que las tablas/entidades/secuencias que se
    creen posteriormente a la ejecución de este script sean accesibles por estos roles.
    */
    ALTER DEFAULT PRIVILEGES IN SCHEMA public
        GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO app_user;
    ALTER DEFAULT PRIVILEFES IN SCHEMA public
        GRANT USAGE, SELECT ON SEQUENCES TO app_user;

    ALTER DEFAULT PRIVILEGES IN SCHEMA public
        GRANT SELECT ON TABLES TO readonly_user;

    ALTER DEFAULT PRIVILEGES IN SCHEMA public
        GRANT ALL PRIVILEGES ON TABLES TO admin_user;
    ALTER DEFAULT PRIVILEFES IN SCHEMA public
        GRANT ALL PRIVILEGES ON SEQUENCES TO admin_user;


    --quitamos por defecto los permisos a todo el mundo
    --con revoke los revocamos
    REVOKE ALL ON DATABASE port_management_malaga FROM PUBLIC;
    REVOKE ALL ON SCHEMA public FROM PUBLIC;
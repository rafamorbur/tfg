<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Comando de Artisan para realizar copias de seguridad de la base de datos.
 * 
 * Utiliza la herramienta nativa pg_dump de PostgreSQL para generar un archivo .sql
 * con el volcado completo de la base de datos, almacenándolo en el directorio de 
 * almacenamiento local. Además, incluye una política de retención para eliminar 
 * copias antiguas y evitar que el disco se llene.
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class CopiaSeguridadBD extends Command
{
    // creamos el nombre del comando a usar para realizar la copia de seguridad
    protected $signature = 'bd:copiaSeguridad';
    protected $description = 'Genera una copia de seguridad de la base de datos PostgreSQL';

    /**
     * Ejecuta el proceso de copia de seguridad.
     * 
     * @return void
     */
    public function handle()
    {
        // decidimos donde se van a guardar las copias de seguridad
        $carpetaCopiaDB= storage_path('app/copiaBD');
        
        // si no existe la carpeta se crea
        if (!File::exists($carpetaCopiaDB)) {
            File::makeDirectory($carpetaCopiaDB, 0755, true);
        }

        // a cada copia de seguridad le asingamos un nombre junto con la fecha
        $nombreArchivo = 'copia_seguridad_' . date('Y-m-d_H-i-s') . '.sql';
        $rutaArchivo = $carpetaCopiaDB . '/' . $nombreArchivo;

        // busacmos en el archvio .env los datos de conexión de la BD
        $host = env('DB_HOST', '127.0.0.1');
        $puerto = env('DB_PORT', '5432');
        $usuario = env('DB_USERNAME', 'postgres');
        $password = env('DB_PASSWORD', '');
        $baseDatos = env('DB_DATABASE', 'port_management_malaga');

        // Pasamos la contraseña como variable de entorno (Compatible con Windows)
        putenv("PGPASSWORD={$password}");

        // Ruta absoluta al ejecutable de pg_dump
        $rutaPgDump = 'C:\Program Files\PostgreSQL\18\bin\pg_dump.exe';

        // Preparamos el comando pg_dump 
        $comando = "\"{$rutaPgDump}\" --host={$host} --port={$puerto} --username={$usuario} --dbname={$baseDatos} --clean --if-exists > \"{$rutaArchivo}\"";

        // Ejecutamos el comando
        $this->info('Iniciando copia de seguridad...');
        exec($comando, $output, $resultado);

        if ($resultado === 0) {
            $this->info(" Copia de seguridad creada con éxito: {$nombreArchivo}");
            
            // cada 7 días borramos las copias para no llenar el disco
            $this->limpiarCopiasAntiguas($carpetaCopiaDB, 7);
        } else {
            $this->error('Error al crear la copia de seguridad. Revisa la configuración de PostgreSQL.');
        }
    }

    /**
     * Elimina las copias de seguridad que superan el límite de días de retención.
     * 
     * @param  string  $carpeta  Ruta del directorio donde están las copias.
     * @param  int  $diasRetencion  Número de días que se mantendrán los archivos.
     * @return void
     */
    // Función para borrar copias antiguas
    private function limpiarCopiasAntiguas($carpeta, $diasRetencion)
    {
        $archivos = File::files($carpeta);
        $fechaLimite = now()->subDays($diasRetencion)->getTimestamp();

        foreach ($archivos as $archivo) {
            if ($archivo->getExtension() === 'sql' && $archivo->getMTime() < $fechaLimite) {
                File::delete($archivo->getPathname());
            }
        }
    }
}
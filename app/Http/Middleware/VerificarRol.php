<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware VerificarRol.
 * 
 * Actúa como un portero de seguridad al tener un control de acceso basado en roles
 * Comprueba que el usuario esté autenticado y que su rol coincida con los 
 * roles autorizados para la ruta. Distingue entre peticiones web normales 
 * y peticiones AJAX/JSON para devolver redirecciones o errores 403 según corresponda.
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class VerificarRol
{
    /**
     * Maneja la petición entrante verificando si el usuario tiene uno de los roles autorizados.
     * Permite pasar roles como parámetros en las rutas:
     * - verificar.rol:3      -> Solo Administrador (Rol 3)
     * - verificar.rol:2,3    -> Empleados (Rol 2) y Administrador (Rol 3)
     * - verificar.rol        -> Por defecto permite Empleados y Admin (retrocompatibilidad)
     * 
     * @param  \Illuminate\Http\Request  $request  Petición HTTP entrante.
     * @param  \Closure  $next  Clausura para pasar al siguiente middleware o controlador.
     * @param  string|int  ...$roles  Roles permitidos para la ruta (parámetros variables).
     * @return \Symfony\Component\HttpFoundation\Response
     */
    //Request--> contiene la peticcion http entrante
    //closure--> deja pasar la petición al siguiente middleware o al controlador
    //...$roles--> permite recoger todos los parámetros extras que venga despues de verificar.rol
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        //el usurio es redirigido al longin si no ha iniciado sesión
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        //si en la ruta no especificamos ningún rol el array vendrá vacío
        //si el array está vació entramos en el if
        if (empty($roles)) {
            //y le asignamos por defectos los roles 2 y 3
            $roles = [2, 3];
        } else {
            //en caso contrario convertimos los strings en int
            $rolesEnteros = [];
            foreach ($roles as $rol) {
                $rolesEnteros[] = (int) $rol;
            }
            $roles = $rolesEnteros;
        }
        //también se podria haber hecho con $roles = array_map('intval', $roles);

        //A través del objeto User obtenemos el id_rol del usuario en la BD y lo convertimos a 
        // un entero por si acasoso
        $rolUsuario = (int) Auth::user()->id_rol;

        // Con los roles enteros comprobamos si están dentro de la lista de roles permitimos
        //usamos la función inArray
        if (!in_array($rolUsuario, $roles, true)) {

        //si no tiene permiso vamos a distinguir que tipo de petición ha hecho el navegador:

            //si se trata de una una petición de un url (el servidor devolverá un html)
            //verificamos uqe la ruta que pide el usuario empieza por backoffice/usuarios
            //si la URL pertenece a la familia de rutas de usuarios se considerará sensible
            //usamos el comodin * para evitar comprobar todas las rutas
            $esRutaDeUsuarios = $request->is('backoffice/usuarios*');
            //si se trata de una petición fetch (se esprea que devuelva un json)
            $esPeticionJson = $request->expectsJson();

            // 403 explícito para rutas de usuarios
            if ($esRutaDeUsuarios) {
                return response('No tienes permiso para gestionar usuarios.', 403);
            }

            // 403 explícito para AJAX/JSON
            if ($esPeticionJson) {
                return response()->json(['error' => 'No tienes permiso.'], 403);
            }

            // El resto de las rutas del backoffice se ofrece un redict amable a la portada
            return redirect()->route('principal')->with('error', 'No tienes permiso para acceder a esa sección.');
        }

        // 4. Si el rol es válido, dejamos continuar la petición
        return $next($request);
    }
}
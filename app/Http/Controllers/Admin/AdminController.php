<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reserva;
use App\Models\Amarre; 
use App\Models\User;
use App\Models\Muelle;
use Illuminate\Support\Facades\Validator;

/**
 * Controlador encargado de la gestión del backoffice administrativo.
 *
 * Administra reservas, amarres, usuarios e informes según el rol y
 * muelle del usuario autenticado.
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class AdminController extends Controller
{   
    //Método para mostrar las reservas
    /**
     * Muestra la vista principal del backoffice con reservas, 
     * amarres, usuarios, muelles y datos iniciales de informe.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $usuario = Auth::user();

        // Mostramos las RESERVAS PENDIENTES
        if ($usuario->id_rol == 3) {
            $reservasPendientes = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->where('estado', 'pendiente')
                ->orderBy('fecha_entrada', 'asc')
                ->get();
        } else {
            $reservasPendientes = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->where('estado', 'pendiente')
                ->whereRelation('amarre', 'id_muelle', $usuario->id_muelle)
                ->orderBy('fecha_entrada', 'asc')
                ->get();
        }

        // Mostramos el historial de reservas:
        if ($usuario->id_rol == 3) {
            $reservasHistorial = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->whereIn('estado', ['confirmada', 'cancelada'])
                ->orderBy('fecha_entrada', 'desc')
                ->get();
        } else {
            $reservasHistorial = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->whereIn('estado', ['confirmada', 'cancelada'])
                ->whereRelation('amarre', 'id_muelle', $usuario->id_muelle)
                ->orderBy('fecha_entrada', 'desc')
                ->get();
        }

        //Amarres
        if ($usuario->id_rol == 3) {
            $amarres = Amarre::with('muelle')->orderBy('id_muelle')->orderBy('numero')->get();
            $usuarios = User::orderBy('id_rol', 'asc')->get();
        } else {
            $amarres = Amarre::where('id_muelle', $usuario->id_muelle)
                ->with('muelle')
                ->orderBy('numero')
                ->get();
            $usuarios = [];
        }

        // Cargamos los muelles activos
        $muelles = Muelle::where('activo', true)->orderBy('nombre')->get();

        // Valores por defecto para el informe (para que la vista no falle al cargar)
        $fecha_inicio = date('Y-m-01');
        $fecha_fin = date('Y-m-t');
        $totalReservas = 0;
        $ingresosTotales = 0;
        $ingresosServicios = 0;
        $desgloseServicios = [];

        // Enviamos TODAS las variables a la vista
        return view('admin.backoffice', compact(
            'reservasPendientes', 
            'reservasHistorial', 
            'amarres', 
            'usuarios', 
            'muelles',
            'fecha_inicio', 
            'fecha_fin', 
            'totalReservas', 
            'ingresosTotales', 
            'ingresosServicios', 
            'desgloseServicios'
        ));
    }

    
    //Método para gestionar las reservas
    /**
     * Confirma una reserva pendiente verificando los permisos del muelle si el usuario es empleado.
     *
     * @param int|string $id Identificador de la reserva.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function aceptarReserva($id)
    {   
        //primero comprobamos si la reserva existe
        $reserva = Reserva::findOrFail($id);
        
        // comprobamos que si es empleado, la reserva pertenezca a su muelle
        $usuario = Auth::user();
        if ($usuario->id_rol === 2 && $reserva->amarre->id_muelle !== $usuario->id_muelle) {
            return back()->withErrors(['error' => 'No tienes permiso para gestionar reservas de otro muelle.']);
        }

        // cambiamos su estado
        $reserva->update(['estado' => 'confirmada']);

        //devolvemos la vista con un mensaje de éxito
        return back()->with('success', "La reserva {$reserva->codigo_reserva} ha sido confirmada con éxito.");
    }


    //Método para denegar las reservas indicando motivo
    /**
     * Deniega una reserva registrando el motivo del rechazo en las observaciones.
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con el motivo del rechazo.
     * @param int|string $id Identificador de la reserva.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function denegarReserva(Request $request, $id)
    {
        $request->validate([
            'motivo_rechazo' => 'required|string|max:500',
        ], [
            'motivo_rechazo.required' => 'Debes indicar el motivo de la denegación.',
            'motivo_rechazo.max' => 'El motivo no puede superar los 500 caracteres.',
        ]);

        //primero comprobamos si la reserva existe
        $reserva = Reserva::findOrFail($id);

        // comprobamos que si es empleado, la reserva pertenezca a su muelle
        $usuario = Auth::user();
        if ($usuario->id_rol === 2 && $reserva->amarre->id_muelle !== $usuario->id_muelle) {
            return back()->withErrors(['error' => 'No tienes permiso para gestionar reservas de otro muelle.']);
        }

        // cambiamos su estado y guardamos el motivo en observaciones
        $reserva->update([
            'estado' => 'cancelada',
            'observaciones' => 'Motivo rechazo: ' . $request->motivo_rechazo,
        ]);

        //devolvemos la vista con un mensaje de éxito
        return back()->with('success', "La reserva {$reserva->codigo_reserva} ha sido denegada.");
    }

    
    //método para gestionar amarres
    /**
     * Actualiza el estado operativo de un amarre comprobando permisos y reservas activas.
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con el nuevo estado del amarre.
     * @param int|string $id Identificador del amarre.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function actualizarEstadoAmarre(Request $request, $id)
    {   
        //validamos que el estado pertenezca a una de las opciones permitidas
        $request->validate([
            'estado' => 'required|in:disponible,ocupado,mantenimiento'
        ]);

        //recuperamos el modelo
        $amarre = Amarre::findOrFail($id);

        // comprobamso que si es empleado el amarre pertenezca al muelle
        $usuario = Auth::user();
        if ($usuario->id_rol === 2 && $amarre->id_muelle !== $usuario->id_muelle) {
            return back()->withErrors(['error' => 'No tienes permiso para modificar amarres de otro muelle.']);
        }

        if ($request->estado === 'mantenimiento') {
            $tieneReservasActivas = Reserva::where('id_amarre', $id)
                ->whereIn('estado', ['pendiente', 'confirmada'])
                ->exists();

            if ($tieneReservasActivas) {
                return back()->withErrors([
                    'error' => "No se puede poner en mantenimiento el amarre {$amarre->numero} porque tiene reservas activas pendientes o confirmadas."
                ]);
            }
        }

        //actualizamos el estado
        $amarre->update(['estado' => $request->estado]);

        //devolvemos mensaje de éxito
        return back()->with('success', "El estado del amarre {$amarre->numero} se ha actualizado a " . ucfirst($request->estado) . ".");
    }

    //método para actualizar el rol de un usuario
    /**
     * Actualiza el rol asignado a un usuario (reservado a administradores).
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con el nuevo rol (`id_rol`).
     * @param int|string $id Identificador del usuario.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function actualizarRol(Request $request, $id)
    {
        // Comprobamos que es Admin (Rol 3)
        // el middleware verificar.rol:3 ya bloquea,
        // pero validamos también aquí por si se modifica la configuración de rutas
        if ((int) Auth::user()->id_rol !== 3) {
            abort(403, 'Solo el administrador puede cambiar roles.');
        }

        //validamos que el rol sea uno de los permitidos (1=cliente, 2=empleado, 3=admin)
        $request->validate([
            'id_rol' => 'required|in:1,2,3'
        ]);

        //recuperamos el usuario
        $usuario = User::findOrFail($id);
        
        // Evitamos que el admin se quite su propio rol
        if ($usuario->id_usuario === Auth::id()) {
            return back()->withErrors(['error' => 'No puedes cambiar tu propio rol.']);
        }

        //actualizamos el rol
        $usuario->update(['id_rol' => $request->id_rol]);

        //devolvemos mensaje de éxito
        if ($request->expectsJson()) {
            return response()->json([
                'success' => "El rol de {$usuario->nombre} ha sido actualizado."
            ], 200);
        }

        return back()->with('success', "El rol de {$usuario->nombre} ha sido actualizado.");
    }

    //método para activar/desactivar un usuario
    /**
     * Alterna el estado activo/inactivo de un usuario (reservado a administradores).
     *
     * @param \Illuminate\Http\Request $request Petición HTTP actual.
     * @param int|string $id Identificador del usuario.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function cambiarEstadoUsuario(Request $request, $id)
    {
        // Comprobamos que es Admin (Rol 3)
        if ((int) Auth::user()->id_rol !== 3) {
            abort(403, 'Solo el administrador puede cambiar el estado de los usuarios.');
        }

        //recuperamos el usuario
        $usuario = User::findOrFail($id);

        // Evitamos que el admin desactive su propia cuenta
        if ($usuario->id_usuario === Auth::id()) {
            return back()->withErrors(['error' => 'No puedes desactivar tu propia cuenta.']);
        }

        // Invertimos el estado actual (si está activo, lo desactiva; si está inactivo, lo activa)
        $usuario->update(['activo' => !$usuario->activo]);

        //comprobamos el nuevo estado para el mensaje
        $estado = $usuario->activo ? 'activado' : 'desactivado';
        
        //devolvemos mensaje de éxito
        if ($request->expectsJson()) {
            return response()->json([
                'success' => "El usuario {$usuario->nombre} ha sido {$estado}."
            ], 200);
        }

        return back()->with('success', "El usuario {$usuario->nombre} ha sido {$estado}.");
    }

    //****************************************************
    // Método para dar de alta un nuevo amarre (Solo Admin)
    //****************************************************
    /**
     * Valida y crea un nuevo amarre en el muelle indicado.
     *
     * @param \Illuminate\Http\Request $request Datos del formulario de alta del amarre.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAmarre(Request $request)
    {   
        //recibmos los datos a traves del formulario y validamos
        $validator = Validator::make($request->all(), [
            'id_muelle' => 'required|exists:muelle,id_muelle',
            'numero' => 'required|string|max:20',
            'eslora_max' => 'required|numeric|gt:0|max:999.99',
            'manga_max' => 'required|numeric|gt:0|max:999.99',
            'calado_max' => 'required|numeric|gt:0|max:999.99',
            'tarifa_base' => 'required|numeric|min:0',
            'estado' => 'required|in:disponible,ocupado,mantenimiento',
            'observaciones' => 'nullable|string|max:1000',
        ], [
            //generamos un error personalizado
            'id_muelle.required' => 'Debes seleccionar el muelle al que pertenece el amarre.',
            'id_muelle.exists' => 'El muelle seleccionado no es válido.',
            'numero.required' => 'El número o código del amarre es obligatorio.',
            'eslora_max.required' => 'La eslora máxima es obligatoria.',
            'eslora_max.gt' => 'La eslora máxima debe ser superior a 0.',
            'manga_max.required' => 'La manga máxima es obligatoria.',
            'manga_max.gt' => 'La manga máxima debe ser superior a 0.',
            'calado_max.required' => 'El calado máximo es obligatorio.',
            'calado_max.gt' => 'El calado máximo debe ser superior a 0.',
            'tarifa_base.required' => 'La tarifa base diaria es obligatoria.',
            'tarifa_base.min' => 'La tarifa base no puede ser negativa.',
            'estado.required' => 'El estado inicial es obligatorio.',
        ]);

        //si la validación falla mostramos los errores
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('seccion_activa', 'amarres');
        }

        // Comprobamos manualmente que el número de amarre no exista en ese mismo muelle
        $existeNumero = Amarre::where('id_muelle', $request->id_muelle)
            ->where('numero', strtoupper(trim($request->numero)))
            ->exists();
        
        //si existe retornamos al formulario con errores
        if ($existeNumero) {
            return back()->withErrors(['numero' => 'Ya existe un amarre con ese número en el muelle seleccionado.'])
                ->withInput()
                ->with('seccion_activa', 'amarres');
        }

        //si todo va bien creamos el amarre
        $amarre = Amarre::create([
            'id_muelle' => $request->id_muelle,
            'numero' => strtoupper(trim($request->numero)),
            'eslora_max' => $request->eslora_max,
            'manga_max' => $request->manga_max,
            'calado_max' => $request->calado_max,
            'tarifa_base' => $request->tarifa_base,
            'estado' => $request->estado,
            'observaciones' => $request->observaciones,
            'activo' => true,
        ]);

        return redirect()->route('admin.backoffice')
            ->with('success', "Amarre {$amarre->numero} dado de alta con éxito.")
            ->with('seccion_activa', 'amarres');
    }

    //****************************************************
    // Método para modificar los datos y tarifa de un amarre (Solo Admin)
    //****************************************************
    /**
     * Modifica los datos, dimensiones, tarifa y estado de un amarre existente.
     *
     * @param \Illuminate\Http\Request $request Datos actualizados del amarre.
     * @param int|string $id Identificador del amarre.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function modificarAmarre(Request $request, $id)
    {
        $amarre = Amarre::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_muelle' => 'required|exists:muelle,id_muelle',
            'numero' => 'required|string|max:20',
            'eslora_max' => 'required|numeric|gt:0|max:999.99',
            'manga_max' => 'required|numeric|gt:0|max:999.99',
            'calado_max' => 'required|numeric|gt:0|max:999.99',
            'tarifa_base' => 'required|numeric|min:0',
            'estado' => 'required|in:disponible,ocupado,mantenimiento',
            'activo' => 'required|in:0,1',
            'observaciones' => 'nullable|string|max:1000',
        ], [
            'eslora_max.gt' => 'La eslora debe ser mayor que 0.',
            'manga_max.gt' => 'La manga debe ser mayor que 0.',
            'calado_max.gt' => 'El calado debe ser mayor que 0.',
            'tarifa_base.min' => 'La tarifa base no puede ser negativa.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('seccion_activa', 'amarres');
        }

        // Comprobamos si el amarre tiene reservas activas (pendientes o confirmadas)
        $tieneReservasActivas = Reserva::where('id_amarre', $id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($tieneReservasActivas) {
            // 1. No permitir ponerlo en mantenimiento con reservas activas
            if ($request->estado === 'mantenimiento') {
                return back()->withErrors([
                    'estado' => "No se puede poner en mantenimiento el amarre {$amarre->numero} porque tiene reservas activas pendientes o confirmadas."
                ])->withInput()->with('seccion_activa', 'amarres');
            }

            // no permitir desactivarlo con reservas activas
            if ((int) $request->activo === 0) {
                return back()->withErrors([
                    'activo' => "No se puede desactivar el amarre {$amarre->numero} porque tiene reservas activas pendientes o confirmadas."
                ])->withInput()->with('seccion_activa', 'amarres');
            }

            // No permitir reducir eslora, manga o calado máximos con reservas activas
            if (
                (float) $request->eslora_max < (float) $amarre->eslora_max ||
                (float) $request->manga_max < (float) $amarre->manga_max ||
                (float) $request->calado_max < (float) $amarre->calado_max
            ) {
                return back()->withErrors([
                    'eslora_max' => "No se pueden reducir las dimensiones máximas del amarre {$amarre->numero} mientras tenga reservas activas."
                ])->withInput()->with('seccion_activa', 'amarres');
            }
        }

        // Comprobamos que el nuevo número no choque con otro amarre del mismo muelle
        // (excluyendo el propio amarre que estamos editando)
        $existeNumero = Amarre::where('id_muelle', $request->id_muelle)
            ->where('numero', strtoupper(trim($request->numero)))
            ->where('id_amarre', '!=', $id)
            ->exists();

        if ($existeNumero) {
            return back()->withErrors(['numero' => 'Ya existe otro amarre con ese número en el muelle seleccionado.'])
                ->withInput()
                ->with('seccion_activa', 'amarres');
        }

        $amarre->update([
            'id_muelle' => $request->id_muelle,
            'numero' => strtoupper(trim($request->numero)),
            'eslora_max' => $request->eslora_max,
            'manga_max' => $request->manga_max,
            'calado_max' => $request->calado_max,
            'tarifa_base' => $request->tarifa_base,
            'estado' => $request->estado,
            'activo' => (bool) $request->activo,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('admin.backoffice')
            ->with('success', "Amarre {$amarre->numero} modificado con éxito.")
            ->with('seccion_activa', 'amarres');
    }

    //****************************************************
    // Método para dar de baja / eliminar un amarre (Solo Admin)
    //****************************************************
    /**
     * Elimina físicamente un amarre o aplica baja lógica si tiene reservas históricas.
     *
     * @param int|string $id Identificador del amarre.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function eliminarAmarre($id)
    {   
        //recibmos el id del amarre y comprobamos que exista
        $amarre = Amarre::findOrFail($id);

        //Verificamos si tiene reservas activas (pendientes o confirmadas)
        $tieneReservasActivas = Reserva::where('id_amarre', $id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();
        //en el caso de tener reservas activas    
        if ($tieneReservasActivas) {
            return back()->withErrors([
                'error' => "No se puede dar de baja el amarre {$amarre->numero} porque tiene reservas activas pendientes o confirmadas."
            ])->with('seccion_activa', 'amarres');
        }

        // Si tiene reservas históricas (canceladas/finalizadas), aplicamos baja lógica (activo = false)
        // para no violar la integridad referencial de la BD (ON DELETE RESTRICT)
        $tieneReservasHistoricas = Reserva::where('id_amarre', $id)->exists();

        if ($tieneReservasHistoricas) {
            $amarre->update([
                'activo' => false,
                'estado' => 'mantenimiento',
            ]);

            return redirect()->route('admin.backoffice')
                ->with('success', "El amarre {$amarre->numero} tiene reservas históricas asociadas. Se ha dado de baja lógica (desactivado) para preservar los registros contables.")
                ->with('seccion_activa', 'amarres');
        }

        // en el caso de no tener reservas se elimina físicamente de la base de datos
        $numero = $amarre->numero;
        $amarre->delete();

        return redirect()->route('admin.backoffice')
            ->with('success', "El amarre {$numero} ha sido eliminado definitivamente del sistema.")
            ->with('seccion_activa', 'amarres');
    }

    //****************************************************
    // Método para generar informes de reservas e ingresos
    //****************************************************
    /**
     * Genera los indicadores e informes de reservas confirmadas e ingresos por servicios en un rango de fechas.
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con `fecha_inicio` y `fecha_fin` opcionales.
     * @return \Illuminate\Contracts\View\View
     */
    public function informes(Request $request)
    {
        $usuario = Auth::user();

        // para que la vista backoffice.blade.php no falle al intentar pintar las otras pestañas.
        if ($usuario->id_rol == 3) {
            $reservasPendientes = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->where('estado', 'pendiente')->orderBy('fecha_entrada', 'asc')->get();
            $reservasHistorial = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->whereIn('estado', ['confirmada', 'cancelada'])->orderBy('fecha_entrada', 'desc')->get();
            $amarres = Amarre::with('muelle')->orderBy('id_muelle')->orderBy('numero')->get();
            $usuarios = User::orderBy('id_rol', 'asc')->get();
        } else {
            $reservasPendientes = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->where('estado', 'pendiente')->whereRelation('amarre', 'id_muelle', $usuario->id_muelle)
                ->orderBy('fecha_entrada', 'asc')->get();
            $reservasHistorial = Reserva::with(['usuario', 'embarcacion', 'amarre.muelle'])
                ->whereIn('estado', ['confirmada', 'cancelada'])->whereRelation('amarre', 'id_muelle', $usuario->id_muelle)
                ->orderBy('fecha_entrada', 'desc')->get();
            $amarres = Amarre::where('id_muelle', $usuario->id_muelle)->with('muelle')->orderBy('numero')->get();
            $usuarios = [];
        }
        $muelles = Muelle::where('activo', true)->orderBy('nombre')->get();


        // guardamos las fechas elegidas por el usuario
        // por defecto ponemos el mes actual por defecto
        $fecha_inicio = $request->input('fecha_inicio', date('Y-m-01')); // Primer día del mes
        $fecha_fin = $request->input('fecha_fin', date('Y-m-t'));      // Último día del mes

        // hacemos la consulta base de reservas (solo las confirmadas)
        $queryReservas = Reserva::with(['usuario', 'amarre.muelle', 'servicios'])
            ->where('estado', 'confirmada')
            ->whereBetween('fecha_entrada', [$fecha_inicio, $fecha_fin]);

        // si se trata de un empleado (rol 2) filtramos las reservas de su muelle
        if ($usuario->id_rol == 2) {
            $queryReservas->whereRelation('amarre', 'id_muelle', $usuario->id_muelle);
        }

        // Ejecutamos la consulta
        $reservas = $queryReservas->get();

        // hacemo un calculo de los KPIs 
        $totalReservas = $reservas->count();
        $ingresosTotales = $reservas->sum('precio_total');

        //Calculamos el desglose de servicios contratados
        // Recorremos las reservas y agrupamos los servicios en un array
        $desgloseServicios = [];
        $ingresosServicios = 0;

        foreach ($reservas as $reserva) {
            foreach ($reserva->servicios as $servicio) {
                $nombre = $servicio->nombre;
                
                if (!isset($desgloseServicios[$nombre])) {
                    $desgloseServicios[$nombre] = [
                        'cantidad' => 0,
                        'total' => 0,
                    ];
                }
                
                // Sumamos la cantidad (si hay pivot usamos pivot->cantidad, si no, 1)
                //con pivot accedemos a la tabla intermedia reserva_servicio.
                $cantidad = $servicio->pivot->cantidad ?? 1;
                $subtotal = $servicio->pivot->subtotal ?? 0;

                $desgloseServicios[$nombre]['cantidad'] += $cantidad;
                $desgloseServicios[$nombre]['total'] += $subtotal;
                $ingresosServicios += $subtotal;
            }
        }

        // Devolvemos la vista con todos nuestros calculos y las variables de las otras pestañas
        return view('admin.backoffice', compact(
            'reservasPendientes', 
            'reservasHistorial', 
            'amarres', 
            'usuarios', 
            'muelles',
            'reservas', 
            'totalReservas', 
            'ingresosTotales', 
            'desgloseServicios', 
            'ingresosServicios',
            'fecha_inicio',
            'fecha_fin'
        ))->with('seccion_activa', 'informes');
    }

    //Método para modificar fechas y tarifa de una reserva (Admin/Empleado)
    /**
     * Actualiza las fechas de entrada/salida y el precio total de una reserva.
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con fechas y precio total.
     * @param int|string $id Identificador de la reserva.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function modificarReserva(Request $request, $id)
    {   
        //Comprobamos que existe la reserva
        $reserva = Reserva::findOrFail($id);
        //Obtenemos el objeto usuario logueado
        $usuario = Auth::user();

        // Comprobamos que el usuario es empleado
        //y que la reserva pertenece al muelle donde trabaja
        if ($usuario->id_rol === 2 && $reserva->amarre->id_muelle !== $usuario->id_muelle) {
            return back()->withErrors(['error' => 'No tienes permiso para modificar reservas de otro muelle.']);
        }

        // procedemos a la validación de los datos. 
        $request->validate([
            'fecha_entrada' => 'required|date',
            'fecha_salida' => 'required|date|after_or_equal:fecha_entrada',
            'precio_total' => 'required|numeric|min:0',
        ], 
        //si alguna validación no se cumple lanzamos errores personalizados
        [
            'fecha_salida.after_or_equal' => 'La fecha de salida no puede ser anterior a la de entrada.',
            'precio_total.min' => 'El precio no puede ser negativo.'
        ]);

        // Actualizamos la reserva si todo ha ido bien
        $reserva->update([
            'fecha_entrada' => $request->fecha_entrada,
            'fecha_salida' => $request->fecha_salida,
            'precio_total' => $request->precio_total,
        ]);

        //retornamos con un mensaje de éxito
        return back()->with('success', "La reserva {$reserva->codigo_reserva} ha sido modificada con éxito.");
    }
    
}
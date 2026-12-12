<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Amarre;
use App\Models\Embarcacion; 
use App\Models\Servicio;
use App\Models\Reserva;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;          
use Illuminate\Support\Str; 

/**
 * Controlador encargado de la gestión de reservas por parte de los usuarios.
 *
 * Permite crear nuevas reservas, consultar el formulario de alta, cancelar reservas
 * y modificar reservas pendientes de confirmación.
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class ReservaController extends Controller
{   
    //Función para mostrar el formulario de reserva
    //la funcion recibe el parámetro id_amarre directamente de la url
    /**
     * Muestra el formulario para crear una reserva en un amarre concreto.
     *
     * @param int|string $id_amarre Identificador del amarre seleccionado.
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create($id_amarre)
    {
        // Si no se ha logueado redirigimos al login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Buscamos en la tabla el reigstro cuyo id coincie con el id_amarre
        // y de paso nos traemos todos los datos del muelle asociado a dicho amarre
        $amarre = Amarre::with('muelle')->findOrFail($id_amarre);

        // Obtenemos las embarcaciones del usuario logueado
        //tenemos ya los datos porque el usuario se ha autentificado
        $usuario = Auth::user();
        $embarcaciones = $usuario->embarcaciones;

        //Obtenemos todos los servicios asociados a ese muelle
        $servicios = $amarre->muelle->servicios() 
            ->where('servicio.activo', true)
            ->wherePivot('disponible', true)
            ->orderBy('servicio.nombre')
            ->get();

        //cuando devuelve la vista dentro del formulario hay un campo oculto
        //<input type="hidden" name="id_amarre" value="{{ $amarre->id_amarre }}">
        //en la vista muestra el amarre, todas als embarcaciones del usuaruo y todos los servicios del muelle
        return view('reserva.create', compact('amarre', 'embarcaciones', 'servicios'));
    }

    //Creamos una función para guardar una nueva reserva en la BD
    //Usamos la clase Request para recibir los datos enviados por el formulario (además de cabeceras, cookies, archivos)
    /**
     * Valida los datos, comprueba disponibilidad y dimensiones, calcula el importe y guarda una nueva reserva.
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con los datos del formulario de reserva.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Con Validator::make revisamos que las reglas se cumplen sin lanzar excepción
        //si todo funciona el codigo continua
        //si falla algo guardamos los errores en el array
        //y redirigimos al usuario al formulario con todos los errores
        $validator = Validator::make($request->all(), [
            'id_amarre' => 'required|exists:amarre,id_amarre',
            'id_embarcacion' => 'required|exists:embarcacion,id_embarcacion',
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'servicios' => 'nullable|array',
            'servicios.*' => 'exists:servicio,id_servicio',
            'acepto_terminos' => 'required|accepted',
        ], [
            // En el caso de que un campo no se cumpla lanzamos un mensaje de error (clave = 'campo.regla')
            'fecha_entrada.required' => 'Debes indicar la fecha de entrada.',
            'fecha_entrada.after_or_equal' => 'La fecha de entrada no puede ser anterior a hoy.',
            'fecha_salida.required' => 'Debes indicar la fecha de salida.',
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la fecha de entrada.',
            'id_embarcacion.required' => 'Por favor, selecciona una embarcación.',
            'id_embarcacion.exists' => 'La embarcación seleccionada no es válida.',
            'acepto_terminos.required' => 'Debes aceptar los Términos y Condiciones y la Política de Reembolsos.',
            'acepto_terminos.accepted' => 'Debes aceptar los Términos y Condiciones y la Política de Reembolsos.',
        ]);

        $errores = []; // Array para acumular todos los errores
        //si existen errores los mostramos
        if ($validator->fails()) {
            $errores = $validator->errors()->all();
        }
    
        // BUSCAMOS EL AMARRE Y LA EMBARCACIÓN
        //el id del amarre está impreso dentro <option value="{{ $barco->id_embarcacion }}">
        //con findorFail devolvemos el amarre o soltamos un null
        // (Solo buscamos si los IDs básicos son válidos para evitar errores)
        //como la ejecucion no se detiene cuando encuentra un error usamos filled: si el valor es nulo
        //busques en la BD
        if ($request->filled('id_amarre') && $request->filled('id_embarcacion') && !$validator->errors()->has('id_amarre') && !$validator->errors()->has('id_embarcacion')) {
            
            //obtenemso el amarre y la embarcación
            $amarre = Amarre::findOrFail($request->id_amarre);
            $embarcacion = Embarcacion::findOrFail($request->id_embarcacion);

            // me preocupo en buscar que los servicios contrados esten disponibles en el muelle
            $serviciosDelMuelle = $amarre->muelle->servicios()
                //busco que el servicio este disponbile en la tabla muelle_servicio
                ->wherePivot('disponible', true)
                //me quedo solo con la columa id_servicio de la tabla servicio
                ->pluck('servicio.id_servicio')
                ->all();
                //nos aseguramos que el usuariuo ha marcado algún servicio
            if ($request->servicios) {
                //si es asi lo recorremos
                foreach ($request->servicios as $idServicio) {
                    //en el momento en que un id de los recibidos no este dentro de los id servicios del muelle
                    if (! in_array((int) $idServicio, $serviciosDelMuelle, true)) {
                        //mostramos error y cortamos
                        $errores[] = 'Uno de los servicios seleccionados no está disponible en este muelle.';
                        break;
                    }
                }
            }    
            //Comprobar que el barco pertenece al usuario logueado
            $usuario = Auth::user();
            if (!$usuario->embarcaciones->contains($embarcacion->id_embarcacion)) {
                $errores[] = 'La embarcación seleccionada no te pertenece.';
            }

            // comprobamos que la embarcación cabe en el amarre
            // Forzamos a float porque PostgreSQL devuelve los decimales como strings
            if ((float)$embarcacion->eslora > (float)$amarre->eslora_max || 
                (float)$embarcacion->manga > (float)$amarre->manga_max || 
                (float)$embarcacion->calado > (float)$amarre->calado_max) {
                //en caso de que exista errores se devuelve al cliente a la misma página del formulario    
                //y gudarda temporalmente los errores para mostrarlos al usuario 
                $errores[] = 'Las dimensiones del amarre no coinciden con las de tu embarcación';
            }

            // comprobamos su el amarre está libre en las fechas solicitadas
            // Buscamos si hay alguna reserva que se cruce con las fechas solicitadas
            // (Solo comprobamos si las fechas básicas son válidas)
            if ($request->filled('fecha_entrada') && $request->filled('fecha_salida') && !$validator->errors()->has('fecha_entrada') && !$validator->errors()->has('fecha_salida')) {
                
                // Buscamos todas las reservas del amarre
                $esReserva = Reserva::where('id_amarre', $amarre->id_amarre)
                    //las que sean pendiente o confimadas
                    ->whereIn('estado', ['pendiente', 'confirmada'])
                    //aquellas cuya fecha de entrada sea anterior o igual a la fecha de salida del usuario
                    ->where('fecha_entrada', '<=', $request->fecha_salida)
                    //aquelals cuya fecha de salida sea posterior o igual a la fecha de salida del usuario
                    ->where('fecha_salida', '>=', $request->fecha_entrada)
                    //si existe. 
                    ->exists();
                //Si existe alguna reserva que cumpla con las limitaciones impuestas
                if ($esReserva) {
                    $errores[] = 'El amarre ya está ocupado en esas fechas.';
                }
            }
        }

        // Si hay algún error acumulado (de validación o de lógica), volvemos al formulario
        if (count($errores) > 0) {
            return back()->withErrors($errores)->withInput();
        }

        //Calculamos los dias
        //para ello usamos la libreria Carbom de laravel que convierte un string en una fecha
        $fechaEntrada = Carbon::parse($request->fecha_entrada);
        $fechaSalida = Carbon::parse($request->fecha_salida);
        //Calculamos la diferencia de dias
        $dias = $fechaEntrada->diffInDays($fechaSalida);
        
        // Si la fecha de entrada y de salida es el mismo dia contamos 1
        if ($dias == 0) $dias = 1; 

        //calculamos el precio entre los dias y la tarifa_base
        $precioTotal = $dias * $amarre->tarifa_base;

        // Procedemos a crear una nueva reserva en la BD
        $nuevaReserva = Reserva::create([
            // Generamos un código único aleatorio (Ej: RES-65A3B)
            'codigo_reserva' => 'RES-' . strtoupper(Str::random(5)),
            'id_usuario' => Auth::id(),
            'id_embarcacion' => $embarcacion->id_embarcacion,
            'id_amarre' => $amarre->id_amarre,
            'fecha_entrada' => $request->fecha_entrada,
            'fecha_salida' => $request->fecha_salida,
            'estado' => 'pendiente',
            'precio_total' => $precioTotal,
        ]);

        // Si hay servicios contratados los guardamos
        //Comprobamos si hay servicios
        //laravel guarda los srevicios como un array;  $request->servicios = [1, 3];

        if ($request->has('servicios')) {
            foreach ($request->servicios as $id_servicio) {
                $servicio = Servicio::find($id_servicio);
                if (!$servicio) continue;

                $esFijo = str_contains(strtolower($servicio->unidad_cobro ?? ''), 'servicio') || str_contains(strtolower($servicio->unidad_cobro ?? ''), 'estancia');
                $multiplicador = $esFijo ? 1 : $dias;
                $subtotalServicio = $servicio->precio_base * $multiplicador;

                // Guardamos en la tabla intermedia reserva_servicio
                $nuevaReserva->servicios()->attach($id_servicio, [
                    'cantidad' => $multiplicador, 
                    'precio_unitario' => $servicio->precio_base,
                    'subtotal' => $subtotalServicio,
                    'fecha_contratacion' => now()
                ]);

                // Por cada vuelta de bucle sumamos el precio del servicio al total
                $precioTotal += $subtotalServicio;
            }

            // Actualizamos el precio total de la reserva con los servicios incluidos
            $nuevaReserva->update(['precio_total' => $precioTotal]);
        }

        // Una vez realizada la reserva redirigimos al cliente a su zona privada
        return redirect()->route('cliente.dashboard')
        //le mostramos un mensaje de éxito con el código alteatorio
            ->with('success', "¡Reserva creada con éxito! Tu código de reserva es: {$nuevaReserva->codigo_reserva}. Estado: Pendiente de aprobación.");
    }

    //***********************************
    //  función para cancelar una reserva
    //************************************
    /**
     * Cancela una reserva pendiente o confirmada perteneciente al usuario autenticado.
     *
     * @param int|string $id Identificador de la reserva.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancelarReserva($id)
    {
        //Buscamos la reserva por su ID
        $reserva = Reserva::findOrFail($id);

        // comprobamos que la reserva sea del usuario
        if ($reserva->id_usuario !== Auth::id()) {
            return back()->withErrors(['error' => 'No tienes permiso para cancelar esta reserva.']);
        }

        // Se pueden cancelar reservas en estado pendiente o confirmada
        if (!in_array($reserva->estado, ['pendiente', 'confirmada'])) {
            return back()->withErrors(['error' => 'Solo puedes cancelar reservas en estado pendiente o confirmada.']);
        }
        
        // Actualizamos el estado a cancelada
        $reserva->update(['estado' => 'cancelada']);

        // redirigimos con mensaje de éxito
        return redirect()->route('cliente.dashboard')
            ->with('success', 'La reserva ' . $reserva->codigo_reserva . ' ha sido cancelada correctamente.');
    }

    //***********************************
    //  función para editar una reserva siempre que esté en estado pendiente
    //************************************
    /**
     * Actualiza fechas y embarcación de una reserva pendiente y recalcula su importe total.
     *
     * @param \Illuminate\Http\Request $request Petición HTTP con las fechas y la embarcación actualizadas.
     * @param int|string $id Identificador de la reserva.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function actualizarReservaCliente(Request $request, $id)
    {
        //comprobamos que la reserva existe
        $reserva = Reserva::findOrFail($id);

        // comprobamos uqe la reserva es del usuario logueado
        if ($reserva->id_usuario !== Auth::id()) {
            abort(403, 'No tienes permiso para modificar esta reserva.');
        }

        // comprobamos que la reserva todavía está en estado pendiente
        if ($reserva->estado !== 'pendiente') {
            return back()->withErrors(['error' => 'Solo puedes modificar reservas que estén pendientes de confirmación.'], 'editarReserva');
        }

        // usamos el modo de validación nativa de laravel
        $validator = Validator::make($request->all(), [
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after_or_equal:fecha_entrada',
            'id_embarcacion' => 'required|exists:embarcacion,id_embarcacion',
        ], [
            'fecha_entrada.after_or_equal' => 'La fecha de entrada no puede ser anterior a hoy.',
            'fecha_salida.after_or_equal' => 'La fecha de salida debe ser posterior o igual a la de entrada.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'editarReserva')
                ->withInput($request->all());
        }

        // comprobamos que el barco es del usuario
        $barco = Embarcacion::findOrFail($request->id_embarcacion);
        $esDelUsuario = $barco->usuarios()->where('usuario.id_usuario', Auth::id())->exists();
        if (!$esDelUsuario) {
            return back()->withErrors(['error' => 'La embarcación seleccionada no te pertenece.'], 'editarReserva');
        }

        // comprobamos que el barco cabe en el amarre nuevo elegido
        if ($barco->eslora > $reserva->amarre->eslora_max || 
            $barco->manga > $reserva->amarre->manga_max || 
            $barco->calado > $reserva->amarre->calado_max) {
            return back()->withErrors(['error' => 'La embarcación seleccionada es demasiado grande para este amarre.'], 'editarReserva');
        }

        // Comprobamos que el amarre está libre en las nuevas fechas (sin contar esta misma reserva)
        $esPosibleReservar = 
        //buscamos todas las reservas que tiene ese amarre    
        Reserva::where('id_amarre', $reserva->id_amarre)
        //excluimos nusetra propia reserva
            ->where('id_reserva', '!=', $reserva->id_reserva)
            //nos quedamos con aquellas que están pendientes o confirmadas
            ->whereIn('estado', ['pendiente', 'confirmada'])
            //filtramos por la fecha de entrda y de salida
            ->where('fecha_entrada', '<=', $request->fecha_salida)
            ->where('fecha_salida', '>=', $request->fecha_entrada)
            ->exists();
        // si encontramos una o más reservas que pasan el filtro significa que ya esta ocupada previamente   
        if ($esPosibleReservar) {
            return back()->withErrors(['error' => 'El amarre ya está ocupado en las fechas seleccionadas.'], 'editarReserva');
        }

        // recalculamos precio
        $fechaEntrada = Carbon::parse($request->fecha_entrada);
        $fechaSalida = Carbon::parse($request->fecha_salida);
        $noches = $fechaEntrada->diffInDays($fechaSalida);
        
        // si la diferencia es 0 forzamos a 1 noche
        if ($noches == 0) $noches = 1; 

        // Sumamos el precio del amarre + los servicios que ya tenía contratados
        $precioAmarre = $reserva->amarre->tarifa_base * $noches;
        $precioServicios = $reserva->servicios()->sum('subtotal'); 
        $nuevoTotal = $precioAmarre + $precioServicios;

        //actualizamos la reserva
        $reserva->update([
            'fecha_entrada' => $request->fecha_entrada,
            'fecha_salida' => $request->fecha_salida,
            'id_embarcacion' => $request->id_embarcacion,
            'precio_total' => $nuevoTotal,
        ]);

        //retornamos con un mensaje de éxito
        return back()->with('success', "Tu reserva {$reserva->codigo_reserva} ha sido actualizada correctamente.");
    }

}
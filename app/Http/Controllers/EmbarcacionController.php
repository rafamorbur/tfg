<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Embarcacion;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator; 

/**
 * Controlador para la gestión de embarcaciones.
 * 
 * Permite al cliente autenticado registrar, modificar y eliminar
 * sus propias embarcaciones, garantizando la validación de datos,
 * la unicidad de matrículas y la protección de la integridad referencial.
 * 
 * @author Rafael Morones Burgos
 * @version 1.0
 */
class EmbarcacionController extends Controller
{
    /**
     * Almacena una nueva embarcación en la base de datos y la asocia
     * al usuario autenticado como propietario.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Creamos el validor; a partir de el verificamso que se cumplen las reglas
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'matricula' => 'required|string|max:50|unique:embarcacion,matricula',
            'eslora' => 'required|numeric|gt:0',
            'manga' => 'required|numeric|gt:0',
            'calado' => 'required|numeric|gt:0',
            'tipo' => 'nullable|string|max:50',
        ], [
            // Errores personalizados
            'matricula.unique' => 'Esta matrícula ya está registrada en el sistema.',
            'nombre.required' => 'El nombre del barco es obligatorio.',
            'eslora.required' => 'La eslora es obligatoria.',
            'eslora.numeric' => 'La eslora debe ser un valor numérico.',
            'eslora.gt' => 'La eslora debe ser mayor que 0.',
            'manga.required' => 'La manga es obligatoria.',
            'manga.numeric' => 'La manga debe ser un valor numérico.',
            'manga.gt' => 'La manga debe ser mayor que 0.',
            'calado.required' => 'El calado es obligatorio.',
            'calado.numeric' => 'El calado debe ser un valor numérico.',
            'calado.gt' => 'El calado debe ser mayor que 0.',
        ]);

        //si hay algun error lo mostramos y volvemos al formulario inmediatamente
        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'crearBarco') //creamos una array para los errores especificos de embarcacion
                ->withInput();
        }

        // Creamos el barco si todo va bien 
        $barco = Embarcacion::create([
            'nombre' => $request->nombre,
            'matricula' => strtoupper($request->matricula),
            'eslora' => $request->eslora,
            'manga' => $request->manga,
            'calado' => $request->calado,
            'tipo' => $request->tipo,
        ]);

        //asociamos el barco al usuario
        Auth::user()->embarcaciones()->attach($barco->id_embarcacion, [
            'rol' => 'propietario'
        ]);

        //redirigimos
        return redirect()->route('cliente.dashboard')
            ->with('success', '¡Embarcación añadida con éxito!');
    }

    /**
     * Actualiza los datos de una embarcación existente.
     * 
     * Valida que el barco pertenezca al usuario logueado antes de aplicar los cambios.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  ID de la embarcación a modificar.
     * @return \Illuminate\Http\RedirectResponse
     */
    //laravel recibe los datos para editar a través de la clase Request además del identificar del barco
    public function update(Request $request, $id)
    {
        // Verificamos que exista el barco. 
        $barco = Embarcacion::findOrFail($id);

        // además comprobamos que el barco pertenece al usuario
        if (!Auth::user()->embarcaciones->contains($barco->id_embarcacion)) {
            return back()->withErrors(['error' => 'No tienes permiso para modificar esta embarcación.']);
        }

        // Creamos el validador; en este caso la matrícula debe ser única excepto para este barco
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'matricula' => 'required|string|max:50|unique:embarcacion,matricula,' . $id . ',id_embarcacion',
            'eslora' => 'required|numeric|min:0',
            'manga' => 'required|numeric|min:0',
            'calado' => 'required|numeric|min:0',
            'tipo' => 'nullable|string|max:50',
        ], [
            //en caso de no cumplirse lanzamos errores personalizados
            'matricula.unique' => 'Esta matrícula ya está registrada en el sistema.',
            'nombre.required' => 'El nombre del barco es obligatorio.',
            'eslora.required' => 'La eslora es obligatoria.',
            'manga.required' => 'La manga es obligatoria.',
            'calado.required' => 'El calado es obligatorio.',
        ]);

        //si hay algun error lo mostramos y volvemos al formulario inmediatamente
        if ($validator->fails()) {
            return back()->withErrors($validator, 'editarBarco')->withInput();
        }

        // Actualizamos los datos del barco
        $barco->update([
            'nombre' => $request->nombre,
            'matricula' => strtoupper($request->matricula),
            'eslora' => $request->eslora,
            'manga' => $request->manga,
            'calado' => $request->calado,
            'tipo' => $request->tipo,
        ]);

        //redirigimos
        return redirect()->route('cliente.dashboard')
            ->with('success', '¡Embarcación modificada con éxito!');
    }

    /**
     * Elimina una embarcación del sistema.
     * 
     * Comprueba que el usuario sea el propietario y que no existan reservas
     * activas asociadas a ella. Si todo es correcto, se desvincula del usuario
     * y se elimina el registro.
     * 
     * @param  int  $id  ID de la embarcación a eliminar.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Buscamos el barco por su ID que nos devolverá un error en caso de no existir
        $barco = Embarcacion::findOrFail($id);

        // comprobamos que el barco pertenece al usuario
        if (!Auth::user()->embarcaciones->contains($barco->id_embarcacion)) {
            return back()->withErrors(['error' => 'No tienes permiso para eliminar esta embarcación.']);
        }

        //no podemos eliminar un barco si tiene reservas activas
        $tieneReservas = Reserva::where('id_embarcacion', $id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($tieneReservas) {
            return back()->withErrors(['error' => 'No puedes eliminar este barco porque tiene reservas activas.']);
        }

        // el barco deja de pertenecer al usuario (en la tabla usuario_embarcación)
        $barco->usuarios()->detach();
        
        // Borramos el barco de la base de datos
        $barco->delete();

        //redirigimos
        return redirect()->route('cliente.dashboard')
            ->with('success', '¡Embarcación eliminada con éxito!');
    }
}
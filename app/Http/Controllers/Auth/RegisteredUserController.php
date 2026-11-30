<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Añadimos los campos requeridos en el registro a la validación
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:150'],
            'documento_tipo' => ['required', 'string', 'in:DNI,NIE,Pasaporte'],
            // Validación específica según el tipo de documento seleccionado
            'numero_documento' => [
                'required',
                'string',
                'unique:usuario,numero_documento',
                Rule::when($request->input('documento_tipo') === 'DNI', [
                    'regex:/^[0-9]{8}[A-Za-z]$/',
                ]),
                Rule::when($request->input('documento_tipo') === 'NIE', [
                    'regex:/^[XYZxyz][0-9]{7}[A-Za-z]$/',
                ]),
                Rule::when($request->input('documento_tipo') === 'Pasaporte', [
                    'regex:/^[A-Za-z0-9]{6,20}$/',
                ]),
            ],

            // Email en minúsculas, formato email y dominio con extensión válida
            'email' => [
                'required',
                'string',
                'lowercase',
                'max:255',
                'email:rfc',
                'regex:/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/',
                'unique:usuario,email',
            ],

            // Contraseña: mín. 8 caracteres, empieza por mayúscula, al menos 1 número y 1 carácter especial
            'contrasena' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^[A-ZÁÉÍÓÚÑ]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],

            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'acepto_privacidad' => ['accepted'],
            'mayor_de_edad' => ['accepted'],
        ], [
            'numero_documento.regex' => 'El número de documento no coincide con el formato requerido para el tipo seleccionado (DNI: 8 dígitos y letra; NIE: X/Y/Z + 7 dígitos + letra).',
            'numero_documento.unique' => 'Ese número de documento ya está registrado.',
            'email.regex' => 'Introduce una dirección de correo electrónico válida (ejemplo: usuario@dominio.es).',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'contrasena.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena.confirmed' => 'La confirmación de la contraseña no coincide.',
            'contrasena.regex' => 'La contraseña debe empezar por mayúscula y contener al menos un número y un carácter especial.',
            'acepto_privacidad.accepted' => 'Debes aceptar la Política de Privacidad para registrarte.',
            'mayor_de_edad.accepted' => 'Debes declarar que eres mayor de 18 años para poder reservar.',
        ]);


        // Una vez validados creamos el usuario con todos los datos
        $user = User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'documento_tipo' => $request->documento_tipo,
            'numero_documento' => $request->numero_documento,
            'email' => $request->email,
            'password' => Hash::make($request->contrasena),
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'id_rol' => 1,
            'activo' => true,
        ]);

        //disparamos el evento del registro
        event(new Registered($user));

        //logueamos el usuario
        Auth::login($user);

        //lo redirigimos a la vista dashboard    
        return redirect(route('cliente.dashboard', absolute: false));
    }
}
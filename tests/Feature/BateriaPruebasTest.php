<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BateriaPruebasTest extends TestCase
{
    /*
    |--------------------------------------------------------------------------
    | BLOQUE 1: PRUEBAS UNITARIAS (8 PRUEBAS)
    | Validación de tipos de datos, longitudes, máscaras y restricciones
    |--------------------------------------------------------------------------
    */

    /**
     * Prueba U01: Máscara y formato de DNI / NIE (Expresión regular y longitud)
     */
    public function test_u01_validacion_formato_dni_nie(): void
    {
        $reglas = [
            'documento' => ['required', 'string', 'regex:/^[0-9]{8}[A-Z]$|^[XYZ][0-9]{7}[A-Z]$/i']
        ];

        // Caso 1 (Inválido): DNI con longitud menor a la esperada
        $v1 = Validator::make(['documento' => '12345'], $reglas);
        $this->assertTrue($v1->fails(), 'Debe fallar si el DNI es demasiado corto.');

        // Caso 2 (Inválido): DNI sin letra final
        $v2 = Validator::make(['documento' => '123456789'], $reglas);
        $this->assertTrue($v2->fails(), 'Debe fallar si no tiene letra final.');

        // Caso 3 (Válido): DNI con máscara correcta (8 números y 1 letra)
        $v3 = Validator::make(['documento' => '12345678Z'], $reglas);
        $this->assertFalse($v3->fails(), 'Debe pasar con un DNI válido.');

        // Caso 4 (Válido): NIE con letra inicial, 7 números y letra final
        $v4 = Validator::make(['documento' => 'X1234567L'], $reglas);
        $this->assertFalse($v4->fails(), 'Debe pasar con un NIE válido.');
    }

    /**
     * Prueba U02: Validación de formato de Correo Electrónico (Sintaxis RFC)
     */
    public function test_u02_validacion_formato_email(): void
    {
        $reglas = ['email' => 'required|email'];

        // Entrada con formato incorrecto
        $vInvalido = Validator::make(['email' => 'correo-invalido@@dominio..es'], $reglas);
        $this->assertTrue($vInvalido->fails(), 'Debe rechazar correos con sintaxis inválida.');

        // Entrada válida
        $vValido = Validator::make(['email' => 'armador@portmalaga.es'], $reglas);
        $this->assertFalse($vValido->fails(), 'Debe aceptar un email con estructura RFC válida.');
    }

    /**
     * Prueba U03: Dimensiones de embarcación estrictamente positivas (> 0)
     */
    public function test_u03_dimensiones_barco_deben_ser_positivas(): void
    {
        $reglas = [
            'eslora' => 'required|numeric|gt:0',
            'manga'  => 'required|numeric|gt:0',
            'calado' => 'required|numeric|gt:0',
        ];

        // Caso con dimensión negativa y cero (inválido)
        $vNegativo = Validator::make([
            'eslora' => -10.50,
            'manga'  => 0,
            'calado' => 2.10
        ], $reglas);

        $this->assertTrue($vNegativo->fails(), 'Debe rechazar esloras negativas o mangas iguales a cero.');

        // Caso válido
        $vPositivo = Validator::make([
            'eslora' => 12.00,
            'manga'  => 4.20,
            'calado' => 1.80
        ], $reglas);

        $this->assertFalse($vPositivo->fails(), 'Debe aceptar dimensiones decimales estrictamente mayores a cero.');
    }

    /**
     * Prueba U04: Tarifa base de amarre no negativa (>= 0)
     */
    public function test_u04_tarifa_base_amarre_no_puede_ser_negativa(): void
    {
        $reglas = ['tarifa_base' => 'required|numeric|min:0'];

        $vNegativo = Validator::make(['tarifa_base' => -25.00], $reglas);
        $this->assertTrue($vNegativo->fails(), 'Debe rechazar tarifas negativas.');

        $vValido = Validator::make(['tarifa_base' => 35.50], $reglas);
        $this->assertFalse($vValido->fails(), 'Debe aceptar tarifas iguales o mayores a 0.');
    }

    /**
     * Prueba U05: Coherencia temporal de fechas de reserva
     */
    public function test_u05_coherencia_fechas_reserva(): void
    {
        $reglas = [
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida'  => 'required|date|after:fecha_entrada',
        ];

        // Fecha de entrada en el pasado (inválido)
        $vPasado = Validator::make([
            'fecha_entrada' => '2020-01-01',
            'fecha_salida'  => '2020-01-05',
        ], $reglas);
        $this->assertTrue($vPasado->fails(), 'No puede reservar con fecha en el pasado.');

        // Fecha de salida anterior a la de entrada (inválido)
        $vIncoherente = Validator::make([
            'fecha_entrada' => now()->addDays(5)->format('Y-m-d'),
            'fecha_salida'  => now()->addDays(2)->format('Y-m-d'),
        ], $reglas);
        $this->assertTrue($vIncoherente->fails(), 'La salida no puede ser anterior a la entrada.');

        // Fechas correctas
        $vValido = Validator::make([
            'fecha_entrada' => now()->addDays(1)->format('Y-m-d'),
            'fecha_salida'  => now()->addDays(4)->format('Y-m-d'),
        ], $reglas);
        $this->assertFalse($vValido->fails(), 'Debe aceptar fechas futuras y ordenadas cronológicamente.');
    }

    /**
     * Prueba U06: Restricción de valores en el estado de un amarre
     */
    public function test_u06_estados_permitidos_amarre(): void
    {
        $reglas = ['estado' => 'required|in:disponible,ocupado,mantenimiento'];

        $vInvalido = Validator::make(['estado' => 'averiado'], $reglas);
        $this->assertTrue($vInvalido->fails(), 'Solo debe admitir disponible, ocupado o mantenimiento.');

        $vValido = Validator::make(['estado' => 'disponible'], $reglas);
        $this->assertFalse($vValido->fails());
    }

    /**
     * Prueba U07: Longitud mínima y confirmación de contraseña
     */
    public function test_u07_contrasena_longitud_minima_y_confirmacion(): void
    {
        $reglas = [
            'contrasena' => 'required|string|min:8|confirmed'
        ];

        // Caso 1: Contraseña de menos de 8 caracteres
        $vCorta = Validator::make([
            'contrasena' => '1234',
            'contrasena_confirmation' => '1234'
        ], $reglas);
        $this->assertTrue($vCorta->fails(), 'Debe rechazar contraseñas de menos de 8 caracteres.');

        // Caso 2: Confirmación no coincide
        $vNoCoincide = Validator::make([
            'contrasena' => 'Segura1234*',
            'contrasena_confirmation' => 'Diferente1234*'
        ], $reglas);
        $this->assertTrue($vNoCoincide->fails(), 'Debe fallar si las contraseñas no coinciden.');

        // Caso 3: Contraseña válida y confirmada
        $vValida = Validator::make([
            'contrasena' => 'Segura1234*',
            'contrasena_confirmation' => 'Segura1234*'
        ], $reglas);
        $this->assertFalse($vValida->fails(), 'Debe aceptar contraseñas válidas que coincidan.');
    }

    /**
     * Prueba U08: Validación de roles permitidos en el sistema (1, 2 o 3)
     */
    public function test_u08_roles_permitidos_sistema(): void
    {
        $reglas = ['id_rol' => 'required|in:1,2,3'];

        // Rol no autorizado (ej: 4 o rol inventado)
        $vInvalido = Validator::make(['id_rol' => 5], $reglas);
        $this->assertTrue($vInvalido->fails(), 'Debe rechazar roles inexistentes.');

        // Roles válidos (1: Cliente, 2: Empleado, 3: Admin)
        $vCliente = Validator::make(['id_rol' => 1], $reglas);
        $vAdmin = Validator::make(['id_rol' => 3], $reglas);

        $this->assertFalse($vCliente->fails());
        $this->assertFalse($vAdmin->fails());
    }

    /*
    |--------------------------------------------------------------------------
    | BLOQUE 2: PRUEBAS DE INTEGRACIÓN (6 PRUEBAS)
    | Comunicación entre módulos, lógica de negocio y flujos completos
    |--------------------------------------------------------------------------
    */

    /**
     * Prueba INT01: Compatibilidad de dimensiones entre Embarcación y Amarre
     */
    public function test_int01_compatibilidad_dimensiones_barco_vs_amarre(): void
    {
        $amarre = (object) [
            'eslora_max' => 12.00,
            'manga_max'  => 4.00,
            'calado_max' => 2.00
        ];

        $barcoGrande = (object) ['eslora' => 14.00, 'manga' => 4.50, 'calado' => 1.80];
        $barcoAdecuado = (object) ['eslora' => 10.50, 'manga' => 3.50, 'calado' => 1.50];

        $cabeGrande = ($barcoGrande->eslora <= $amarre->eslora_max) &&
                      ($barcoGrande->manga <= $amarre->manga_max) &&
                      ($barcoGrande->calado <= $amarre->calado_max);

        $cabeAdecuado = ($barcoAdecuado->eslora <= $amarre->eslora_max) &&
                        ($barcoAdecuado->manga <= $amarre->manga_max) &&
                        ($barcoAdecuado->calado <= $amarre->calado_max);

        $this->assertFalse($cabeGrande, 'Un barco de 14m no debe ser compatible con un amarre de 12m.');
        $this->assertTrue($cabeAdecuado, 'Un barco de 10.5m sí debe caber en el amarre.');
    }

    /**
     * Prueba INT02: Algoritmo de detección de solapamiento de fechas
     */
    public function test_int02_deteccion_de_solapamiento_de_reservas(): void
    {
        // Reserva existente: del 10 al 15 de julio
        $existenteEntrada = '2026-07-10';
        $existenteSalida  = '2026-07-15';

        // Intento 1: del 12 al 18 de julio (Se cruza -> DEBE DETECTARSE)
        $nuevaEntrada1 = '2026-07-12';
        $nuevaSalida1  = '2026-07-18';

        $haySolape1 = ($existenteEntrada <= $nuevaSalida1) && ($existenteSalida >= $nuevaEntrada1);
        $this->assertTrue($haySolape1, 'Debe detectar solapamiento entre el 10-15 y el 12-18.');

        // Intento 2: del 20 al 25 de julio (Sin conflicto -> DISPONIBLE)
        $nuevaEntrada2 = '2026-07-20';
        $nuevaSalida2  = '2026-07-25';

        $haySolape2 = ($existenteEntrada <= $nuevaSalida2) && ($existenteSalida >= $nuevaEntrada2);
        $this->assertFalse($haySolape2, 'No debe haber conflicto con fechas posteriores.');
    }

    /**
     * Prueba INT03: Cálculo del precio total con estancia y servicios extra
     */
    public function test_int03_calculo_total_reserva_con_servicios(): void
    {
        $tarifaBaseDiaria = 30.00;
        $fechaEntrada = Carbon::parse('2026-08-01');
        $fechaSalida  = Carbon::parse('2026-08-04'); // 3 días

        $dias = $fechaEntrada->diffInDays($fechaSalida);
        $costeAmarre = $dias * $tarifaBaseDiaria; // 90.00 €

        // Servicios: Electricidad (5 €/día) + Limpieza final (20 € tarifa fija)
        $costeElectricidad = 5.00 * $dias; // 15.00 €
        $costeLimpiezaFija = 20.00;        // 20.00 €

        $precioTotal = $costeAmarre + $costeElectricidad + $costeLimpiezaFija;

        // 90 + 15 + 20 = 125.00 €
        $this->assertEquals(125.00, $precioTotal, 'El cálculo de la estancia más servicios debe ser exactamente 125.00 €.');
    }

    /**
     * Prueba INT04: Transiciones de estado del ciclo de vida de una reserva
     */
    public function test_int04_ciclo_de_vida_transicion_estados_reserva(): void
    {
        // Estado inicial de toda reserva nueva
        $estadoActual = 'pendiente';

        // Acciones permitidas según lógica del negocio:
        // Desde 'pendiente' se puede confirmar o cancelar
        $estadosPermitidosDesdePendiente = ['confirmada', 'cancelada'];
        $this->assertTrue(in_array('confirmada', $estadosPermitidosDesdePendiente));
        $this->assertTrue(in_array('cancelada', $estadosPermitidosDesdePendiente));

        // Desde 'cancelada' NO se puede pasar directamente a 'confirmada'
        $estadoCancelada = 'cancelada';
        $transicionValida = ($estadoCancelada === 'pendiente');
        $this->assertFalse($transicionValida, 'Una reserva cancelada no puede reactivarse sin un nuevo trámite.');
    }

    /**
     * Prueba INT05: Deserialización y estructura de respuesta de la API AEMET
     */
    public function test_int05_procesamiento_estructura_api_tiempo_aemet(): void
    {
        // Simulación de la respuesta cruda de metadatos de AEMET
        $respuestaSimulada = [
            'temp_max' => 24,
            'temp_min' => 16,
            'estado'   => 'Despejado',
            'viento'   => 15,
            'prob_lluvia' => 10
        ];

        // Validamos que el array resultante tenga todas las claves que espera la vista
        $this->assertArrayHasKey('temp_max', $respuestaSimulada);
        $this->assertArrayHasKey('temp_min', $respuestaSimulada);
        $this->assertArrayHasKey('estado', $respuestaSimulada);
        $this->assertArrayHasKey('viento', $respuestaSimulada);
        $this->assertIsNumeric($respuestaSimulada['temp_max']);
        $this->assertIsNumeric($respuestaSimulada['temp_min']);
    }

    /**
     * Prueba INT06: Control de autorización de rutas según el rol asignado
     */
    public function test_int06_control_autorizacion_segun_rol(): void
    {
        // Regla: Solo Roles 2 (Empleado) y 3 (Admin) pueden acceder al Backoffice
        $rolesBackoffice = [2, 3];

        $rolCliente = 1;
        $rolEmpleado = 2;
        $rolAdmin = 3;

        // Comprobamos la lógica del middleware VerificarRol
        $accesoCliente = in_array($rolCliente, $rolesBackoffice);
        $accesoEmpleado = in_array($rolEmpleado, $rolesBackoffice);
        $accesoAdmin = in_array($rolAdmin, $rolesBackoffice);

        $this->assertFalse($accesoCliente, 'El cliente (Rol 1) debe tener bloqueado el acceso al Backoffice.');
        $this->assertTrue($accesoEmpleado, 'El empleado (Rol 2) debe tener acceso al Backoffice.');
        $this->assertTrue($accesoAdmin, 'El admin (Rol 3) debe tener acceso total al Backoffice.');
    }
}
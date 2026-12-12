@extends('layouts.admin')

@section('content')

    <!-- ========================================== -->
    <!-- SECCIÓN 1: RESERVAS (Visible por defecto)  -->
    <!-- ========================================== -->
    <div id="seccion-reservas" class="block">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Bandeja de Entrada: Reservas Pendientes</h1>
        </div>

        <!-- TABLA DE RESERVAS PENDIENTES -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-12">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm font-semibold">
                    <tr>
                        <th class="p-4 border-b">Código</th>
                        <th class="p-4 border-b">Cliente</th>
                        <th class="p-4 border-b">Embarcación</th>
                        <th class="p-4 border-b">Muelle / Amarre</th>
                        <th class="p-4 border-b">Fechas</th>
                        <th class="p-4 border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    @forelse($reservasPendientes as $reserva)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-mono font-medium">{{ $reserva->codigo_reserva }}</td>
                            <td class="p-4">
                                <div class="font-semibold">{{ $reserva->usuario->nombre }} {{ $reserva->usuario->apellidos }}</div>
                                <div class="text-xs text-slate-500">{{ $reserva->usuario->email }}</div>
                            </td>
                            <td class="p-4">
                                <div>{{ $reserva->embarcacion->nombre }}</div>
                                <div class="text-xs text-slate-500">{{ $reserva->embarcacion->matricula }}</div>
                            </td>
                            <td class="p-4">
                                <div class="font-semibold text-slate-800">{{ $reserva->amarre->muelle->nombre }}</div>
                                <div class="text-xs text-slate-500">Amarre: {{ $reserva->amarre->numero }}</div>
                            </td>
                            <td class="p-4 text-xs">
                                <div>Entrada: {{ \Carbon\Carbon::parse($reserva->fecha_entrada)->format('d/m/Y') }}</div>
                                <div>Salida: {{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}</div>
                            </td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.reserva.aceptar', $reserva->id_reserva) }}" method="POST" onsubmit="return confirm('¿Aceptar esta reserva?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-md text-xs font-bold transition">Aceptar</button>
                                    </form>
                                    <button type="button"class="btn-denegar-reserva bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-xs font-bold transition"
                                        data-id="{{ $reserva->id_reserva }}"data-codigo="{{ $reserva->codigo_reserva }}">Denegar
                                    </button>
                                    
                                    <!-- NUEVO: Botón para modificar la reserva -->
                                    <button type="button" 
                                            class="btn-editar-reserva bg-amber-100 text-amber-800 hover:bg-amber-200 px-3 py-1.5 rounded-md text-xs font-bold transition"
                                            data-id="{{ $reserva->id_reserva }}"
                                            data-entrada="{{ $reserva->fecha_entrada }}"
                                            data-salida="{{ $reserva->fecha_salida }}"
                                            data-precio="{{ $reserva->precio_total }}">
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">No hay reservas pendientes en este momento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- TABLA DE HISTORIAL -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-slate-700">Historial de Reservas</h2>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 text-sm font-semibold">
                    <tr>
                        <th class="p-4 border-b">Código</th>
                        <th class="p-4 border-b">Cliente</th>
                        <th class="p-4 border-b">Muelle / Amarre</th>
                        <th class="p-4 border-b">Fechas</th>
                        <th class="p-4 border-b">Estado</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    @forelse($reservasHistorial as $reserva)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-mono font-medium text-slate-500">{{ $reserva->codigo_reserva }}</td>
                            <td class="p-4">{{ $reserva->usuario->nombre }} {{ $reserva->usuario->apellidos }}</td>
                            <td class="p-4">{{ $reserva->amarre->muelle->nombre }} - {{ $reserva->amarre->numero }}</td>
                            <td class="p-4 text-xs">
                                {{ \Carbon\Carbon::parse($reserva->fecha_entrada)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}
                            </td>
                            <td class="p-4">
                                @if($reserva->estado === 'confirmada')
                                    <span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs font-bold">Confirmada</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2.5 py-1 rounded-full text-xs font-bold">Cancelada</span>
                                @if($reserva->observaciones)
                                    <div class="text-xs text-slate-500 mt-1 italic">{{ $reserva->observaciones }}</div>
                                @endif          
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400 italic">Aún no hay historial de reservas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

       <!-- ========================================== -->
    <!-- SECCIÓN 2: AMARRES (Oculta por defecto)    -->
    <!-- ========================================== -->
    <div id="seccion-amarres" class="hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Control de Amarres</h1>
                <p class="text-xs text-slate-500 mt-0.5">Gestión de puntos de atraque, dimensiones y tarifas base</p>
            </div>
            @if(Auth::user()->id_rol == 3)
            <button id="btn-abrir-modal-amarre" class="bg-teal-700 hover:bg-teal-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-1.5 shadow-sm">
                <span>+</span> Nuevo Amarre
            </button>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm font-semibold">
                    <tr>
                        <th class="p-4 border-b">Muelle</th>
                        <th class="p-4 border-b">Amarre</th>
                        <th class="p-4 border-b">Dimensiones Máx.</th>
                        <th class="p-4 border-b">Tarifa Base</th>
                        <th class="p-4 border-b">Estado</th>
                        <th class="p-4 border-b">Disponibilidad</th>
                        <th class="p-4 border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    @forelse($amarres as $amarre)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold text-slate-800">{{ $amarre->muelle->nombre }}</td>
                            <td class="p-4 font-mono font-bold">{{ $amarre->numero }}</td>
                            <td class="p-4 text-xs">
                                {{ (float)$amarre->eslora_max }}m x {{ (float)$amarre->manga_max }}m x {{ (float)$amarre->calado_max }}m
                            </td>
                            <td class="p-4 font-semibold text-slate-800">
                                {{ number_format($amarre->tarifa_base, 2, ',', '.') }} €<span class="text-xs font-normal text-slate-500">/día</span>
                            </td>
                            <td class="p-4">
                                @if($amarre->estado === 'disponible')
                                    <span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs font-bold">Disponible</span>
                                @elseif($amarre->estado === 'ocupado')
                                    <span class="bg-red-100 text-red-800 px-2.5 py-1 rounded-full text-xs font-bold">Ocupado</span>
                                @else
                                    <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full text-xs font-bold">Mantenimiento</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($amarre->activo)
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded text-xs font-semibold">Activo</span>
                                @else
                                    <span class="bg-slate-100 text-slate-500 border border-slate-200 px-2 py-0.5 rounded text-xs font-semibold">Baja lógica</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <!-- Cambio rápido de estado para empleado y admin -->
                                    <form action="{{ route('admin.amarres.update', $amarre->id_amarre) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="estado" class="border-slate-300 rounded-lg text-xs py-1 focus:border-teal-500 focus:ring-teal-500">
                                            <option value="disponible" {{ $amarre->estado == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                            <option value="ocupado" {{ $amarre->estado == 'ocupado' ? 'selected' : '' }}>Ocupado</option>
                                            <option value="mantenimiento" {{ $amarre->estado == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                                        </select>
                                        <button type="submit" title="Actualizar estado rápido" class="bg-slate-800 hover:bg-slate-900 text-white px-2.5 py-1 rounded-lg text-xs font-bold transition">OK</button>
                                    </form>

                                    <!-- Acciones exclusivas del Administrador (Editar y Baja) -->
                                    @if(Auth::user()->id_rol == 3)
                                        <button type="button" 
                                                class="btn-editar-amarre text-teal-600 hover:text-teal-800 font-semibold text-xs underline ml-1"
                                                data-id="{{ $amarre->id_amarre }}"
                                                data-muelle="{{ $amarre->id_muelle }}"
                                                data-numero="{{ $amarre->numero }}"
                                                data-eslora="{{ (float)$amarre->eslora_max }}"
                                                data-manga="{{ (float)$amarre->manga_max }}"
                                                data-calado="{{ (float)$amarre->calado_max }}"
                                                data-tarifa="{{ (float)$amarre->tarifa_base }}"
                                                data-estado="{{ $amarre->estado }}"
                                                data-activo="{{ $amarre->activo ? '1' : '0' }}"
                                                data-observaciones="{{ $amarre->observaciones }}">
                                            Editar
                                        </button>

                                        <form action="{{ route('admin.amarres.destroy', $amarre->id_amarre) }}" method="POST" class="inline form-eliminar-amarre">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-xs underline">
                                                Dar baja
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">No hay amarres registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================================================= -->
    <!-- MODAL PARA CREAR AMARRE (Solo Administrador)      -->
    <!-- ================================================= -->
    @if(Auth::user()->id_rol == 3)
    <div id="modal-crear-amarre" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="bg-teal-900 p-4 px-6 flex justify-between items-center text-white">
                <h3 class="font-bold text-base">Añadir Nuevo Amarre</h3>
                <button type="button" id="btn-cerrar-modal-amarre" class="text-white/80 hover:text-white text-2xl font-bold">&times;</button>
            </div>
            
            <form action="{{ route('admin.amarres.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Muelle al que pertenece *</label>
                    <select name="id_muelle" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                        <option value="">-- Selecciona un muelle --</option>
                        @foreach($muelles as $muelle)
                            <option value="{{ $muelle->id_muelle }}" {{ old('id_muelle') == $muelle->id_muelle ? 'selected' : '' }}>
                                {{ $muelle->nombre }} ({{ $muelle->localidad }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Código / Número *</label>
                        <input type="text" name="numero" value="{{ old('numero') }}" placeholder="Ej: A-15" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tarifa Base (€/día) *</label>
                        <input type="number" step="0.01" min="0" name="tarifa_base" value="{{ old('tarifa_base', '25.00') }}" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Eslora Máx (m) *</label>
                        <input type="number" step="0.01" min="0.1" name="eslora_max" value="{{ old('eslora_max') }}" placeholder="12.00" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Manga Máx (m) *</label>
                        <input type="number" step="0.01" min="0.1" name="manga_max" value="{{ old('manga_max') }}" placeholder="4.50" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Calado Máx (m) *</label>
                        <input type="number" step="0.01" min="0.1" name="calado_max" value="{{ old('calado_max') }}" placeholder="2.00" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Estado inicial *</label>
                    <select name="estado" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                        <option value="disponible">Disponible</option>
                        <option value="mantenimiento">Mantenimiento</option>
                        <option value="ocupado">Ocupado</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Observaciones (Opcional)</label>
                    <textarea name="observaciones" rows="2" placeholder="Características específicas del pantalán o suministro..." class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">{{ old('observaciones') }}</textarea>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" id="btn-cancelar-modal-amarre" class="w-1/3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2 rounded-lg text-sm transition">Cancelar</button>
                    <button type="submit" class="w-2/3 bg-teal-800 hover:bg-teal-700 text-white font-semibold py-2 rounded-lg text-sm transition shadow-sm">Guardar Amarre</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================================================= -->
    <!-- MODAL PARA EDITAR AMARRE (Solo Administrador)     -->
    <!-- ================================================= -->
    <div id="modal-editar-amarre" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="bg-teal-900 p-4 px-6 flex justify-between items-center text-white">
                <h3 class="font-bold text-base">Modificar Amarre</h3>
                <button type="button" id="btn-cerrar-modal-editar-amarre" class="text-white/80 hover:text-white text-2xl font-bold">&times;</button>
            </div>
            
            <form id="form-editar-amarre" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Muelle *</label>
                    <select id="edit-amarre-muelle" name="id_muelle" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                        @foreach($muelles as $muelle)
                            <option value="{{ $muelle->id_muelle }}">{{ $muelle->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Número / Código *</label>
                        <input type="text" id="edit-amarre-numero" name="numero" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tarifa Base (€/día) *</label>
                        <input type="number" step="0.01" min="0" id="edit-amarre-tarifa" name="tarifa_base" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Eslora Máx (m) *</label>
                        <input type="number" step="0.01" min="0.1" id="edit-amarre-eslora" name="eslora_max" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Manga Máx (m) *</label>
                        <input type="number" step="0.01" min="0.1" id="edit-amarre-manga" name="manga_max" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Calado Máx (m) *</label>
                        <input type="number" step="0.01" min="0.1" id="edit-amarre-calado" name="calado_max" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estado *</label>
                        <select id="edit-amarre-estado" name="estado" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                            <option value="disponible">Disponible</option>
                            <option value="ocupado">Ocupado</option>
                            <option value="mantenimiento">Mantenimiento</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Disponibilidad *</label>
                        <select id="edit-amarre-activo" name="activo" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                            <option value="1">Activo en la plataforma</option>
                            <option value="0">Baja lógica (Inactivo)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Observaciones</label>
                    <textarea id="edit-amarre-observaciones" name="observaciones" rows="2" class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500"></textarea>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" id="btn-cancelar-modal-editar-amarre" class="w-1/3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2 rounded-lg text-sm transition">Cancelar</button>
                    <button type="submit" class="w-2/3 bg-teal-800 hover:bg-teal-700 text-white font-semibold py-2 rounded-lg text-sm transition shadow-sm">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- SECCIÓN 3: USUARIOS (Solo Admin)           -->
    <!-- ========================================== -->
    @if(Auth::user()->id_rol == 3)
    <div id="seccion-usuarios" class="hidden">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Administración de Usuarios</h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm font-semibold">
                    <tr>
                        <th class="p-4 border-b">Usuario</th>
                        <th class="p-4 border-b">Documento</th>
                        <th class="p-4 border-b">Rol Actual</th>
                        <th class="p-4 border-b">Estado</th>
                        <th class="p-4 border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    @foreach($usuarios as $user)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4">
                                <div class="font-semibold text-slate-800">{{ $user->nombre }} {{ $user->apellidos }}</div>
                                <div class="text-xs text-slate-500">{{ $user->email }}</div>
                            </td>
                            <td class="p-4 text-xs">
                                {{ $user->documento_tipo }}: {{ $user->numero_documento }}
                            </td>
                            <td class="p-4">
                                <!-- Formulario para cambiar el rol -->
                                <form action="{{ route('admin.usuarios.rol', $user->id_usuario) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="id_rol" class="border-slate-300 rounded-lg text-xs py-1.5 focus:border-teal-500" {{ $user->id_usuario === Auth::id() ? 'disabled' : '' }}>
                                        <option value="1" {{ $user->id_rol == 1 ? 'selected' : '' }}>Cliente</option>
                                        <option value="2" {{ $user->id_rol == 2 ? 'selected' : '' }}>Empleado</option>
                                        <option value="3" {{ $user->id_rol == 3 ? 'selected' : '' }}>Administrador</option>
                                    </select>
                                    @if($user->id_usuario !== Auth::id())
                                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-2 py-1.5 rounded text-xs font-bold transition">Cambiar</button>
                                    @endif
                                </form>
                            </td>
                            <td class="p-4">
                                @if($user->activo)
                                    <span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs font-bold">Activo</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2.5 py-1 rounded-full text-xs font-bold">Inactivo</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <!-- Formulario para activar/desactivar -->
                                @if($user->id_usuario !== Auth::id())
                                <form action="{{ route('admin.usuarios.estado', $user->id_usuario) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres cambiar el estado de este usuario?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $user->activo ? 'text-red-500 hover:text-red-700' : 'text-green-600 hover:text-green-800' }} font-medium text-xs underline">
                                        {{ $user->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                                @else
                                    <span class="text-slate-400 text-xs italic">Tu cuenta</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- SECCIÓN 4: INFORMES (Oculta por defecto)   -->
    <!-- ========================================== -->
    <div id="seccion-informes" class="hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Informe de Ingresos y Reservas</h1>
                <p class="text-xs text-slate-500 mt-0.5">Resumen de facturación y servicios en el periodo seleccionado</p>
            </div>
        </div>

        <!-- Formulario de filtros -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
            <form action="{{ route('admin.informes') }}" method="GET" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" value="{{ $fecha_inicio }}" required class="border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fecha Fin</label>
                    <input type="date" name="fecha_fin" value="{{ $fecha_fin }}" required class="border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                </div>
                <button type="submit" class="bg-teal-800 hover:bg-teal-700 text-white font-semibold py-2 px-6 rounded-lg text-sm transition shadow-sm">
                    Filtrar Informe
                </button>
            </form>
        </div>

        <!-- Tarjetas de KPIs -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Reservas Confirmadas</p>
                <p class="text-3xl font-black text-slate-800">{{ $totalReservas }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Ingresos por Amarres</p>
                <p class="text-3xl font-black text-teal-700">{{ number_format($ingresosTotales, 2, ',', '.') }} €</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Ingresos por Servicios</p>
                <p class="text-3xl font-black text-sky-700">{{ number_format($ingresosServicios, 2, ',', '.') }} €</p>
            </div>
        </div>

        <!-- Tabla de Desglose de Servicios -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-slate-50">
                <h3 class="font-bold text-slate-700">Desglose de Servicios Contratados</h3>
            </div>
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm font-semibold">
                    <tr>
                        <th class="p-4 border-b">Servicio</th>
                        <th class="p-4 border-b">Veces Contratado</th>
                        <th class="p-4 border-b">Total Facturado</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    @forelse($desgloseServicios as $nombre => $datos)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold">{{ $nombre }}</td>
                            <td class="p-4">{{ $datos['cantidad'] }}</td>
                            <td class="p-4 font-bold text-slate-800">{{ number_format($datos['total'], 2, ',', '.') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-slate-500">No hay servicios contratados en este periodo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================================================= -->
    <!-- MODAL PARA EDITAR RESERVA (Admin / Empleado)      -->
    <!-- ================================================= -->
    <div id="modal-editar-reserva" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-teal-900 p-4 px-6 flex justify-between items-center text-white">
                <h3 class="font-bold text-base">Modificar Reserva</h3>
                <button type="button" id="btn-cerrar-modal-reserva" class="text-white/80 hover:text-white text-2xl font-bold">&times;</button>
            </div>
            
            <form id="form-editar-reserva" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PATCH')
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fecha Entrada *</label>
                        <input type="date" id="edit-reserva-entrada" name="fecha_entrada" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fecha Salida *</label>
                        <input type="date" id="edit-reserva-salida" name="fecha_salida" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Precio Total (€) *</label>
                    <input type="number" step="0.01" min="0" id="edit-reserva-precio" name="precio_total" required class="w-full border-slate-300 rounded-lg text-sm focus:border-teal-500 focus:ring-teal-500">
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" id="btn-cancelar-modal-reserva" class="w-1/3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2 rounded-lg text-sm transition">Cancelar</button>
                    <button type="submit" class="w-2/3 bg-teal-800 hover:bg-teal-700 text-white font-semibold py-2 rounded-lg text-sm transition shadow-sm">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
    <!-- ================================================= -->
    <!-- MODAL PARA DENEGAR RESERVA CON MOTIVO             -->
    <!-- ================================================= -->
    <div id="modal-denegar-reserva" role="dialog" aria-modal="true" aria-label="Denegar reserva" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-red-700 p-4 px-6 flex justify-between items-center text-white">
                <h3 class="font-bold text-base">Denegar Reserva <span id="denegar-codigo-reserva" class="font-mono"></span></h3>
                <button type="button" id="btn-cerrar-modal-denegar" class="text-white/80 hover:text-white text-2xl font-bold">&times;</button>
            </div>

            <form id="form-denegar-reserva" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="motivo_rechazo" class="block text-xs font-bold text-slate-700 mb-1">Motivo del rechazo *</label>
                    <textarea id="motivo_rechazo" name="motivo_rechazo" rows="3" required maxlength="500"
                              placeholder="escribe aqui el motivo "
                              class="w-full border-slate-300 rounded-lg text-sm focus:border-red-500 focus:ring-red-500"></textarea>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" id="btn-cancelar-modal-denegar" class="w-1/3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2 rounded-lg text-sm transition">Cancelar</button>
                    <button type="submit" class="w-2/3 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg text-sm transition shadow-sm">Confirmar Denegación</button>
                </div>
            </form>
        </div>
    </div>
@endsection
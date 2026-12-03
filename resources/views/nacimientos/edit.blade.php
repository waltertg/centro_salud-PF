@extends('layouts.main')
@section('subtitulo', 'Editar Nacimiento')
@section('user_name')

    <a href="{{ route('nacimientos.index') }}"
       class="flex items-center gap-2 px-2 py-2 rounded-xl
              bg-red-600 hover:bg-red-700 text-white transition">

        <i class="fas fa-arrow-left"></i>
        Volver

    </a>

@endsection
@section('contenido')
    @php
        $bebe = $nacimiento->poblador;
        $tipoMadreInicial = old('tipo_madre', $nacimiento->id_madre ? 'poblador' : 'externo');
        $tipoPadreInicial = old('tipo_padre', $nacimiento->id_padre ? 'poblador' : 'externo');
        $fechaFormateada = optional($nacimiento->fecha_nacimiento)->format('Y-m-d') ?? substr((string) $nacimiento->fecha_nacimiento, 0, 10);
        $horaFormateada = $nacimiento->hora_nacimiento ? substr((string) $nacimiento->hora_nacimiento, 0, 5) : '';
    @endphp

    <form action="{{ route('nacimientos.update', $nacimiento->id) }}" method="post" class="grid grid-cols-4 gap-4"
        x-data='{
            pobladores: @json($pobladores),
            tipoMadre: "{{ $tipoMadreInicial }}",
            tipoPadre: "{{ $tipoPadreInicial }}",
            madreId: "{{ old('id_madre', $nacimiento->id_madre ?? '') }}",
            padreId: "{{ old('id_padre', $nacimiento->id_padre ?? '') }}",
            madreDni: "{{ old('madre_dni', $nacimiento->madre_dni ?? '') }}",
            madreNombre: "{{ old('madre_nombre_completo', $nacimiento->madre_nombre_completo ?? '') }}",
            padreDni: "{{ old('padre_dni', $nacimiento->padre_dni ?? '') }}",
            padreNombre: "{{ old('padre_nombre_completo', $nacimiento->padre_nombre_completo ?? '') }}",
            get madreSeleccionada() {
                return this.pobladores.find(p => p.id == this.madreId) || null;
            },
            get padreSeleccionado() {
                return this.pobladores.find(p => p.id == this.padreId) || null;
            }
        }'>
        @csrf
        @method('PUT')

        {{-- Datos del recién nacido --}}
        <div class="col-span-4 bg-white border border-gray-300 rounded p-4 grid grid-cols-4 gap-4">
            <h2 class="col-span-4 font-bold text-lg border-b pb-2">Datos del Recién Nacido</h2>

            <div class="flex flex-col">
                <label>Nombres</label>
                <input type="text" name="nombres" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('nombres', $bebe ? $bebe->nombres : '') }}" />
                @error('nombres')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col">
                <label>Apellido Paterno</label>
                <input type="text" name="apellido_paterno" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('apellido_paterno', $bebe ? $bebe->apellido_paterno : '') }}" />
                @error('apellido_paterno')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col">
                <label>Apellido Materno</label>
                <input type="text" name="apellido_materno" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('apellido_materno', $bebe ? $bebe->apellido_materno : '') }}" />
                @error('apellido_materno')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col">
                <label>Sexo</label>
                <select name="sexo" class="border border-gray-300 rounded px-2 py-1">
                    <option value="">Seleccione sexo</option>
                    <option value="M" @if (old('sexo', $nacimiento->sexo) == 'M') selected @endif>Masculino (M)</option>
                    <option value="F" @if (old('sexo', $nacimiento->sexo) == 'F') selected @endif>Femenino (F)</option>
                </select>
                @error('sexo')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col">
                <label>Fecha Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('fecha_nacimiento', $fechaFormateada) }}" />
                @error('fecha_nacimiento')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col">
                <label>Hora Nacimiento</label>
                <input type="time" name="hora_nacimiento" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('hora_nacimiento', $horaFormateada) }}" />
                @error('hora_nacimiento')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col col-span-2">
                <label>Familia (opcional)</label>
                <select name="id_familia" class="border border-gray-300 rounded px-2 py-1">
                    <option value="">Sin familia asignada</option>
                    @foreach ($familias as $familia)
                        <option value="{{ $familia->id }}" @if (old('id_familia', $nacimiento->id_familia) == $familia->id) selected @endif>
                            {{ $familia->apellidos }} @if($familia->numero_familia) ({{ $familia->numero_familia }}) @endif
                        </option>
                    @endforeach
                </select>
                @error('id_familia')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Madre: pobladora de la comunidad o externa --}}
        <div class="col-span-2 bg-white border border-gray-300 rounded p-4 space-y-3">
            <div class="flex items-center justify-between border-b pb-2">
                <h2 class="font-bold text-lg">Madre</h2>
                <select name="tipo_madre" x-model="tipoMadre" class="border border-gray-300 rounded px-2 py-1 text-sm">
                    <option value="poblador">Pobladora (de la comunidad)</option>
                    <option value="externo">Externa (no registrada)</option>
                </select>
            </div>

            <div x-show="tipoMadre === 'poblador'" class="flex flex-col">
                <label>Seleccionar Pobladora</label>
                <select name="id_madre" x-model="madreId" class="border border-gray-300 rounded px-2 py-1">
                    <option value="">Seleccione una pobladora</option>
                    @foreach ($pobladores as $poblador)
                        <option value="{{ $poblador->id }}">
                            {{ $poblador->nombres }} {{ $poblador->apellido_paterno }} {{ $poblador->apellido_materno }}
                            @if($poblador->dni) - DNI: {{ $poblador->dni }} @endif
                        </option>
                    @endforeach
                </select>
                @error('id_madre')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div x-show="tipoMadre === 'externo'" class="space-y-3">
                <div class="flex flex-col">
                    <label>DNI Madre (externa)</label>
                    <input type="text" name="madre_dni" x-model="madreDni"
                        class="border border-gray-300 rounded px-2 py-1" />
                    @error('madre_dni')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    <label>Nombre Completo Madre (externa)</label>
                    <input type="text" name="madre_nombre_completo" x-model="madreNombre"
                        class="border border-gray-300 rounded px-2 py-1" />
                    @error('madre_nombre_completo')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Padre: poblador de la comunidad o externo --}}
        <div class="col-span-2 bg-white border border-gray-300 rounded p-4 space-y-3">
            <div class="flex items-center justify-between border-b pb-2">
                <h2 class="font-bold text-lg">Padre (opcional)</h2>
                <select name="tipo_padre" x-model="tipoPadre" class="border border-gray-300 rounded px-2 py-1 text-sm">
                    <option value="poblador">Poblador (de la comunidad)</option>
                    <option value="externo">Externo (no registrado)</option>
                </select>
            </div>

            <div x-show="tipoPadre === 'poblador'" class="flex flex-col">
                <label>Seleccionar Poblador</label>
                <select name="id_padre" x-model="padreId" class="border border-gray-300 rounded px-2 py-1">
                    <option value="">No especificado / Seleccione poblador</option>
                    @foreach ($pobladores as $poblador)
                        <option value="{{ $poblador->id }}">
                            {{ $poblador->nombres }} {{ $poblador->apellido_paterno }} {{ $poblador->apellido_materno }}
                            @if($poblador->dni) - DNI: {{ $poblador->dni }} @endif
                        </option>
                    @endforeach
                </select>
                @error('id_padre')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div x-show="tipoPadre === 'externo'" class="space-y-3">
                <div class="flex flex-col">
                    <label>DNI Padre (externo)</label>
                    <input type="text" name="padre_dni" x-model="padreDni"
                        class="border border-gray-300 rounded px-2 py-1" />
                    @error('padre_dni')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    <label>Nombre Completo Padre (externo)</label>
                    <input type="text" name="padre_nombre_completo" x-model="padreNombre"
                        class="border border-gray-300 rounded px-2 py-1" />
                    @error('padre_nombre_completo')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Detalles del parto --}}
        <div class="col-span-4 bg-white border border-gray-300 rounded p-4 grid grid-cols-4 gap-4">
            <h2 class="col-span-4 font-bold text-lg border-b pb-2">Detalles del Parto</h2>

            <div class="flex flex-col">
                <label>Tipo de Parto</label>
                <input type="text" name="tipo_parto" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('tipo_parto', $nacimiento->tipo_parto) }}" placeholder="Ej. Eutócico, Cesárea" />
                @error('tipo_parto')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col col-span-3">
                <label>Lugar de Nacimiento</label>
                <input type="text" name="lugar_nacimiento" class="border border-gray-300 rounded px-2 py-1"
                    value="{{ old('lugar_nacimiento', $nacimiento->lugar_nacimiento) }}" placeholder="Ej. Centro de Salud San Pedro y San Pablo" />
                @error('lugar_nacimiento')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col col-span-4">
                <label>Observaciones</label>
                <textarea name="observaciones" rows="2" class="border border-gray-300 rounded px-2 py-1">{{ old('observaciones', $nacimiento->observaciones) }}</textarea>
                @error('observaciones')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Vista previa rápida de los padres elegidos --}}
        <div class="col-span-4 bg-gray-50 border border-gray-300 rounded p-3 text-sm">
            <strong>Resumen de padres:</strong>
            <span class="ml-2">
                Madre:
                <template x-if="tipoMadre === 'poblador'">
                    <span x-text="madreSeleccionada ? `${madreSeleccionada.nombres} ${madreSeleccionada.apellido_paterno} ${madreSeleccionada.apellido_materno}` : 'No seleccionada'"></span>
                </template>
                <template x-if="tipoMadre === 'externo'">
                    <span x-text="madreNombre ? `${madreNombre} (${madreDni || 'Sin DNI'})` : 'Externa sin nombre'"></span>
                </template>
            </span>
            <span class="ml-4">
                | Padre:
                <template x-if="tipoPadre === 'poblador'">
                    <span x-text="padreSeleccionado ? `${padreSeleccionado.nombres} ${padreSeleccionado.apellido_paterno} ${padreSeleccionado.apellido_materno}` : 'No especificado'"></span>
                </template>
                <template x-if="tipoPadre === 'externo'">
                    <span x-text="padreNombre ? `${padreNombre} (${padreDni || 'Sin DNI'})` : 'Externo sin nombre'"></span>
                </template>
            </span>
        </div>

        <div class="col-span-4">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-500">
                Actualizar
            </button>
        </div>
    </form>
@endsection

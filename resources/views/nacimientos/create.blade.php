@extends('layouts.main')
@section('subtitulo','Registrar Nacimiento')
@section('boton-crear')
<a href="{{ route('nacimientos.index') }}" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i> Regresar
    </a>
@endsection
@section('contenido')
<h1 class="text-xl font-bold mb-4">Nuevo Registro de Nacimiento</h1>
@if ($errors->any())
<div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
    <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('nacimientos.store') }}" method="POST" class="space-y-4">
    @csrf

    {{-- Datos de la Madre --}}
    <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-2">
            <h2 class="font-semibold text-gray-800">Datos de la Madre</h2>
            <div class="flex space-x-4 text-sm">
                <label class="inline-flex items-center space-x-1">
                    <input type="radio" name="tipo_madre" value="poblador" {{ old('tipo_madre', 'poblador') == 'poblador' ? 'checked' : '' }} onchange="toggleMadre()">
                    <span>Pobladora de la comunidad</span>
                </label>
                <label class="inline-flex items-center space-x-1">
                    <input type="radio" name="tipo_madre" value="externo" {{ old('tipo_madre') == 'externo' ? 'checked' : '' }} onchange="toggleMadre()">
                    <span>Externa / No registrada</span>
                </label>
            </div>
        </div>

        <div id="madre-poblador">
            <label class="block text-sm font-medium mb-1">Seleccionar madre en pobladores</label>
            <select name="id_madre" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="">Seleccione una pobladora</option>
                @foreach($pobladores as $poblador)
                <option value="{{ $poblador->id }}" {{ old('id_madre') == $poblador->id ? 'selected' : '' }}>
                    {{ $poblador->nombre_completo }} {{ $poblador->dni ? '(DNI: '.$poblador->dni.')' : '' }}
                </option>
                @endforeach
            </select>
        </div>

        <div id="madre-externo" class="grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
            <div>
                <label class="block text-sm font-medium mb-1">DNI de la Madre (externa)</label>
                <input type="text" name="madre_dni" value="{{ old('madre_dni') }}" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nombre Completo de la Madre *</label>
                <input type="text" name="madre_nombre_completo" value="{{ old('madre_nombre_completo') }}" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
        </div>
    </div>

    {{-- Datos del Padre --}}
    <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-2">
            <h2 class="font-semibold text-gray-800">Datos del Padre (opcional)</h2>
            <div class="flex space-x-4 text-sm">
                <label class="inline-flex items-center space-x-1">
                    <input type="radio" name="tipo_padre" value="poblador" {{ old('tipo_padre', 'poblador') == 'poblador' ? 'checked' : '' }} onchange="togglePadre()">
                    <span>Poblador de la comunidad</span>
                </label>
                <label class="inline-flex items-center space-x-1">
                    <input type="radio" name="tipo_padre" value="externo" {{ old('tipo_padre') == 'externo' ? 'checked' : '' }} onchange="togglePadre()">
                    <span>Externo / No registrado</span>
                </label>
            </div>
        </div>

        <div id="padre-poblador">
            <label class="block text-sm font-medium mb-1">Seleccionar padre en pobladores</label>
            <select name="id_padre" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="">No especificado / Seleccione poblador</option>
                @foreach($pobladores as $poblador)
                <option value="{{ $poblador->id }}" {{ old('id_padre') == $poblador->id ? 'selected' : '' }}>
                    {{ $poblador->nombre_completo }} {{ $poblador->dni ? '(DNI: '.$poblador->dni.')' : '' }}
                </option>
                @endforeach
            </select>
        </div>

        <div id="padre-externo" class="grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
            <div>
                <label class="block text-sm font-medium mb-1">DNI del Padre (externo)</label>
                <input type="text" name="padre_dni" value="{{ old('padre_dni') }}" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nombre Completo del Padre</label>
                <input type="text" name="padre_nombre_completo" value="{{ old('padre_nombre_completo') }}" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
        </div>
    </div>

    {{-- Datos del Recién Nacido --}}
    <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs space-y-3">
        <h2 class="font-semibold text-gray-800 border-b pb-2">Datos del Recién Nacido</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nombres *</label>
                <input type="text" name="nombres" value="{{ old('nombres') }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Apellido Paterno *</label>
                <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Apellido Materno *</label>
                <input type="text" name="apellido_materno" value="{{ old('apellido_materno') }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Fecha de Nacimiento *</label>
                <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', date('Y-m-d')) }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Hora de Nacimiento</label>
                <input type="time" name="hora_nacimiento" value="{{ old('hora_nacimiento') }}" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Sexo *</label>
                <select name="sexo" required class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Seleccione</option>
                    <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino (M)</option>
                    <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino (F)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Familia (opcional)</label>
                <select name="id_familia" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Sin familia asignada</option>
                    @foreach($familias as $familia)
                    <option value="{{ $familia->id }}" {{ old('id_familia') == $familia->id ? 'selected' : '' }}>
                        {{ $familia->apellidos }} ({{ $familia->comunidad ? $familia->comunidad->nombre : 'Comunidad' }})
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Detalles del Parto --}}
    <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs space-y-3">
        <h2 class="font-semibold text-gray-800 border-b pb-2">Detalles del Parto</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tipo de Parto</label>
                <input type="text" name="tipo_parto" value="{{ old('tipo_parto') }}" placeholder="Ej. Eutócico, Cesárea" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Lugar de Nacimiento</label>
                <input type="text" name="lugar_nacimiento" value="{{ old('lugar_nacimiento', 'Centro de Salud San Pedro y San Pablo') }}" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Observaciones</label>
                <textarea name="observaciones" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('observaciones') }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end space-x-2">
        <a href="{{ route('nacimientos.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded">Cancelar</a>
        <button type="submit" class="px-4 py-2 bg-cyan-700 text-white rounded hover:bg-cyan-500">Guardar Nacimiento</button>
    </div>
</form>

<script>
    function toggleMadre() {
        const esPoblador = document.querySelector('input[name="tipo_madre"]:checked').value === 'poblador';
        document.getElementById('madre-poblador').classList.toggle('hidden', !esPoblador);
        document.getElementById('madre-externo').classList.toggle('hidden', esPoblador);
    }

    function togglePadre() {
        const esPoblador = document.querySelector('input[name="tipo_padre"]:checked').value === 'poblador';
        document.getElementById('padre-poblador').classList.toggle('hidden', !esPoblador);
        document.getElementById('padre-externo').classList.toggle('hidden', esPoblador);
    }

    toggleMadre();
    togglePadre();
</script>
@endsection

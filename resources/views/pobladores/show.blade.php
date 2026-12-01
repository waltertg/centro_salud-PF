
@extends('layouts.main')

@section('user_name')
    <a href="{{ route('pobladores.index') }}"
       class="flex items-center gap-2 px-2 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white transition">
        <i class="fas fa-arrow-left"></i>
        Volver
    </a>
@endsection

@section('contenido')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- Encabezado --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user text-2xl"></i>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Información del Poblador
                    </h1>
                    <p class="text-gray-500 text-sm">
                        Datos personales y de registro
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Datos personales --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            <i class="fas fa-id-card text-blue-600 mr-2"></i>
            Datos personales
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <div>
                <p class="text-sm text-gray-500">DNI</p>
                <p class="font-semibold text-gray-800">{{ $poblador->dni ?? 'No registrado' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nombres</p>
                <p class="font-semibold text-gray-800">{{ $poblador->nombres }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Apellido paterno</p>
                <p class="font-semibold text-gray-800">{{ $poblador->apellido_paterno }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Apellido materno</p>
                <p class="font-semibold text-gray-800">{{ $poblador->apellido_materno }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fecha de nacimiento</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($poblador->fecha_de_nacimiento)->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Sexo</p>
                <p class="font-semibold text-gray-800">
                    {{ $poblador->sexo === 'M' ? 'Masculino' : 'Femenino' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Datos de contacto --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            <i class="fas fa-address-book text-blue-600 mr-2"></i>
            Datos de contacto
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-gray-500">Teléfono</p>
                <p class="font-semibold text-gray-800">{{ $poblador->telefono ?? 'No registrado' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Dirección</p>
                <p class="font-semibold text-gray-800">{{ $poblador->direccion ?? 'No registrada' }}</p>
            </div>

        </div>
    </div>

    {{-- Comunidad y estado --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
            Comunidad y estado
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-gray-500">Comunidad</p>
                <p class="font-semibold text-gray-800">
                    {{ $poblador->comunidad->nombre ?? 'Sin comunidad asignada' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Estado</p>

                @if($poblador->estado === 'activo')
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                        Activo
                    </span>
                @else
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                        Fallecido
                    </span>
                @endif

            </div>

        </div>
    </div>

    {{-- Acciones --}}
    <div class="flex flex-wrap justify-end gap-3">
        <a href="{{ route('pobladores.edit', $poblador->id) }}"
           class="px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
            <i class="fas fa-edit mr-2"></i>
            Editar poblador
        </a>
    </div>

</div>

@endsection

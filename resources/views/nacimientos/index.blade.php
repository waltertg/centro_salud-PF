@extends('layouts.main')
@section('user_name')
@section('boton-crear')
    <div class="flex justify-between items-center mb-4">
        <div>
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-baby-carriage text-4xl text-blue-900"></i>
                <h1 class="text-4xl font-bold text-blue-900">Nacimientos</h1>
            </div>
            <p>Registro de nacimientos del centro de salud</p>
        </div>

        <div>
            <a href="" class="bg-cyan-700 text-white px-4 py-2 rounded hover:bg-cyan-500">+ Nuevo Nacimiento</a>
        </div>
    </div>
@endsection
@section('contenido')
   <div class="flex justify-between items-center mb-4">
        <div>
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-baby-carriage text-4xl text-blue-900"></i>
                <h1 class="text-4xl font-bold text-blue-900">Nacimientos</h1>
            </div>
            <p>Registro de nacimientos del centro de salud</p>
        </div>

        <div>
            <a href="{{ route('nacimientos.create') }}" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-500">+ Nuevo Nacimiento</a>
        </div>
    </div>
    <form method="GET" action="{{ route('nacimientos.index') }}" class="bg-white p-4 rounded-xl shadow-sm mb-6 flex flex-wrap gap-3">
            <input type="text" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar por DNI, recién nacido, madre o padre..."
                   class="border border-slate-300 rounded-lg px-3 py-2 text-sm flex-1 min-w-60">

            <select name="sexo" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Todos los sexos</option>
                <option value="M" @selected(request('sexo') === 'M')>Masculino (M)</option>
                <option value="F" @selected(request('sexo') === 'F')>Femenino (F)</option>
            </select>

            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Filtrar</button>
            <a href="{{ route('nacimientos.index') }}" class="border border-slate-300 px-4 py-2 rounded-lg text-sm">Limpiar</a>
    </form>
    @if(session('correcto'))
    <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
        {{ session('correcto') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="min-w-full shadow-2xs divide-y divide-x divide-gray-200 bg-white rounded border border-gray-200">
                <thead class="bg-gray-200 border border-gray-300">
                    <tr>
                        <th class="py-2 text-left px-2">Fecha</th>
                        <th class="py-2 text-left px-2">Recién Nacido</th>
                        <th class="py-2 text-left px-2">Sexo</th>
                        <th class="py-2 text-left px-2">Madre</th>
                        <th class="py-2 text-left px-2">Padre</th>
                        <th class="py-2 text-left px-2">Lugar / Parto</th>
                        <th class="py-2  px-2 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-x divide-gray-200">
                    @forelse($nacimientos as $nacimiento)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 whitespace-nowrap">{{ $nacimiento->fecha_nacimiento->format('d/m/Y') }}</td>
                            <td class="p-3 font-medium">{{ $nacimiento->poblador?->nombre_completo ?? '—' }}</td>
                            <td class="p-3">{{ $nacimiento->sexo }}</td>
                            <td class="p-3">
                                {{ $nacimiento->nombre_madre_mostrar }}
                                <span class="block text-xs text-slate-400">
                                    {{ $nacimiento->id_madre ? 'Pobladora' : 'Externa' }}
                                </span>
                            </td>
                            <td class="p-3">
                                {{ $nacimiento->nombre_padre_mostrar }}
                                <span class="block text-xs text-slate-400">
                                    {{ $nacimiento->id_padre ? 'Poblador' : ($nacimiento->padre_nombre_completo ? 'Externo' : 'No declarado') }}
                                </span>
                            </td>
                            <td class="p-3">
                                {{ $nacimiento->lugar_nacimiento ?? '—' }}
                                <span class="block text-xs text-slate-400">{{ $nacimiento->tipo_parto ?? '' }}</span>
                            </td>
                            <td class="px-2 py-2 flex space-x-1 justify-center">
                                <a href="{{ route('nacimientos.edit',$nacimiento->id) }}" class="px-4 py-1 bg-green-600 text-white rounded">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="rounded px-4 py-1 bg-red-600 text-white"
                                    onclick="document.getElementById('modal-delete-{{ $nacimiento->id }}').classList.remove('hidden')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div class="hidden" id="modal-delete-{{ $nacimiento->id }}"> <!--CONFIRMAR ELIMINAR -->
                                    <div class="fixed inset-0 bg-black/30 z-50 flex items-center justify-center">
                                        <div class="bg-white p-5 rounded shadow-lg"><!-- Contenido del MOdal -->
                                        <h1 class="bg-red-400 p-2 rounded">Confirmar Eliminación</h1>
                                        <p class="px-2 mt-4 mb-4">
                                            ¿Estás seguro de que deseas eliminar al recien nacido"
                                        </p>
                                        <div class="bg-gray-200 p-2 rounded flex justify-end space-x-2">
                                            <button class="px-4 py-1 bg-gray-400 text-white rounded" onclick="document.getElementById('modal-delete-{{ $nacimiento->id }}').classList.add('hidden')">Cancelar</button>
                                            <form action="{{ route('nacimientos.destroy',$nacimiento->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-1 bg-red-600 text-white rounded">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-500">No hay nacimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

@endsection

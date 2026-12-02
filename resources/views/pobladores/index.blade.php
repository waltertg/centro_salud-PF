@extends('layouts.main')

@section('user_name')
    <a href="{{ route('pobladores.dashboard') }}"
       class="flex items-center gap-2 px-2 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white transition">
        <i class="fas fa-arrow-left"></i>
        Volver
    </a>
@endsection

@section('contenido')

<div class="space-y-5">

    <!-- ENCABEZADO -->
    <div class="flex flex-wrap justify-between items-center gap-4 p-5 bg-blue-100 rounded-2xl">

        <div class="flex items-center gap-4">
            <i class="fas fa-users text-5xl text-blue-700"></i>

            <div>
                <h1 class="text-3xl font-bold text-blue-900">
                    Personas Registradas
                </h1>

                <p class="text-blue-800">
                    Administración y consulta de los pobladores registrados.
                </p>
            </div>
        </div>

        <a href="{{ route('pobladores.create') }}"
           class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl font-semibold">
            <i class="fas fa-user-plus mr-2"></i>
            Nuevo poblador
        </a>

    </div>


    <!-- MENSAJE DE ÉXITO -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- MENSAJE DE ERRORES -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CONTADOR -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Total de pobladores</p>
                    <p class="text-3xl font-bold text-blue-800">
                        {{ $pobladores->total() }}
                    </p>
                </div>
                <i class="fas fa-users text-4xl text-blue-300"></i>
            </div>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Página actual</p>
                    <p class="text-3xl font-bold text-green-700">
                        {{ $pobladores->currentPage() }}
                    </p>
                </div>
                <i class="fas fa-file-alt text-4xl text-green-300"></i>
            </div>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Registros por página</p>
                    <p class="text-3xl font-bold text-purple-700">10</p>
                </div>
                <i class="fas fa-list text-4xl text-purple-300"></i>
            </div>
        </div>

    </div>

    <!-- TABLA -->
    <div class="bg-white border border-gray-200 shadow-md rounded-2xl overflow-hidden">

        <div class="p-5 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-table text-blue-600 mr-2"></i>
                Listado de pobladores
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-blue-700 text-white">
                    <tr>
                        <th class="px-4 py-4">N.º</th>
                        <th class="px-4 py-4">DNI</th>
                        <th class="px-4 py-4">Nombres y apellidos</th>
                        <th class="px-4 py-4">Sexo</th>
                        <th class="px-4 py-4">Nacimiento</th>
                        <th class="px-4 py-4">Comunidad</th>
                        <th class="px-4 py-4">Teléfono</th>
                        <th class="px-4 py-4 text-center">Estado</th>
                        <th class="px-4 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($pobladores as $poblador)

                        <tr class="hover:bg-blue-50 transition">

                            <td class="px-4 py-4 font-semibold">
                                {{ $pobladores->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $poblador->dni ?? 'Sin DNI' }}
                            </td>

                            <td class="px-4 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $poblador->nombres }}
                                </div>

                                <div class="text-gray-500 text-xs">
                                    {{ $poblador->apellido_paterno }}
                                    {{ $poblador->apellido_materno }}
                                </div>
                            </td>

                            <td class="px-4 py-4">
                                {{ $poblador->sexo == 'M' ? 'Masculino' : 'Femenino' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ \Carbon\Carbon::parse($poblador->fecha_de_nacimiento)->format('d/m/Y') }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $poblador->comunidad->nombre ?? 'Sin comunidad' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $poblador->telefono ?? 'Sin teléfono' }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    Activo
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('pobladores.show', $poblador->id) }}"
                                       title="Ver información"
                                       class="bg-blue-100 text-blue-700 hover:bg-blue-200 p-2 rounded-lg">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pobladores.edit', $poblador->id) }}"
                                       title="Editar"
                                       class="bg-yellow-100 text-yellow-700 hover:bg-yellow-200 p-2 rounded-lg">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-12 text-gray-500">
                                <i class="fas fa-users text-5xl text-gray-300 mb-3"></i>

                                <p class="font-semibold text-lg">
                                    No hay pobladores registrados.
                                </p>

                                <p class="text-sm mt-1">
                                    Comienza agregando una nueva persona.
                                </p>

                                <a href="{{ route('pobladores.create') }}"
                                   class="inline-block mt-4 bg-blue-700 text-white px-5 py-2 rounded-xl">
                                    Registrar poblador
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINACIÓN -->
        <div class="p-5 border-t">
            {{ $pobladores->links() }}
        </div>

    </div>

</div>

@endsection

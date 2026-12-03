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
                    Administrar Familias
                </h1>

                <p class="text-blue-800">
                   crear y gestionar las familias del padron familiar
                </p>
            </div>
        </div>

        <a href="{{ route('familias.create') }}"
           class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl font-semibold">
            <i class="fas fa-plus mr-2"></i>
            Nueva familia
        </a>

    </div>
    <!-- MENSAJE DE ÉXITO -->

    <!-- MENSAJE DE ERRORES -->

    <!-- CONTADORES DE FAMILIAS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <!-- TOTAL GENERAL -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Total de Familias</p>
                    <p class="text-3xl font-bold text-blue-800">
                        {{ $totalFamilias }}
                    </p>
                </div>
                <i class="fas fa-users text-4xl text-blue-300"></i>
            </div>
        </div>

        <!-- SAN PABLO -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">San Pablo</p>
                    <p class="text-3xl font-bold text-green-700">
                        {{ $totalSanPablo }}
                    </p>
                </div>
                <i class="fas fa-house text-4xl text-green-300"></i>
            </div>
        </div>

        <!-- SAN PEDRO -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">San Pedro</p>
                    <p class="text-3xl font-bold text-orange-700">
                        {{ $totalSanPedro }}
                    </p>
                </div>
                <i class="fas fa-house text-4xl text-orange-300"></i>
            </div>
        </div>

        <!-- COCAPAMPA -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Cocapampa</p>
                    <p class="text-3xl font-bold text-purple-700">
                        {{ $totalCocapampa }}
                    </p>
                </div>
                <i class="fas fa-house text-4xl text-purple-300"></i>
            </div>
        </div>

    </div>
    <!-- lista de familias -->

<!-- LISTADO DE FAMILIAS -->
<div class="bg-white border border-gray-200 shadow-sm rounded-2xl overflow-hidden">

    <!-- ENCABEZADO -->
    <div class="flex flex-wrap justify-between items-center gap-3 bg-blue-800 p-4">

        <div class="flex items-center gap-3 text-white">
            <i class="fas fa-list text-2xl"></i>
            <h2 class="text-xl font-bold">
                Listado de Familias
            </h2>
        </div>
    </div>

    <!-- BUSCADOR Y FILTRO -->
    <div class="flex flex-col md:flex-row gap-3 p-4">

        <div class="flex-1 relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

            <input type="text"
                   placeholder="Buscar por apellidos..."
                   class="w-full border border-gray-300 rounded-xl pl-11 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <select class="border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option value="">Todas las comunidades</option>
            <option value="San Pablo">San Pablo</option>
            <option value="San Pedro">San Pedro</option>
            <option value="Cocapampa">Cocapampa</option>
        </select>

    </div>

    <!-- TABLA -->
    <div class="overflow-x-auto px-4 pb-4">

        <table class="w-full text-sm text-left">

            <thead class="bg-blue-800 text-white">
                <tr>
                    <th class="px-4 py-4 rounded-tl-lg">N°</th>
                    <th class="px-4 py-4">N° Familia</th>
                    <th class="px-4 py-4">Apellidos</th>
                    <th class="px-4 py-4">Comunidad</th>
                    <th class="px-4 py-4">Fecha de registro</th>
                    <th class="px-4 py-4 text-center rounded-tr-lg">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($familias as $familia)

                    <tr class="hover:bg-blue-50 transition">

                        <td class="px-4 py-4 font-semibold text-gray-700">
                            {{ $familias->firstItem() + $loop->index }}
                        </td>

                        <td class="px-4 py-4 font-semibold text-blue-800">
                            {{ $familia->numero_familia ?? 'Sin número' }}
                        </td>

                        <td class="px-4 py-4 font-semibold text-gray-800">
                            {{ $familia->apellidos }}
                        </td>

                        <td class="px-4 py-4">
                            <span class="px-3 py-1 rounded-lg bg-blue-100 text-blue-800 font-semibold text-xs">
                                {{ $familia->comunidad->nombre ?? 'Sin comunidad' }}
                            </span>
                        </td>

                        <td class="px-4 py-4 text-gray-600">
                            {{ $familia->created_at?->format('d/m/Y') ?? 'Sin fecha' }}
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex justify-center gap-2">

                                <!-- VER DETALLE -->
                                <a href="{{ route('familias.show', $familia->id) }}"
                                   class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-2 rounded-lg"
                                   title="Ver familia">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- EDITAR -->
                                <a href="{{ route('familias.edit', $familia->id) }}"
                                   class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-2 rounded-lg"
                                   title="Editar familia">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <!-- ELIMINAR -->
                                <form action="{{ route('familias.destroy', $familia->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Deseas eliminar esta familia?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 p-2 rounded-lg"
                                            title="Eliminar familia">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-12 text-gray-500">
                            <i class="fas fa-users text-5xl text-gray-300 mb-3"></i>

                            <p class="font-semibold">
                                No hay familias registradas.
                            </p>

                            <p class="text-sm mt-1">
                                Presiona Nueva Familia para comenzar.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- PAGINACIÓN -->
    <div class="flex flex-wrap justify-between items-center gap-3 px-5 py-4 border-t border-gray-200">

        <p class="text-sm text-gray-500">
            Mostrando {{ $familias->count() }} de {{ $familias->total() }} familias
        </p>

        {{ $familias->links() }}

    </div>

</div>


</div>

@endsection

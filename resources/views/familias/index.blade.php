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

</div>

@endsection

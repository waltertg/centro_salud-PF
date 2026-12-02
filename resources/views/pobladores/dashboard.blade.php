@extends('layouts.main')
@section('user_name')
@section('contenido')

<div class="p-2 space-y-4">

    <!-- ENCABEZADO: GESTION DE POBLADORES -->

    <div class="flex justify-between items-center w-full
                 pb-4 px-4">

        <!-- PARTE IZQUIERDA -->
        <div class="flex items-center gap-5">

            <i class="fas fa-users text-6xl text-blue-700"></i>

            <div class="flex flex-col gap-1">

                <span class="text-4xl font-bold text-blue-900">
                    Gestión de Pobladores
                </span>

                <span class="text-lg text-blue-800">
                    Administración del padrón familiar de las comunidades.
                </span>

            </div>

        </div>

        <!-- PARTE DERECHA: FECHA -->
        <div class="flex items-center gap-2 bg-blue-100
                    border border-blue-200 px-4 py-3 rounded-xl">

            <i class="fas fa-calendar-days text-2xl text-blue-600"></i>

            <span class="text-sm font-semibold text-blue-900">
                {{ date('d-m-y') }}
            </span>

        </div>

    </div>



    <!-- TARJETAS DE POBLADORES -->

    <div class=" md:grid-cols-2 gap-4">

        <!-- primera TARJETA: PERSONAS REGISTRADAS -->

        <div class="relative flex items-center w-full min-h-[50px]
                overflow-hidden rounded-xl border-2 border-indigo-300
                bg-gradient-to-r from-indigo-100 via-white to-blue-100
                px-4 py-4 shadow-sm">

            <!-- CONTENIDO SUPERIOR -->
            <div class="flex items-center gap-5">

                <!-- ICONO -->
                <div class="flex items-center justify-center
                            w-44 h-44 shrink-0 rounded-full
                            bg-teal-100 text-blue-600">

                    <i class="fas fa-users text-7xl"></i>

                </div>

                <!-- TEXTO -->
                <div class="flex-1 min-w-0">

                    <h2 class="text-2xl font-bold text-blue-900">
                        Personas Registradas
                    </h2>

                    <p class="text-lg text-blue-800 mt-3">
                        Registrar y consultar personas registradas en la base de datos.
                    </p>

                    <!-- BOTON -->
                    <div class="flex justify-stard mt-6">

                        <a href="{{ route('pobladores.index') }}"
                           class="inline-flex items-center gap-3
                                  bg-blue-600 hover:bg-blue-700
                                  text-white px-7 py-4 rounded-xl
                                  font-semibold text-lg transition">

                            <i class="fas fa-search text-2xl"></i>

                            Buscar Personas

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- segunda: ADMINISTRAR FAMILIAS -->


    <div class="relative flex items-center w-full min-h-[50px]
                overflow-hidden rounded-xl border-2 border-indigo-300
                bg-gradient-to-r from-indigo-100 via-white to-blue-100
                px-4 py-4 shadow-sm">


        <!-- CONTENIDO PRINCIPAL -->

        <div class="relative z-8 flex items-center gap-3
                    max-w-full sm:max-w-[85%]">

            <!-- ICONO DE CASA -->

            <div class="flex items-center justify-center
                        shrink-0 w-44 h-44 text-blue-600">

                <i class="fas fa-house-user text-6xl"></i>

            </div>


            <!-- TEXTO Y BOTON -->

            <div class="flex flex-col gap-2">

                <h2 class="text-3xl font-bold text-blue-900">
                    Administrar Familias
                </h2>

                <p class="text-lg text-blue-900">
                    Crear familias y agregar personas con sus respectivos parentescos.
                </p>

                <!-- BOTON -->

                <div class="flex justify-start mt-2">

                    <a href="{{ route('familias.index') }}"
                       class="inline-flex items-center gap-3
                              bg-blue-600 hover:bg-blue-700
                              text-white font-semibold text-lg
                              px-7 py-4 rounded-xl transition">

                        <i class="fas fa-user-plus text-2xl"></i>

                        Gestionar Familias

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

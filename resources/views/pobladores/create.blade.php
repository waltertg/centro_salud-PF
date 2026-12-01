@extends('layouts.main')
@section('user_name')

    <a href="{{ route('pobladores.index') }}"
       class="flex items-center gap-2 px-2 py-2 rounded-xl
              bg-red-600 hover:bg-red-700 text-white transition">

        <i class="fas fa-arrow-left"></i>
        Volver

    </a>

@endsection
@section('contenido')
    <div class="space-y-4">
        <!-- encabezado -->
        <div class="flex justify-between items-center w-full
                 pb-4 px-2 bg-blue-100 rounded-2xl">
            <!-- icono y titulo -->
            <div class="flex items-center gap-5">
                <i class="fas fa-users text-6xl text-blue-700"></i>

               <div class="flex flex-col gap-1">

                  <span class="text-4xl font-bold text-blue-900">
                    Registrar Poblador
                  </span>

                  <span class="text-lg text-blue-800">
                    Ingrese los datos de una persona que ya pertenece a nuestra comunidad.
                 </span>
              </div>
            </div>
            <!-- fecha -->
            <div class="flex items-center gap-2 bg-blue-100
                    border border-blue-200 px-4 py-3 rounded-xl">
                 <i class="fas fa-calendar-days text-2xl text-blue-600"></i>

                 <span class="text-sm font-semibold text-blue-900">
                     {{ date('d-m-y') }}
                 </span>
            </div>
        </div><!-- fin encabezado -->


        <!-- FORMULARIO DE REGISTRO -->
        <div class="bg-white border border-gray-200 shadow-md rounded-2xl p-6">

            <form action="{{ route('pobladores.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                    <!-- DNI -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">DNI</label>
                        <input type="text" name="dni" maxlength="15"
                            value="{{ old('dni') }}"
                            placeholder="Ingrese el DNI"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                        @error('dni')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nombres -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Nombres *</label>
                        <input type="text" name="nombres" required
                            value="{{ old('nombres') }}"
                            placeholder="Ingrese los nombres"
                            class="w-full border rounded-xl px-4 py-3">
                        @error('nombres')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Apellido paterno -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Apellido paterno *</label>
                        <input type="text" name="apellido_paterno" required
                            value="{{ old('apellido_paterno') }}"
                            placeholder="Apellido paterno"
                            class="w-full border rounded-xl px-4 py-3">
                        @error('apellido_paterno')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Apellido materno -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Apellido materno *</label>
                        <input type="text" name="apellido_materno" required
                            value="{{ old('apellido_materno') }}"
                            placeholder="Apellido materno"
                            class="w-full border rounded-xl px-4 py-3">
                        @error('apellido_materno')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fecha de nacimiento -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Fecha de nacimiento *</label>
                        <input type="date" name="fecha_de_nacimiento" required
                            max="{{ date('Y-m-d') }}"
                            value="{{ old('fecha_de_nacimiento') }}"
                            class="w-full border rounded-xl px-4 py-3">
                        @error('fecha_de_nacimiento')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sexo -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Sexo *</label>
                        <select name="sexo" required
                            class="w-full border rounded-xl px-4 py-3">
                            <option value="">Seleccione el sexo</option>
                            <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino</option>
                        </select>
                        @error('sexo')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Comunidad -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Comunidad *</label>
                        <select name="id_comunidad" required
                            class="w-full border rounded-xl px-4 py-3">
                            <option value="">Seleccione una comunidad</option>

                            @foreach($comunidades as $comunidad)
                                <option value="{{ $comunidad->id }}"
                                    {{ old('id_comunidad') == $comunidad->id ? 'selected' : '' }}>
                                    {{ $comunidad->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_comunidad')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Teléfono -->
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Teléfono</label>
                        <input type="text" name="telefono" maxlength="20"
                            value="{{ old('telefono') }}"
                            placeholder="Número de teléfono"
                            class="w-full border rounded-xl px-4 py-3">
                        @error('telefono')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Dirección -->
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="block font-semibold text-gray-700 mb-2">Dirección</label>
                        <input type="text" name="direccion" maxlength="200"
                            value="{{ old('direccion') }}"
                            placeholder="Ingrese la dirección del poblador"
                            class="w-full border rounded-xl px-4 py-3">
                        @error('direccion')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- BOTONES -->
                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('pobladores.create') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-xl font-semibold">
                        <i class="fas fa-eraser mr-2"></i>
                        Limpiar
                    </a>

                    <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl font-semibold">
                        <i class="fas fa-save mr-2"></i>
                        Guardar Poblador
                    </button>

                </div>

            </form>
        </div>


    </div>
@endsection

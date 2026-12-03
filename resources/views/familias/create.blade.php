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
<div>
    aca se creara la familia
</div>
@endsection

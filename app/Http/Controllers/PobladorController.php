<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pobladore;
use App\Models\Comunidade;
use Illuminate\Validation\Rule;


class PobladorController extends Controller
{
    // Mostar personas registradas
    public function index()
    {
        $pobladores = Pobladore::with('comunidad')
         ->where('estado','activo')
         ->orderBy('apellido_paterno')
         ->paginate(10);

        return view('pobladores.index', compact('pobladores'));
    }

    // Mostrar formulario de registro de pobladores
    public function create()
    {
        $comunidades = Comunidade::orderBy('nombre')->get();

        return view('pobladores.create', compact('comunidades'));
    }


     // Guardar pobladores en la base de datos

    public function store(Request $request)
    {
        $datos = $request->validate([
            'dni' => 'required|digits:8|unique:pobladores,dni',
            'nombres' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'fecha_de_nacimiento' => 'required|date',
            'sexo' => 'required|in:M,F',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'id_comunidad' => 'required|exists:comunidades,id',
        ]);
         $datos['estado'] = 'activo';

        Pobladore::create($datos);

        return redirect()
            ->route('pobladores.index')
            ->with('success', 'Poblador registrado correctamente.');
    }



    // mostrar informacion de un poblador
    public function show(string $id)
    {
    $poblador = Pobladore::with('comunidad')->findOrFail($id);

    return view('pobladores.show', compact('poblador'));
    }

    // editar pobladores

    public function edit(string $id)
     {
    $poblador = Pobladore::findOrFail($id);

    $comunidades = Comunidade::orderBy('nombre')->get();

    return view('pobladores.edit', compact('poblador', 'comunidades'));
    }

    //actualizar poblador

    public function update(Request $request, string $id)
    {
        $poblador = Pobladore::findOrFail($id);

        $datos = $request->validate([
            'dni' => [
                'nullable',
                'string',
                'max:15',
                Rule::unique('pobladores', 'dni')->ignore($poblador->id),
            ],

            'nombres' => ['required', 'string', 'max:120'],
            'apellido_paterno' => ['required', 'string', 'max:80'],
            'apellido_materno' => ['required', 'string', 'max:80'],
            'fecha_de_nacimiento' => ['required', 'date'],
            'sexo' => ['required', Rule::in(['M', 'F'])],
            'direccion' => ['nullable', 'string', 'max:200'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'id_comunidad' => ['nullable', 'exists:comunidades,id'],
            'estado' => ['required', Rule::in(['activo', 'fallecido'])],
        ]);

        $poblador->update($datos);

        return redirect()
            ->route('pobladores.index')
            ->with('success', 'Datos del poblador actualizados correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

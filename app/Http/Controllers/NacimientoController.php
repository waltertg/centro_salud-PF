<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nacimiento;

// ia
use Illuminate\Support\Facades\DB;
use App\Models\Pobladore;
use App\Models\Familia;

class NacimientoController extends Controller
{
    public function index()
    {
        $nacimientos = Nacimiento::with(['poblador', 'madre', 'padre', 'familia'])->get();
        return view('nacimientos.index', compact('nacimientos'));
    }

    public function create()
    {
        $pobladores = Pobladore::where('estado', 'activo')->get();
        $familias = Familia::get();
        return view('nacimientos.create', compact('pobladores', 'familias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombres' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'fecha_nacimiento' => 'required|date',
            'hora_nacimiento' => 'nullable',
            'sexo' => 'required|in:M,F',
            'id_familia' => 'nullable',
            'tipo_madre' => 'required|in:poblador,externo',
            'id_madre' => 'nullable|required_if:tipo_madre,poblador',
            'madre_dni' => 'nullable',
            'madre_nombre_completo' => 'nullable|required_if:tipo_madre,externo',
            'tipo_padre' => 'required|in:poblador,externo',
            'id_padre' => 'nullable',
            'padre_dni' => 'nullable',
            'padre_nombre_completo' => 'nullable',
            'tipo_parto' => 'nullable',
            'lugar_nacimiento' => 'nullable',
            'observaciones' => 'nullable'
        ]);

        try {
            DB::transaction(function () use ($request, $data) {
                $bebe = Pobladore::create([
                    'nombres' => $data['nombres'],
                    'apellido_paterno' => $data['apellido_paterno'],
                    'apellido_materno' => $data['apellido_materno'],
                    'fecha_de_nacimiento' => $data['fecha_nacimiento'],
                    'sexo' => $data['sexo'],
                    'estado' => 'activo'
                ]);

                Nacimiento::create([
                    'id_poblador' => $bebe->id,
                    'id_familia' => $data['id_familia'] ?? null,
                    'id_madre' => $data['tipo_madre'] === 'poblador' ? ($data['id_madre'] ?? null) : null,
                    'madre_dni' => $data['tipo_madre'] === 'externo' ? ($data['madre_dni'] ?? null) : null,
                    'madre_nombre_completo' => $data['tipo_madre'] === 'externo' ? ($data['madre_nombre_completo'] ?? null) : null,
                    'id_padre' => $data['tipo_padre'] === 'poblador' ? ($data['id_padre'] ?? null) : null,
                    'padre_dni' => $data['tipo_padre'] === 'externo' ? ($data['padre_dni'] ?? null) : null,
                    'padre_nombre_completo' => $data['tipo_padre'] === 'externo' ? ($data['padre_nombre_completo'] ?? null) : null,
                    'fecha_nacimiento' => $data['fecha_nacimiento'],
                    'hora_nacimiento' => $data['hora_nacimiento'] ?? null,
                    'sexo' => $data['sexo'],
                    'tipo_parto' => $data['tipo_parto'] ?? null,
                    'lugar_nacimiento' => $data['lugar_nacimiento'] ?? null,
                    'observaciones' => $data['observaciones'] ?? null
                ]);

                if (!empty($data['id_familia'])) {
                    $bebe->familias()->syncWithoutDetaching([
                        $data['id_familia'] => ['parentesco' => 'Hijo(a)']
                    ]);
                }
            });

            return redirect()->route('nacimientos.index')->with('correcto', 'Nacimiento registrado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('nacimientos.index')->with('error', 'Error al registrar el nacimiento');
        }
    }

    public function edit($id)
    {
        $nacimiento = Nacimiento::find($id);
        $pobladores = Pobladore::where('estado', 'activo')->get();
        $familias = Familia::get();
        return view('nacimientos.edit', compact('nacimiento', 'pobladores', 'familias'));
    }

    public function update(Request $request, $id)
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $nacimiento = Nacimiento::find($id);
                $nacimiento->id_familia = $request->id_familia;
                $nacimiento->id_madre = $request->tipo_madre === 'poblador' ? $request->id_madre : null;
                $nacimiento->madre_dni = $request->tipo_madre === 'externo' ? $request->madre_dni : null;
                $nacimiento->madre_nombre_completo = $request->tipo_madre === 'externo' ? $request->madre_nombre_completo : null;
                $nacimiento->id_padre = $request->tipo_padre === 'poblador' ? $request->id_padre : null;
                $nacimiento->padre_dni = $request->tipo_padre === 'externo' ? $request->padre_dni : null;
                $nacimiento->padre_nombre_completo = $request->tipo_padre === 'externo' ? $request->padre_nombre_completo : null;
                $nacimiento->fecha_nacimiento = $request->fecha_nacimiento;
                $nacimiento->hora_nacimiento = $request->hora_nacimiento;
                $nacimiento->sexo = $request->sexo;
                $nacimiento->tipo_parto = $request->tipo_parto;
                $nacimiento->lugar_nacimiento = $request->lugar_nacimiento;
                $nacimiento->observaciones = $request->observaciones;
                $nacimiento->save();

                if ($nacimiento->poblador) {
                    $nacimiento->poblador->nombres = $request->nombres;
                    $nacimiento->poblador->apellido_paterno = $request->apellido_paterno;
                    $nacimiento->poblador->apellido_materno = $request->apellido_materno;
                    $nacimiento->poblador->fecha_de_nacimiento = $request->fecha_nacimiento;
                    $nacimiento->poblador->sexo = $request->sexo;
                    $nacimiento->poblador->save();
                }
            });

            return redirect()->route('nacimientos.index')->with('correcto', 'Nacimiento actualizado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('nacimientos.index')->with('error', 'Error al actualizar el nacimiento');
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $nacimiento = Nacimiento::find($id);
                $bebe = $nacimiento?->poblador;

                if ($nacimiento) {
                    $nacimiento->delete();
                }

                if ($bebe) {
                    $bebe->familias()->detach();
                    $bebe->delete();
                }
            });

            return redirect()->route('nacimientos.index')->with('correcto', 'Nacimiento eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('nacimientos.index')->with('error', 'Error al eliminar el nacimiento');
        }
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\Familia;
use Illuminate\Http\Request;

class FamiliaController extends Controller
{
    //Muestra una lista de familias

    public function index()
    {
        // Obtener familias
        $familias = Familia::with('comunidad')
            ->orderBy('apellidos')
            ->paginate(10);

        // Total general
        $totalFamilias = Familia::count();

        // Total San Pablo
        $totalSanPablo = Familia::whereHas('comunidad', function ($query) {
            $query->where('nombre', 'San Pablo');
        })->count();

        // Total San Pedro
        $totalSanPedro = Familia::whereHas('comunidad', function ($query) {
            $query->where('nombre', 'San Pedro');
        })->count();

        // Total Cocapampa
        $totalCocapampa = Familia::whereHas('comunidad', function ($query) {
            $query->where('nombre', 'Cocapampa');
        })->count();

        return view('familias.index', compact(
            'familias',
            'totalFamilias',
            'totalSanPablo',
            'totalSanPedro',
            'totalCocapampa'
        ));
    }

    //Show the form for creating a new resource.

    public function create()
    {
        //
    }

    //Store a newly created resource in storage.

    public function store(Request $request)
    {
        //
    }

    //Display the specified resource.

    public function show(string $id)
    {
        //
    }

    //Show the form for editing the specified resource.

    public function edit(string $id)
    {
        //
    }

    //Update the specified resource in storage.

    public function update(Request $request, string $id)
    {
        //
    }

    //Remove the specified resource from storage.

    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Asesor;
use Illuminate\Http\Request;

class AsesorController extends Controller
{
    // 🧭 Mostrar lista de asesores con búsqueda
    public function index(Request $request)
    {
        $search = $request->search;

        $asesores = Asesor::where('name', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->paginate(10);

        return view('asesores.index', compact('asesores', 'search'));
    }

    public function create()
    {
        return view('asesores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'apepat' => 'required',
            'apemat' => 'required',
            'edad' => 'required|integer',
            'email' => 'required|email'
        ]);

        Asesor::create($request->all());

        return redirect()->route('asesores.index')->with('success', 'Asesor creado correctamente.');
    }

    public function edit($id)
    {
        $asesor = Asesor::findOrFail($id);
        return view('asesores.edit', compact('asesores'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'apepat' => 'required',
            'apemat' => 'required',
            'edad' => 'required|integer',
            'email' => 'required|email'
        ]);

        $asesor = Asesor::findOrFail($id);
        $asesor->update($request->all());

        return redirect()->route('asesores.index')->with('success', 'Asesor actualizado.');
    }

    public function destroy($id)
    {
        $asesor = Asesor::findOrFail($id);
        $asesor->delete();

        return redirect()->route('asesores.index')->with('success', 'Asesor eliminado.');
    }
}
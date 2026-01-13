<?php

namespace App\Http\Controllers;

use App\Models\Asesor;
use App\Models\Role;
use Illuminate\Http\Request;

class AsesorController extends Controller
{
    // 🧭 Listado con búsqueda
    public function index(Request $request)
    {
        $search = $request->search;

        $asesores = Asesor::with('role')
            ->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%$search%")
                      ->orWhere('email', 'LIKE', "%$search%");
            })
            ->paginate(10);

        return view('asesores.index', compact('asesores', 'search'));
    }

    // ➕ Crear asesor
    public function create()
    {
        $roles = Role::all();
        return view('asesores.create', compact('roles'));
    }

    // 💾 Guardar asesor
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'apepat'  => 'required|string|max:255',
            'apemat'  => 'required|string|max:255',
            'edad'    => 'required|integer|min:18',
            'email'   => 'required|email|unique:asesores,email',
            'role_id' => 'required|exists:roles,id',
        ]);

        Asesor::create($request->all());

        return redirect()->route('asesores.index')
            ->with('success', 'Asesor creado correctamente.');
    }

    // ✏️ Editar asesor
    public function edit($id)
    {
        $asesor = Asesor::findOrFail($id);
        $roles = Role::all();

        return view('asesores.edit', compact('asesor', 'roles'));
    }

    // 🔄 Actualizar asesor
    public function update(Request $request, $id)
    {
        $asesor = Asesor::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'apepat'  => 'required|string|max:255',
            'apemat'  => 'required|string|max:255',
            'edad'    => 'required|integer|min:18',
            'email'   => 'required|email|unique:asesores,email,' . $asesor->id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $asesor->update($request->all());

        return redirect()->route('asesores.index')
            ->with('success', 'Asesor actualizado correctamente.');
    }

    // 🗑️ Eliminar asesor
    public function destroy($id)
    {
        $asesor = Asesor::findOrFail($id);
        $asesor->delete();

        return redirect()->route('asesores.index')
            ->with('success', 'Asesor eliminado correctamente.');
    }
}

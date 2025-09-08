<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
    {
        return response()->json(Classe::with('cohorte','formateur','apprenants')->get(), 200);
    }

    public function show($id)
    {
        return response()->json(Classe::with('cohorte','formateur','apprenants')->findOrFail($id), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'cohorte_id' => 'required|exists:cohortes,id',
            'formateur_id' => 'nullable|exists:users,id',
            'apprenants' => 'array'
        ]);

        $classe = Classe::create($validated);

        if (!empty($validated['apprenants'])) {
            $classe->apprenants()->attach($validated['apprenants']);
        }

        return response()->json($classe->load('cohorte','formateur','apprenants'), 201);
    }

    public function update(Request $request, $id)
    {
        $classe = Classe::findOrFail($id);

        $validated = $request->validate([
            'name' => 'string',
            'cohorte_id' => 'exists:cohortes,id',
            'formateur_id' => 'nullable|exists:users,id',
            'apprenants' => 'array'
        ]);

        $classe->update($validated);

        if (isset($validated['apprenants'])) {
            $classe->apprenants()->sync($validated['apprenants']);
        }

        return response()->json($classe->load('cohorte','formateur','apprenants'), 200);
    }

    public function destroy($id)
    {
        $classe = Classe::findOrFail($id);
        $classe->delete();
        return response()->json(['message' => 'Classe supprimée'], 200);
    }
}

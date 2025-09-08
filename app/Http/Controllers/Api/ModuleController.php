<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        // Tous les rôles peuvent lire
        return response()->json(Module::with('formateur','briefs')->get(), 200);
    }

    public function show(Request $request, $id)
    {
        return response()->json(Module::with('formateur','briefs')->findOrFail($id), 200);
    }

    public function store(Request $request)
    {
        // Seuls Admin, Responsable, Formateur peuvent créer
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'duration' => 'nullable|string',
            'formateur_id' => 'required|exists:users,id'
        ]);

        $module = Module::create($validated);
        return response()->json($module->load('formateur','briefs'), 201);
    }

    public function update(Request $request, $id)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'title' => 'string',
            'description' => 'nullable|string',
            'duration' => 'nullable|string',
            'formateur_id' => 'exists:users,id'
        ]);

        $module->update($validated);
        return response()->json($module->load('formateur','briefs'), 200);
    }

    public function destroy(Request $request, $id)
    {
        // Seuls Admin & Responsable peuvent supprimer
        if (!in_array($request->user()->role->name, ['admin','responsable'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        Module::findOrFail($id)->delete();
        return response()->json(['message' => 'Module supprimé'], 200);
    }
}

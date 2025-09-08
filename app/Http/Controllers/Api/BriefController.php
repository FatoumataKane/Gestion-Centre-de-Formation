<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use Illuminate\Http\Request;

class BriefController extends Controller
{
    public function index()
    {
        return response()->json(Brief::with('module')->get(), 200);
    }

    public function show($id)
    {
        return response()->json(Brief::with('module')->findOrFail($id), 200);
    }

    public function store(Request $request)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'module_id' => 'required|exists:modules,id'
        ]);

        $brief = Brief::create($validated);
        return response()->json($brief->load('module'), 201);
    }

    public function update(Request $request, $id)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $brief = Brief::findOrFail($id);

        $validated = $request->validate([
            'title' => 'string',
            'description' => 'nullable|string',
            'deadline' => 'date',
            'module_id' => 'exists:modules,id'
        ]);

        $brief->update($validated);
        return response()->json($brief->load('module'), 200);
    }

    public function destroy(Request $request, $id)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        Brief::findOrFail($id)->delete();
        return response()->json(['message' => 'Brief supprimé'], 200);
    }
}

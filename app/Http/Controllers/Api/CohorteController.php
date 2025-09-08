<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cohorte;
use Illuminate\Http\Request;

class CohorteController extends Controller
{
    public function index()
    {
        return response()->json(Cohorte::with('responsable','classes')->get(), 200);
    }

    public function show($id)
    {
        return response()->json(Cohorte::with('responsable','classes')->findOrFail($id), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'period' => 'required|string',
            'description' => 'nullable|string',
            'responsable_id' => 'required|exists:users,id'
        ]);

        $cohorte = Cohorte::create($validated);
        return response()->json($cohorte->load('responsable','classes'), 201);
    }

    public function update(Request $request, $id)
    {
        $cohorte = Cohorte::findOrFail($id);

        $validated = $request->validate([
            'name' => 'string',
            'period' => 'string',
            'description' => 'nullable|string',
            'responsable_id' => 'exists:users,id'
        ]);

        $cohorte->update($validated);
        return response()->json($cohorte->load('responsable','classes'), 200);
    }

    public function destroy($id)
    {
        $cohorte = Cohorte::findOrFail($id);
        $cohorte->delete();
        return response()->json(['message' => 'Cohorte supprimée'], 200);
    }
}


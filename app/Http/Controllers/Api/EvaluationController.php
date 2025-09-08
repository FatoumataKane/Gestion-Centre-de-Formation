<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    //  Lister toutes les évaluations (Admin, Responsable, Formateur)
    public function index(Request $request)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        return response()->json(Evaluation::with('apprenant','module')->get(), 200);
    }

    // Voir une évaluation spécifique
    public function show($id)
    {
        return response()->json(Evaluation::with('apprenant','module')->findOrFail($id), 200);
    }

    //  Créer une évaluation (Formateur / Responsable / Admin)
    public function store(Request $request)
{
    $role = $request->user()->role->name;

    if (!in_array($role, ['admin','responsable','formateur','apprenant'])) {
        return response()->json(['error' => 'Accès non autorisé'], 403);
    }

    // Si l’utilisateur est un apprenant → il ne fait qu’une auto-évaluation
    if ($role === 'apprenant') {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'note' => 'nullable|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
            'badge' => 'nullable|string'
        ]);

        $validated['apprenant_id'] = $request->user()->id;
        $validated['type'] = 'auto_evaluation';
    } else {
        // Pour admin/responsable/formateur
        $validated = $request->validate([
            'apprenant_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            'note' => 'nullable|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
            'type' => 'in:evaluation,auto_evaluation',
            'badge' => 'nullable|string'
        ]);
    }

    $evaluation = Evaluation::create($validated);

    return response()->json($evaluation->load('apprenant','module'), 201);
}


    //  Modifier une évaluation (Formateur / Responsable / Admin)
    public function update(Request $request, $id)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $evaluation = Evaluation::findOrFail($id);

        $validated = $request->validate([
            'note' => 'nullable|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
            'badge' => 'nullable|string'
        ]);

        $evaluation->update($validated);

        return response()->json($evaluation->load('apprenant','module'), 200);
    }

    // Supprimer une évaluation (Admin seulement)
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role->name !== 'admin') {
            return response()->json(['error' => 'Seul un admin peut supprimer une évaluation'], 403);
        }

        Evaluation::findOrFail($id)->delete();

        return response()->json(['message' => 'Évaluation supprimée'], 200);
    }
}

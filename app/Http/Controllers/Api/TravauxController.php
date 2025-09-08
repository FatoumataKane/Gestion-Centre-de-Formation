<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Travaux; // ⚡ utilise bien Travaux
use Illuminate\Http\Request;

class TravauxController extends Controller
{
    // 🔹 Lister tous les travaux (admin, responsable, formateur)
    public function index(Request $request)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        return response()->json(Travaux::with('brief','apprenant')->get(), 200);
    }

    // 🔹 Apprenant : soumettre un travail
    public function store(Request $request)
    {
        if ($request->user()->role->name !== 'apprenant') {
            return response()->json(['error' => 'Seuls les apprenants peuvent soumettre des travaux'], 403);
        }

        $validated = $request->validate([
            'brief_id' => 'required|exists:briefs,id',
            'fichier' => 'nullable|file|max:2048',
            'lien' => 'nullable|url'
        ]);

        $data = [
            'brief_id' => $validated['brief_id'],
            'apprenant_id' => $request->user()->id,
            'lien' => $validated['lien'] ?? null
        ];

        // Upload fichier si fourni
        if ($request->hasFile('fichier')) {
            $data['fichier'] = $request->file('fichier')->store('travaux', 'public');
        }

        $travail = Travaux::create($data);

        return response()->json($travail->load('brief','apprenant'), 201);
    }

    // 🔹 Formateur/Responsable/Admin : corriger un travail
    public function update(Request $request, $id)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $travail = Travaux::findOrFail($id);

        $validated = $request->validate([
            'statut' => 'in:soumis,corrigé,en attente',
            'commentaire' => 'nullable|string',
            'note' => 'nullable|integer|min:0|max:20'
        ]);

        $travail->update($validated);

        return response()->json($travail->load('brief','apprenant'), 200);
    }

    // 🔹 Supprimer un travail (admin seulement)
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role->name !== 'admin') {
            return response()->json(['error' => 'Seul un admin peut supprimer un travail'], 403);
        }

        Travaux::findOrFail($id)->delete();

        return response()->json(['message' => 'Travail supprimé'], 200);
    }
}

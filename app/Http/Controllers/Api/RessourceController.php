<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ressource;
use Illuminate\Http\Request;

class RessourceController extends Controller
{
    // Lister toutes les ressources
    public function index()
    {
        return response()->json(Ressource::with('module','auteur')->get(), 200);
    }

    // voir une ressource
    public function show($id)
    {
        return response()->json(Ressource::with('module','auteur')->findOrFail($id), 200);
    }

    // Ajouter une ressource (Admin/Responsable/Formateur)
    public function store(Request $request)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $validated = $request->validate([
            'titre' => 'required|string',
            'description' => 'nullable|string',
            'type' => 'required|in:document,video,lien,autre',
            'fichier' => 'nullable|file|max:5120',
            'lien' => 'nullable|url',
            'module_id' => 'nullable|exists:modules,id'
        ]);

        $data = $validated;
        $data['ajoute_par'] = $request->user()->id;

        if ($request->hasFile('fichier')) {
            $data['fichier'] = $request->file('fichier')->store('ressources', 'public');
        }

        $ressource = Ressource::create($data);

        return response()->json($ressource->load('module','auteur'), 201);
    }

    //  Modifier une ressource (Admin/Responsable/Formateur)
    public function update(Request $request, $id)
    {
        if (!in_array($request->user()->role->name, ['admin','responsable','formateur'])) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $ressource = Ressource::findOrFail($id);

        $validated = $request->validate([
            'titre' => 'string',
            'description' => 'nullable|string',
            'type' => 'in:document,video,lien,autre',
            'fichier' => 'nullable|file|max:5120',
            'lien' => 'nullable|url',
            'module_id' => 'nullable|exists:modules,id'
        ]);

        if ($request->hasFile('fichier')) {
            $validated['fichier'] = $request->file('fichier')->store('ressources', 'public');
        }

        $ressource->update($validated);

        return response()->json($ressource->load('module','auteur'), 200);
    }

    // Supprimer une ressource (Admin uniquement)
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role->name !== 'admin') {
            return response()->json(['error' => 'Seul un admin peut supprimer une ressource'], 403);
        }

        Ressource::findOrFail($id)->delete();

        return response()->json(['message' => 'Ressource supprimée'], 200);
    }
}

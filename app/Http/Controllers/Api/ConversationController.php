<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
class ConversationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
        $request->user()->conversations()->with('users')->get()
    );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'titre' => 'nullable|string',
        'is_group' => 'boolean',
        'user_id' => 'nullable|exists:users,id',   // un seul utilisateur
        'user_ids' => 'nullable|array',           // plusieurs utilisateurs
        'user_ids.*' => 'exists:users,id'         // chaque id doit exister
    ]);

    $conversation = Conversation::create([
        'titre' => $validated['titre'] ?? null,
        'is_group' => $validated['is_group'] ?? false,
    ]);

    // Toujours ajouter l’utilisateur connecté
    $participants = [$request->user()->id];

    // Ajouter user_id (privé)
    if (!empty($validated['user_id'])) {
        $participants[] = $validated['user_id'];
    }

    // Ajouter user_ids (groupe)
    if (!empty($validated['user_ids'])) {
        $participants = array_merge($participants, $validated['user_ids']);
    }

    // Supprimer les doublons
    $participants = array_unique($participants);

    $conversation->users()->attach($participants);

    return response()->json($conversation->load('users'), 201);
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\Notification;

class MessageController extends Controller
{
    /**
     * Lister les messages d’une conversation
     */
    public function index($conversationId)
    {
        return response()->json(
            Message::where('conversation_id', $conversationId)
                   ->with('sender')
                   ->get()
        );
    }

    /**
     * Envoyer un message dans une conversation
     */
    public function store(Request $request, $conversationId)
    {
        // Debug provisoire pour voir ce que Laravel reçoit
        // return response()->json($request->all());

        $validated = $request->validate([
            'contenu' => 'required|string'
        ]);

        $message = Message::create([
            'conversation_id' => $conversationId,
            'sender_id' => $request->user()->id,
            'contenu' => $validated['contenu']
        ]);

        // Notifications pour les autres participants
        $conversation = Conversation::findOrFail($conversationId);
        foreach ($conversation->users as $user) {
            if ($user->id !== $request->user()->id) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'message',
                    'contenu' => "Nouveau message de ".$request->user()->name
                ]);
            }
        }

        return response()->json($message->load('sender'), 201);
    }
}

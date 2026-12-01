<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function __construct(private readonly ChatbotService $chatbotService) {}

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:120'],
        ]);

        $sessionId = $validated['session_id'] ?? (string) str()->uuid();

        $reply = $this->chatbotService->reply(
            message: $validated['message'],
            sessionId: $sessionId,
        );

        return response()->json([
            'session_id' => $sessionId,
            'reply' => $reply['text'],
            'intent' => $reply['intent'] ?? null,
        ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        // Trate aqui chamadas externas (ex.: webhook do Dialogflow)
        return response()->json([
            'fulfillmentText' => 'Recebido no Laravel com sucesso.',
        ]);
    }
}
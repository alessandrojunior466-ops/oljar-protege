<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotApiController extends Controller
{
    public function __construct(private readonly ChatbotService $chatbotService) {}

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:120'],
        ]);

        $sessionId = $validated['session_id'] ?? (string) str()->uuid();

        $result = $this->chatbotService->handleMessage(
            message: $validated['message'],
            sessionId: $sessionId,
        );

        return response()->json([
            'ok' => true,
            'session_id' => $sessionId,
            'reply' => $result['reply'],
            'intent' => $result['intent'] ?? null,
        ]);
    }

    public function history(string $sessionId): JsonResponse
    {
        return response()->json([
            'session_id' => $sessionId,
            'messages' => $this->chatbotService->getHistory($sessionId),
        ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        $reply = $this->chatbotService->handleWebhook($request->all());

        return response()->json([
            'fulfillmentText' => $reply,
        ]);
    }
}
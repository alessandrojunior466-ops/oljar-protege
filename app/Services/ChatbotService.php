<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatbotService
{
    public function handleMessage(string $message, string $sessionId): array
    {
        $reply = $this->generateReply($message, $sessionId);

        $history = $this->getHistory($sessionId);
        $history[] = [
            'sender' => 'user',
            'text' => $message,
            'sent_at' => now()->toIso8601String(),
        ];
        $history[] = [
            'sender' => 'bot',
            'text' => $reply['text'],
            'intent' => $reply['intent'],
            'sent_at' => now()->toIso8601String(),
        ];

        Cache::put("chatbot_history:{$sessionId}", $history, now()->addHours(24));

        return [
            'reply' => $reply['text'],
            'intent' => $reply['intent'],
        ];
    }

    public function getHistory(string $sessionId): array
    {
        return Cache::get("chatbot_history:{$sessionId}", []);
    }

    public function handleWebhook(array $payload): string
    {
        $intent = data_get($payload, 'queryResult.intent.displayName', 'webhook');

        return "Webhook recebido no Laravel (intent: {$intent}).";
    }

    private function generateReply(string $message, string $sessionId): array
    {
        $projectId = config('services.dialogflow.project_id');
        $languageCode = config('services.dialogflow.language_code', 'pt-BR');
        $credentialsPath = $this->resolveCredentialsPath(config('services.dialogflow.credentials'));

        if ($projectId && $credentialsPath && is_file($credentialsPath)) {
            try {
                $accessToken = $this->getGoogleAccessToken($credentialsPath);

                // Sanitiza sessionId para conter apenas caracteres aceitos pelo Dialogflow
                $safeSession = preg_replace('/[^a-zA-Z0-9_-]/', '_', $sessionId) ?: 'default-session';

                $url = "https://dialogflow.googleapis.com/v2/projects/{$projectId}/agent/sessions/{$safeSession}:detectIntent";

                $response = Http::timeout(15)
                    ->withToken($accessToken)
                    ->post($url, [
                        'queryInput' => [
                            'text' => [
                                'text' => $message,
                                'languageCode' => $languageCode,
                            ],
                        ],
                    ]);

                if ($response->successful()) {
                    $queryResult = $response->json('queryResult', []);
                    $fulfillmentText = data_get($queryResult, 'fulfillmentText');
                    $intentName = data_get($queryResult, 'intent.displayName', 'dialogflow');

                    return [
                        'text' => $fulfillmentText ?: 'O Dialogflow respondeu sem texto configurado para essa intent.',
                        'intent' => $intentName,
                    ];
                }

                Log::warning('Falha na resposta do Dialogflow', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } catch (Throwable $e) {
                Log::error('Erro ao conectar ao Dialogflow no ChatbotService', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Fallback local caso ainda não tenha preenchido project_id ou o arquivo JSON
        $normalized = mb_strtolower(trim($message));

        if (str_contains($normalized, 'oi') || str_contains($normalized, 'olá') || str_contains($normalized, 'ola')) {
            return [
                'text' => 'Olá! Como posso ajudar você hoje?',
                'intent' => 'saudacao',
            ];
        }

        if (str_contains($normalized, 'ajuda') || str_contains($normalized, 'suporte')) {
            return [
                'text' => 'Posso responder dúvidas gerais e encaminhar solicitações. O que você precisa?',
                'intent' => 'ajuda',
            ];
        }

        return [
            'text' => "Recebi sua mensagem: \"{$message}\". (Modo local ativo; configure DIALOGFLOW_PROJECT_ID e o JSON para usar o Dialogflow.)",
            'intent' => 'fallback.local',
        ];
    }

    private function resolveCredentialsPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        // Se já for caminho absoluto (ex.: C:\... ou /...)
        if (preg_match('/^([a-zA-Z]:\\\\|\/)/', $path)) {
            return $path;
        }

        return base_path($path);
    }

    private function getGoogleAccessToken(string $credentialsPath): string
    {
        $cacheKey = 'dialogflow_google_access_token_' . md5($credentialsPath);

        return Cache::remember($cacheKey, now()->addMinutes(50), function () use ($credentialsPath) {
            $json = json_decode((string) file_get_contents($credentialsPath), true, 512, JSON_THROW_ON_ERROR);

            $clientEmail = $json['client_email'] ?? null;
            $privateKey = $json['private_key'] ?? null;
            $tokenUri = $json['token_uri'] ?? 'https://oauth2.googleapis.com/token';

            if (! $clientEmail || ! $privateKey) {
                throw new \RuntimeException('JSON de credenciais inválido: faltam client_email ou private_key.');
            }

            $now = time();
            $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
            $claimSet = $this->base64UrlEncode(json_encode([
                'iss' => $clientEmail,
                'scope' => 'https://www.googleapis.com/auth/cloud-platform',
                'aud' => $tokenUri,
                'iat' => $now,
                'exp' => $now + 3600,
            ], JSON_THROW_ON_ERROR));

            $signingInput = "{$header}.{$claimSet}";
            $signature = '';
            $signed = openssl_sign($signingInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);

            if (! $signed) {
                throw new \RuntimeException('Não foi possível assinar o JWT com a chave privada do JSON.');
            }

            $jwt = "{$signingInput}." . $this->base64UrlEncode($signature);

            $tokenResponse = Http::asForm()->timeout(15)->post($tokenUri, [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

            if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
                throw new \RuntimeException('Falha ao obter access_token do Google: ' . $tokenResponse->body());
            }

            return (string) $tokenResponse->json('access_token');
        });
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
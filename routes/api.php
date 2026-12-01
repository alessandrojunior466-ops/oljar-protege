<?php

use App\Http\Controllers\Api\BlogApiController;
use App\Http\Controllers\Api\ChatbotApiController;
use App\Http\Controllers\Api\VideosApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rota de Usuário
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rotas da API de Blog (Públicas para leitura)
Route::get('/blog', [BlogApiController::class, 'index']);
Route::get('/blog/{id}', [BlogApiController::class, 'show']);

// Rotas da API de Vídeos (Públicas para leitura)
Route::get('/videos', [VideosApiController::class, 'index']);
Route::get('/videos/{id}', [VideosApiController::class, 'show']);

// Rotas Protegidas com Sanctum para escrita (Blog e Vídeos)
Route::middleware('auth:sanctum')->group(function () {
    // Blog
    Route::post('/blog', [BlogApiController::class, 'store']);
    Route::put('/blog/{id}', [BlogApiController::class, 'update']);
    Route::delete('/blog/{id}', [BlogApiController::class, 'destroy']);

    // Vídeos
    Route::post('/videos', [VideosApiController::class, 'store']);
    Route::put('/videos/{id}', [VideosApiController::class, 'update']);
    Route::delete('/videos/{id}', [VideosApiController::class, 'destroy']);
});

// Rotas do Chatbot (com limite de requisições para evitar abuso)
Route::prefix('v1/chatbot')->middleware('throttle:60,1')->group(function () {
    // Flutter envia a mensagem aqui e recebe a resposta do bot
    Route::post('/message', [ChatbotApiController::class, 'send']);

    // Consulta histórico de uma sessão (opcional)
    Route::get('/history/{sessionId}', [ChatbotApiController::class, 'history']);

    // Webhook para fulfillment externo (ex.: Dialogflow chamando o Laravel)
    Route::post('/webhook', [ChatbotApiController::class, 'webhook']);
});
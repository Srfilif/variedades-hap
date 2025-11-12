<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Http\Controllers\WhatsAppController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Estas rutas NO tienen verificación CSRF por defecto
| Perfectas para webhooks y APIs externas
*/

// Webhook de WhatsApp (sin autenticación para que el microservicio pueda llamar)
// Puedes agregar tu propio middleware de validación si lo necesitas
Route::post('webhook/whatsapp', [WhatsAppWebhookController::class, 'handle']);

// Rutas API de WhatsApp (con autenticación)
Route::middleware('auth:sanctum')->prefix('whatsapp')->group(function () {
    Route::get('status', [WhatsAppController::class, 'getStatus']);
    Route::get('chats', [WhatsAppController::class, 'getChats']);
    Route::get('chats/{chatId}/messages', [WhatsAppController::class, 'getChatMessages']);
    
    Route::post('send/message', [WhatsAppController::class, 'sendMessage']);
    Route::post('send/image', [WhatsAppController::class, 'sendImage']);
    Route::post('send/video', [WhatsAppController::class, 'sendVideo']);
    Route::post('send/document', [WhatsAppController::class, 'sendDocument']);
});
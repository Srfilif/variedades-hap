<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\WhatsAppWebhookController;

// ===========================
// REDIRECCIÓN A /productos
// ===========================
Route::get('/', function () {
    return redirect()->route('products.index');
});

// ===========================
// BUSCADOR DE PRODUCTOS
// ===========================
Route::get('/search/products', [ProductSearchController::class, 'index'])
    ->name('search.products');

// ===========================
// PRODUCTOS (PÚBLICO)
// ===========================
Route::controller(ProductController::class)->group(function () {
    Route::get('/productos', 'index')->name('products.index');
    Route::get('/productos/{id}', 'show')->name('products.show');
});

// ===========================
// COTIZACIÓN (PÚBLICAS)
// ===========================
Route::controller(QuoteController::class)->group(function () {
    Route::post('/calcular-precio', 'calculatePrice')->name('quote.calculate');
    Route::post('/cotizar-whatsapp', 'generateWhatsAppLink')->name('quote.whatsapp');
});

// ===========================
// PANEL ADMIN (PROTEGIDO)
// ===========================
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', CategoryController::class);
    });

// ===========================
// DASHBOARD & PERFIL (AUTENTICACIÓN BREEZE)
// ===========================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===========================
// WHATSAPP DASHBOARD (PROTEGIDO)
// ===========================
Route::prefix('whatsapp')->middleware(['auth'])->group(function () {
    Route::get('/', [WhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::get('/chat/{chatId}', [WhatsAppController::class, 'showChat'])->name('whatsapp.chat');
    
});
Route::get('/whatsapp/chats', [WhatsAppController::class, 'getChats'])
    ->name('whatsapp.chats');

// Rutas API para WhatsApp (sin CSRF)
Route::prefix('api/whatsapp')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/status', [WhatsAppController::class, 'getStatus']);
    Route::get('/chats', [WhatsAppController::class, 'getChats']);
    Route::get('/chats/{chatId}/messages', [WhatsAppController::class, 'getChatMessages']);
    
    Route::post('/send/message', [WhatsAppController::class, 'sendMessage']);
    Route::post('/send/image', [WhatsAppController::class, 'sendImage']);
    Route::post('/send/video', [WhatsAppController::class, 'sendVideo']);
    Route::post('/send/document', [WhatsAppController::class, 'sendDocument']);
});

// Webhook (uso del servidor de baileys/bot)

Route::post('webhook/whatsapp', [WhatsAppWebhookController::class, 'handle']);

// ===========================
// CONVERSACIONES (PROTEGIDAS)
// ===========================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/conversations/{conversation}/reply', [ConversationController::class, 'reply'])->name('conversations.reply');
    Route::post('/conversations/{conversation}/assign', [ConversationController::class, 'assign'])->name('conversations.assign');

    Route::get('/panel', [ConversationController::class, 'panel'])->name('panel');
});

require __DIR__.'/auth.php';

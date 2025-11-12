<?php
// routes/admin.php
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Rutas de gestión de productos
    Route::resource('products', ProductController::class);
    
    // Ruta adicional para gestión de imágenes si es necesario
    Route::delete('/products/{product}/images/{image}', [ProductController::class, 'deleteImage'])
        ->name('products.images.destroy');
});
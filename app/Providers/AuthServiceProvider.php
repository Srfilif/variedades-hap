<?php
namespace App\Providers;

use App\Models\Product;
use App\Policies\ProductPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Las políticas de la aplicación
     */
    protected $policies = [
        Product::class => ProductPolicy::class,
        \App\Models\Conversation::class => \App\Policies\ConversationPolicy::class,
            \App\Models\Category::class => \App\Policies\CategoryPolicy::class,

    ];

    /**
     * Registrar servicios de autenticación / autorización
     */
    public function boot(): void
    {
        //
    }
}
<?php

// app/Policies/ProductPolicy.php
namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determinar si el usuario puede ver cualquier producto
     */
    public function viewAny(?User $user): bool
    {
        return true; // Todos pueden ver productos
    }

    /**
     * Determinar si el usuario puede ver el producto
     */
    public function view(?User $user, Product $product): bool
    {
        return $product->is_active || ($user && $user->isAdmin());
    }

    /**
     * Determinar si el usuario puede crear productos
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determinar si el usuario puede actualizar el producto
     */
    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determinar si el usuario puede eliminar el producto
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determinar si el usuario puede restaurar el producto
     */
    public function restore(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determinar si el usuario puede eliminar permanentemente el producto
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}
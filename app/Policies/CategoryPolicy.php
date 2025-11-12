<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Determina si el usuario puede ver el listado de categorías.
     */
    public function viewAny(?User $user): bool
    {
        return true; // Cualquiera puede ver categorías
    }

    /**
     * Determina si el usuario puede ver una categoría específica.
     */
    public function view(?User $user, Category $category): bool
    {
        return $category->is_active || ($user && $user->isAdmin());
    }

    /**
     * Determina si el usuario puede crear categorías.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determina si el usuario puede actualizar una categoría.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determina si el usuario puede eliminar la categoría.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->isAdmin();
    }

    /**
     * Restaurar una categoría.
     */
    public function restore(User $user, Category $category): bool
    {
        return $user->isAdmin();
    }

    /**
     * Eliminar permanentemente.
     */
    public function forceDelete(User $user, Category $category): bool
    {
        return $user->isAdmin();
    }
}

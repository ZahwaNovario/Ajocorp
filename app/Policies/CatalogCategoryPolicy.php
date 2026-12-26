<?php

namespace App\Policies;

use App\Models\CatalogCategory;
use App\Models\User;

class CatalogCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, CatalogCategory $category): bool
    {
        return $this->canManage($user);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, CatalogCategory $category): bool
    {
        return $this->canManage($user);
    }

    public function replicate(User $user, CatalogCategory $category): bool
    {
        return $this->canManage($user);
    }

    public function reorder(User $user): bool
    {
        return $this->canManage($user);
    }

    public function delete(User $user, CatalogCategory $category): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, CatalogCategory $category): bool
    {
        return $user->isAdmin();
    }

    public function restoreAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, CatalogCategory $category): bool
    {
        return $user->isAdmin();
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    private function canManage(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}

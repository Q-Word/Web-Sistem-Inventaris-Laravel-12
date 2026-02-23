<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProductItem;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductItemPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProductItem');
    }

    public function view(AuthUser $authUser, ProductItem $productItem): bool
    {
        return $authUser->can('View:ProductItem');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProductItem');
    }

    public function update(AuthUser $authUser, ProductItem $productItem): bool
    {
        return $authUser->can('Update:ProductItem');
    }

    public function delete(AuthUser $authUser, ProductItem $productItem): bool
    {
        return $authUser->can('Delete:ProductItem');
    }

    public function restore(AuthUser $authUser, ProductItem $productItem): bool
    {
        return $authUser->can('Restore:ProductItem');
    }

    public function forceDelete(AuthUser $authUser, ProductItem $productItem): bool
    {
        return $authUser->can('ForceDelete:ProductItem');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProductItem');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProductItem');
    }

    public function replicate(AuthUser $authUser, ProductItem $productItem): bool
    {
        return $authUser->can('Replicate:ProductItem');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProductItem');
    }

}
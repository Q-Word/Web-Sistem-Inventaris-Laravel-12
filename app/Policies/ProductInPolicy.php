<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProductIn;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductInPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProductIn');
    }

    public function view(AuthUser $authUser, ProductIn $productIn): bool
    {
        return $authUser->can('View:ProductIn');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProductIn');
    }

    public function update(AuthUser $authUser, ProductIn $productIn): bool
    {
        return $authUser->can('Update:ProductIn');
    }

    public function delete(AuthUser $authUser, ProductIn $productIn): bool
    {
        return $authUser->can('Delete:ProductIn');
    }

    public function restore(AuthUser $authUser, ProductIn $productIn): bool
    {
        return $authUser->can('Restore:ProductIn');
    }

    public function forceDelete(AuthUser $authUser, ProductIn $productIn): bool
    {
        return $authUser->can('ForceDelete:ProductIn');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProductIn');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProductIn');
    }

    public function replicate(AuthUser $authUser, ProductIn $productIn): bool
    {
        return $authUser->can('Replicate:ProductIn');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProductIn');
    }

}
<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProductOut;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductOutPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProductOut');
    }

    public function view(AuthUser $authUser, ProductOut $productOut): bool
    {
        return $authUser->can('View:ProductOut');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProductOut');
    }

    public function update(AuthUser $authUser, ProductOut $productOut): bool
    {
        return $authUser->can('Update:ProductOut');
    }

    public function delete(AuthUser $authUser, ProductOut $productOut): bool
    {
        return $authUser->can('Delete:ProductOut');
    }

    public function restore(AuthUser $authUser, ProductOut $productOut): bool
    {
        return $authUser->can('Restore:ProductOut');
    }

    public function forceDelete(AuthUser $authUser, ProductOut $productOut): bool
    {
        return $authUser->can('ForceDelete:ProductOut');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProductOut');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProductOut');
    }

    public function replicate(AuthUser $authUser, ProductOut $productOut): bool
    {
        return $authUser->can('Replicate:ProductOut');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProductOut');
    }

}
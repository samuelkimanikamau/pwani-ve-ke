<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\County;
use Illuminate\Auth\Access\HandlesAuthorization;

class CountyPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:County');
    }

    public function view(AuthUser $authUser, County $county): bool
    {
        return $authUser->can('View:County');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:County');
    }

    public function update(AuthUser $authUser, County $county): bool
    {
        return $authUser->can('Update:County');
    }

    public function delete(AuthUser $authUser, County $county): bool
    {
        return $authUser->can('Delete:County');
    }

    public function restore(AuthUser $authUser, County $county): bool
    {
        return $authUser->can('Restore:County');
    }

    public function forceDelete(AuthUser $authUser, County $county): bool
    {
        return $authUser->can('ForceDelete:County');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:County');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:County');
    }

    public function replicate(AuthUser $authUser, County $county): bool
    {
        return $authUser->can('Replicate:County');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:County');
    }

}
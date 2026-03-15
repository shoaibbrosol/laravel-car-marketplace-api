<?php

namespace App\Policies\Admin\v1;

use App\Models\User;
use App\Models\Category;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Category $category): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(?User $user): bool
    {
        return true;
    }

    // /**
    //  * Determine whether the user can update the model.
    //  */
    // public function update(User $user, Category $category): bool
    // {
    //     return $user->hasVerifiedEmail() && $user->isAdmin();
    // }

    // /**
    //  * Determine whether the user can delete the model.
    //  */
    // public function delete(User $user, Category $category): bool
    // {
    //     return $user->hasVerifiedEmail() && $user->isAdmin();
    // }

    // /**
    //  * Determine whether the user can restore the model.
    //  */
    // public function restore(User $user, Category $category): bool
    // {
    //     return $user->hasVerifiedEmail() && $user->isAdmin();
    // }

    // /**
    //  * Determine whether the user can permanently delete the model.
    //  */
    // public function forceDelete(User $user, Category $category): bool
    // {
    //     return $user->hasVerifiedEmail() && $user->isAdmin();
    // }
}

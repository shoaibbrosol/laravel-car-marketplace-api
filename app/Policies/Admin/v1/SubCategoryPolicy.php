<?php

namespace App\Policies\Admin\v1;

use App\Models\User;
use App\Models\SubCategory;
use Illuminate\Auth\Access\Response;

class SubCategoryPolicy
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
    public function view(?User $user, SubCategory $sub_category): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(?User $user): bool
    {
        // return $user->hasVerifiedEmail() && $user->isAdmin();
        return true;
    }

    // /**
    //  * Determine whether the user can update the model.
    //  */
    public function update(?User $user, SubCategory $sub_category): bool
    {
        return true;
    }

    // /**
    //  * Determine whether the user can delete the model.
    //  */
    public function delete(?User $user, SubCategory $sub_category): bool
    {
        return true;
    }

    // /**
    //  * Determine whether the user can restore the model.
    //  */
    // public function restore(User $user, SubCategory $sub_category): bool
    // {
    //     return $user->hasVerifiedEmail() && $user->isAdmin();
    // }

    // /**
    //  * Determine whether the user can permanently delete the model.
    //  */
    // public function forceDelete(User $user, SubCategory $sub_category): bool
    // {
    //     return $user->hasVerifiedEmail() && $user->isAdmin();
    // }
}

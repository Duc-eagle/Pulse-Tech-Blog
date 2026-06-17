<?php

namespace App\Policies;

<<<<<<< HEAD
use App\Models\User;
use App\Models\postTag;
=======
use App\Models\PostTag;
use App\Models\User;
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Auth\Access\Response;

class PostTagPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
<<<<<<< HEAD
    public function view(User $user, postTag $postTag): bool
=======
    public function view(User $user, PostTag $postTag): bool
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
<<<<<<< HEAD
    public function update(User $user, postTag $postTag): bool
=======
    public function update(User $user, PostTag $postTag): bool
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
<<<<<<< HEAD
    public function delete(User $user, postTag $postTag): bool
=======
    public function delete(User $user, PostTag $postTag): bool
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
<<<<<<< HEAD
    public function restore(User $user, postTag $postTag): bool
=======
    public function restore(User $user, PostTag $postTag): bool
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
<<<<<<< HEAD
    public function forceDelete(User $user, postTag $postTag): bool
=======
    public function forceDelete(User $user, PostTag $postTag): bool
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    {
        return false;
    }
}

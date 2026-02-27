<?php

namespace App\Policies;

use App\Models\Colocation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ColocationPolicy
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
    public function view(User $user, Colocation $colocation)
    {
        return $colocation->members()
            ->where('user_id', $user->id)
            ->wherePivot('left_at', null)
            ->exists();
    }

    /**
     * Vérifier si l'utilisateur peut mettre à jour la colocation
     */
    public function update(User $user, Colocation $colocation)
    {
        // Seul le owner peut modifier
        return $colocation->members()
            ->where('user_id', $user->id)
            ->wherePivot('role', 'owner')
            ->wherePivot('left_at', null)
            ->exists();
    }

    /**
     * Vérifier si l'utilisateur peut supprimer la colocation
     */
    public function delete(User $user, Colocation $colocation)
    {
        // Seul le owner peut supprimer
        return $this->update($user, $colocation);
    }
    /**
     * Determine whether the user can restore the model.
     */

}

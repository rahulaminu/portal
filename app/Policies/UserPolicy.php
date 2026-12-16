<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends AdminOnlyPolicy
{
    public function delete(User $user, mixed $model): bool
    {
        return $user->isAdmin() && $model instanceof User && $user->id !== $model->id;
    }
}

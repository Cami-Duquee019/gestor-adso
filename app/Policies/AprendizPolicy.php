<?php

namespace App\Policies;

use App\Models\Aprendiz;
use App\Models\User;

class AprendizPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor() || $user->isAprendiz();
    }

    public function view(User $user, Aprendiz $aprendiz): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function update(User $user, Aprendiz $aprendiz): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function delete(User $user, Aprendiz $aprendiz): bool
    {
        return $user->isAdmin();
    }
}

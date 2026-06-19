<?php

namespace App\Policies;

use App\Models\Organisation;
use App\Models\User;

class OrganisationPolicy
{
    public function create(User $user)
    {
        return true; // любой авторизованный
    }

    public function viewAny(User $user)
    {
        return true; // любой авторизованный
    }

    public function view(User $user, Organisation $organisation)
    {
        return $organisation->user_id === $user->id;
    }

    public function update(User $user, Organisation $organisation)
    {
        return $organisation->user_id === $user->id;
    }

    public function delete(User $user, Organisation $organisation)
    {
        return $organisation->user_id === $user->id;
    }

    public function review(User $user, Organisation $organisation)
    {
        return $organisation->user_id === $user->id;
    }

    public function parse(User $user, Organisation $organisation)
    {
        return $organisation->user_id === $user->id;
    }
}

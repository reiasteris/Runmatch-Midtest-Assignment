<?php

namespace App\Policies;

use App\Models\Preference;
use App\Models\User;

class PreferencePolicy
{
    // A user may only touch their own preferences.
    public function view(User $user, Preference $preference): bool
    {
        return $user->id === $preference->user_id;
    }

    public function update(User $user, Preference $preference): bool
    {
        return $user->id === $preference->user_id;
    }

    public function delete(User $user, Preference $preference): bool
    {
        return $user->id === $preference->user_id;
    }
}

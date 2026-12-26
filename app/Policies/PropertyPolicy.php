<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole(Role::Agent, Role::Admin);
    }

    /** An admin may change every property. An agent may change only their own. */
    public function update(User $user, Property $property): bool
    {
        return $user->hasRole(Role::Admin)
            || ($user->hasRole(Role::Agent) && $property->agent_id === $user->id);
    }

    public function delete(User $user, Property $property): bool
    {
        return $this->update($user, $property);
    }
}

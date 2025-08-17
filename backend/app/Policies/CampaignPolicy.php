<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    public function update(User $user, Campaign $campaign): bool
    {
        return $user->role === 'SuperManager' || $campaign->owner_id === $user->id;
    }

    public function delete(User $user, Campaign $campaign): bool
    {
        return $user->role === 'SuperManager' || $campaign->owner_id === $user->id;
    }

    public function view(User $user, Campaign $campaign): bool
    {
        return true;
    }
}

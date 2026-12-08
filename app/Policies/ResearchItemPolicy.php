<?php

namespace App\Policies;

use App\Models\ResearchItem;
use App\Models\User;

class ResearchItemPolicy
{
    public function view(User $user, ResearchItem $item): bool
    {
        return $this->visible($user, $item);
    }

    public function update(User $user, ResearchItem $item): bool
    {
        return $this->visible($user, $item);
    }

    public function delete(User $user, ResearchItem $item): bool
    {
        if (!$this->visible($user, $item)) return false;

        return $user->role === 'supervisor' || $item->created_by === $user->id;
    }

    public function logProgress(User $user, ResearchItem $item): bool
    {
        return $user->role === 'researcher' && $item->researcher_id === $user->id;
    }

    public function attachPapers(User $user, ResearchItem $item): bool
    {
        return $this->visible($user, $item);
    }

    private function visible(User $user, ResearchItem $item): bool
    {
        return $user->role === 'supervisor'
            ? $item->researcher?->supervisor_id === $user->id
            : $item->researcher_id === $user->id;
    }
}

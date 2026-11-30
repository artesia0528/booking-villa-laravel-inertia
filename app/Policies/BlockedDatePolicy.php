<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\BlockedDate;
use App\Models\User;

class BlockedDatePolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === UserRole::Admin ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::Staff;
    }

    public function view(User $user, BlockedDate $blockedDate): bool
    {
        return $user->role === UserRole::Staff;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Staff;
    }

    public function update(User $user, BlockedDate $blockedDate): bool
    {
        return $user->role === UserRole::Staff;
    }

    public function delete(User $user, BlockedDate $blockedDate): bool
    {
        return $user->role === UserRole::Staff;
    }

    public function restore(User $user, BlockedDate $blockedDate): bool
    {
        return false;
    }

    public function forceDelete(User $user, BlockedDate $blockedDate): bool
    {
        return false;
    }
}

<?php

namespace App\Policies\V1;

use App\Models\Analysis;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for analyses. Each method returns true (allowed) or false (denied).
 */
class AnalysisPolicy
{
    /**
     * May this user create an analysis?
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateAnalysis)
            || $user->tokenCan(Abilities::CreateOwnAnalysis);
    }

    /**
     * May this user view this analysis?
     */
    public function view(User $user, Analysis $analysis): bool
    {
        if ($user->tokenCan(Abilities::ViewAnalysis)) {
            return true;
        }

        return $user->id === $analysis->user_id;
    }

    /**
     * May this user update this analysis (PATCH)?
     */
    public function update(User $user, Analysis $analysis): bool
    {
        if ($user->tokenCan(Abilities::UpdateAnalysis)) {
            return true;
        }

        if ($user->tokenCan(Abilities::UpdateOwnAnalysis)) {
            return $user->id === $analysis->user_id;
        }

        return false;
    }

    /**
     * May this user replace this analysis (PUT)? Managers only.
     */
    public function replace(User $user, Analysis $analysis): bool
    {
        return $user->tokenCan(Abilities::ReplaceAnalysis);
    }

    /**
     * May this user delete this analysis?
     */
    public function delete(User $user, Analysis $analysis): bool
    {
        if ($user->tokenCan(Abilities::DeleteAnalysis)) {
            return true;
        }

        if ($user->tokenCan(Abilities::DeleteOwnAnalysis)) {
            return $user->id === $analysis->user_id;
        }

        return false;
    }
}

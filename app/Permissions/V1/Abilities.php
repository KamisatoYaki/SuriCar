<?php

namespace App\Permissions\V1;

use App\Models\User;

/**
 * Every ability name in one place, plus the rule that decides who receives which.
 * Format: resource:action. "own" means "only for things I own".
 */
final class Abilities
{
    // Analysis abilities
    public const CreateAnalysis = 'analysis:create';
    public const CreateOwnAnalysis = 'analysis:own:create';
    public const ViewAnalysis = 'analysis:view';
    public const UpdateAnalysis = 'analysis:update';
    public const UpdateOwnAnalysis = 'analysis:own:update';
    public const ReplaceAnalysis = 'analysis:replace';
    public const DeleteAnalysis = 'analysis:delete';
    public const DeleteOwnAnalysis = 'analysis:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the list of abilities a user receives. Written into the JWT at login.
     */
    public static function getAbilities(User $user): array
    {
        if ($user->is_manager) {
            return [
                self::CreateAnalysis,
                self::ViewAnalysis,
                self::UpdateAnalysis,
                self::ReplaceAnalysis,
                self::DeleteAnalysis,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        return [
            self::CreateOwnAnalysis,
            self::UpdateOwnAnalysis,
            self::DeleteOwnAnalysis,
        ];
    }
}

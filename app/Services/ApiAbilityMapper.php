<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class ApiAbilityMapper
{
    /**
     * Convert a permission name (e.g. "customers.view") to an API ability (e.g. "customers:view").
     */
    public static function permissionToAbility(string $permission): string
    {
        return str_replace('.', ':', $permission);
    }

    /**
     * Build the full ability set for a given user, based on Spatie permissions.
     *
     * Example output:
     *  [
     *      "customers:view",
     *      "customers:create",
     *      "billing:access",
     *      ...
     *  ]
     */
    public static function abilitiesForUser(User $user): array
    {
        /** @var Collection $permissions */
        $permissions = $user->getAllPermissions()->pluck('name')->unique();

        $abilities = $permissions
            ->map(fn (string $name) => self::permissionToAbility($name))
            ->values()
            ->all();

        // Optional: if user is super-admin, grant a catch-all
        if ($user->hasRole('super-admin')) {
            $abilities[] = 'full-api';
        }

        return $abilities;
    }
}


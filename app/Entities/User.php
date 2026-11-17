<?php

declare(strict_types=1);

namespace App\Entities;

use CodeIgniter\Shield\Entities\User as ShieldUser;

/**
 * Shield's user entity, with two changes:
 *
 *  - Permission checks are answered from the database (dynamic roles + per-user
 *    permissions) instead of the static AuthGroups matrix.
 *  - A user is "activated" only when the active flag is set. Shield treats every
 *    user as activated when no activation action is configured, which made the
 *    Activo checkbox useless. Shield's session filter logs out users for whom
 *    this returns false.
 */
class User extends ShieldUser
{
    public function can(string ...$permissions): bool
    {
        return service('rbac')->userCan((int) $this->id, ...$permissions);
    }

    public function isActivated(): bool
    {
        return (bool) $this->active;
    }
}

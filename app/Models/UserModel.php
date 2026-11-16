<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use CodeIgniter\Shield\Entities\User;

class UserModel extends ShieldUserModel
{
    protected function initialize(): void
    {
        parent::initialize();

        $this->allowedFields = [
            ...$this->allowedFields,

            // 'first_name',
        ];
    }

    protected function saveEmailIdentity(array $data): array
    {
        if ($this->tempUser !== null) {
            $this->tempUser->email = $this->tempUser->username;
        }

        return parent::saveEmailIdentity($data);
    }

    public function findByCredentials(array $credentials): ?User
    {
        if (isset($credentials['username'])) {
            $credentials['email'] = $credentials['username'];
            unset($credentials['username']);
        }

        return parent::findByCredentials($credentials);
    }
}

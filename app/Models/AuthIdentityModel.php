<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Identidades de acceso de Shield (tabla auth_identities). La identidad email_password guarda el usuario como secreto.
 */
class AuthIdentityModel extends Model
{
    protected $table          = 'auth_identities';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Cambia el nombre de acceso (secreto de la identidad email_password) de un usuario.
     */
    public function setEmailSecret(int $userId, string $secret): void
    {
        $this->db->table($this->table)
            ->where('user_id', $userId)
            ->where('type', 'email_password')
            ->update(['secret' => $secret]);
    }
}
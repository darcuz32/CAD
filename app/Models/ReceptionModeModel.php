<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Catálogo de modos de recepción (tabla reception_modes).
 */
class ReceptionModeModel extends Model
{
    protected $table          = 'reception_modes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['code', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
}

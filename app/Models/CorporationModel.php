<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Catálogo de corporaciones (tabla corporations).
 */
class CorporationModel extends Model
{
    protected $table          = 'corporations';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['code', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
}

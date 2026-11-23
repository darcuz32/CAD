<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Catálogo de servicios de emergencia (tabla emergency_services).
 */
class EmergencyServiceModel extends Model
{
    protected $table          = 'emergency_services';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['phone', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
}

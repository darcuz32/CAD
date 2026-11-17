<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Catálogo de tipos de incidentes (tabla incident_types).
 */
class IncidentTypeModel extends Model
{
    protected $table            = 'incident_types';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['code', 'name'];
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}

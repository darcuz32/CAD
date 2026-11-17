<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Subtipos de incidentes (tabla incident_subtypes). Cada uno pertenece a un tipo de incidente.
 */
class IncidentSubtypeModel extends Model
{
    protected $table          = 'incident_subtypes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['incident_type_id', 'code', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
}

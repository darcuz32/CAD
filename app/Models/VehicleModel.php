<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Vehículos de un incidente (tabla vehicles).
 */
class VehicleModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'vehicles';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'dispatch_id',
        'incident_id', 'plate', 'plate_state_id', 'vehicle_type_id', 'brand_id', 'plate_state', 'vehicle_type', 'brand', 'model', 'year', 'color',
        'serial_number', 'physical_description', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

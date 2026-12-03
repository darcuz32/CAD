<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Vehículos robados de un incidente (tabla stolen_vehicles).
 */
class StolenVehicleModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'stolen_vehicles';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'incident_id', 'dispatch_id', 'plate', 'plate_state_id', 'vehicle_type_id', 'brand_id', 'plate_state', 'vehicle_type',
        'brand', 'model', 'year', 'color', 'serial_number', 'physical_description', 'last_seen', 'stolen_with_violence',
        'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

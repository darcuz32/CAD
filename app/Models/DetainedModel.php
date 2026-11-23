<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Detenidos de un incidente (tabla detainees).
 */
class DetainedModel extends Model
{
    protected $table          = 'detainees';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'incident_id', 'first_name', 'paternal_surname', 'maternal_surname', 'unit_id', 'officer_id',
        'officer_name', 'officer_charge', 'occurred_at', 'sex', 'birth_date', 'age', 'marital_status_id', 'phone',
        'lgbt_flag', 'alias', 'schooling_id', 'occupation_id', 'ine', 'curp', 'tattoo_location', 'tattoo_description',
        'scar_location', 'scar_description', 'detention_address', 'detention_place_info', 'detention_colony',
        'detention_municipality', 'origin_country_id', 'origin_state', 'origin_municipality', 'origin_city',
        'origin_street', 'origin_ext_number', 'origin_int_number', 'contact_provided_flag', 'contact_name',
        'contact_phone', 'contact_relationship', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

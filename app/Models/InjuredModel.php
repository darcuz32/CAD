<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Heridos de un incidente (tabla injured).
 */
class InjuredModel extends Model
{
    protected $table          = 'injured';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'incident_id', 'cause_id', 'result_flag', 'description', 'unit', 'base',
        'injured_first_name', 'injured_paternal_surname', 'injured_maternal_surname', 'injured_address',
        'doctor_first_name', 'doctor_paternal_surname', 'doctor_maternal_surname',
        'paramedic_first_name', 'paramedic_paternal_surname', 'paramedic_maternal_surname',
        'person_type_id', 'custody_id', 'weapon_id', 'age', 'role_id', 'injury_id', 'death_flag', 'illness_id',
        'transfer', 'report', 'drugs_flag', 'alcohol_flag', 'sex', 'transfer_started_at', 'hospital_arrival_at',
        'transfer_reason', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

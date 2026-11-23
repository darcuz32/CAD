<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Desaparecidos de un incidente (tabla missing_persons). Solo tienen fecha de creación.
 */
class MissingPersonModel extends Model
{
    protected $table          = 'missing_persons';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'incident_id', 'first_name', 'second_name', 'paternal_surname', 'maternal_surname', 'sex', 'age',
        'physical_description', 'clothing', 'last_seen', 'notes', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

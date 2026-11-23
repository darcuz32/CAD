<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Notas de un incidente (tabla incident_notes). Solo tiene fecha de creación.
 */
class IncidentNoteModel extends Model
{
    protected $table          = 'incident_notes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['incident_id', 'note', 'created_by', 'created_at'];
    protected $useTimestamps  = false;
}

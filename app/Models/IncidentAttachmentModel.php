<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Adjuntos de un incidente (tabla incident_attachments).
 */
class IncidentAttachmentModel extends Model
{
    protected $table          = 'incident_attachments';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'incident_id', 'original_name', 'stored_name', 'mime_type', 'size_bytes', 'description', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

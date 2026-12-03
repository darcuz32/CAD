<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Adjuntos de un incidente (tabla incident_attachments).
 */
class IncidentAttachmentModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'incident_attachments';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'dispatch_id',
        'incident_id', 'original_name', 'stored_name', 'mime_type', 'size_bytes', 'description', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

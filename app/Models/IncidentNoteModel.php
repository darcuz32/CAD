<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Notas de un incidente (tabla incident_notes). Solo tiene fecha de creación.
 */
class IncidentNoteModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'incident_notes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['dispatch_id', 'incident_id', 'note', 'created_by', 'created_at'];
    protected $useTimestamps  = false;

    /**
     * Notas visibles para el base o el hijo, con el usuario que las escribió.
     *
     * @return list<array<string, mixed>>
     */
    public function listVisible(int $base, ?int $dispatch): array
    {
        $builder = $this->db->table('incident_notes n')
            ->select('n.id, n.note, n.created_at, u.username')
            ->join('users u', 'u.id = n.created_by', 'left');

        $this->whereVisible($builder, 'n.', $base, $dispatch);

        return $builder->orderBy('n.created_at', 'ASC')->orderBy('n.id', 'ASC')->get()->getResultArray();
    }
}

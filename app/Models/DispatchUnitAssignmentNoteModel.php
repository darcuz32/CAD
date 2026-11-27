<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Notas de una asignación de unidad (tabla dispatch_unit_assignment_notes). Se escriben desde IncidentService.
 */
class DispatchUnitAssignmentNoteModel extends Model
{
    protected $table          = 'dispatch_unit_assignment_notes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Notas de varias asignaciones, con el usuario que las escribió, en orden de creación.
     *
     * @param list<int> $assignmentIds
     *
     * @return list<array<string, mixed>>
     */
    public function listForAssignments(array $assignmentIds): array
    {
        if ($assignmentIds === []) {
            return [];
        }

        return $this->db->table('dispatch_unit_assignment_notes n')
            ->select('n.assignment_id, n.note, n.created_at, u.username', false)
            ->join('users u', 'u.id = n.created_by', 'left')
            ->whereIn('n.assignment_id', $assignmentIds)
            ->orderBy('n.created_at', 'ASC')
            ->orderBy('n.id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function insertNote(array $data): int
    {
        $this->db->table($this->table)->insert($data);

        return (int) $this->db->insertID();
    }

}

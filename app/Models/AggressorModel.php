<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Agresores de violencia de género de un incidente (tabla aggressors). Solo tienen fecha de creación.
 */
class AggressorModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'aggressors';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'incident_id', 'dispatch_id', 'first_name', 'second_name', 'paternal_surname', 'maternal_surname', 'sex', 'age',
        'notes', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;

    /**
     * Agresores visibles para el base o el hijo.
     *
     * @return list<array<string, mixed>>
     */
    public function listVisible(int $base, ?int $dispatch): array
    {
        $builder = $this->db->table($this->table);

        $this->whereVisible($builder, '', $base, $dispatch);

        return $builder->orderBy('created_at', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
    }
}

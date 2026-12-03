<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Desaparecidos de un incidente (tabla missing_persons). Solo tienen fecha de creación.
 */
class MissingPersonModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'missing_persons';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'dispatch_id',
        'incident_id', 'first_name', 'second_name', 'paternal_surname', 'maternal_surname', 'sex', 'age',
        'physical_description', 'clothing', 'last_seen', 'notes', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;

    /**
     * Desaparecidos visibles para el base o el hijo.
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

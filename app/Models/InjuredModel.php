<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Heridos de un incidente (tabla injured).
 */
class InjuredModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'injured';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'dispatch_id',
        'incident_id', 'cause_id', 'result_flag', 'description', 'unit', 'base',
        'injured_first_name', 'injured_paternal_surname', 'injured_maternal_surname', 'injured_address',
        'doctor_first_name', 'doctor_paternal_surname', 'doctor_maternal_surname',
        'paramedic_first_name', 'paramedic_paternal_surname', 'paramedic_maternal_surname',
        'person_type_id', 'custody_id', 'weapon_id', 'age', 'role_id', 'injury_id', 'death_flag', 'illness_id',
        'transfer', 'report', 'drugs_flag', 'alcohol_flag', 'sex', 'transfer_started_at', 'hospital_arrival_at',
        'transfer_reason', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;

    /**
     * Heridos visibles para el base o el hijo, con su causa y lesión.
     *
     * @return list<array<string, mixed>>
     */
    public function listVisible(int $base, ?int $dispatch): array
    {
        $builder = $this->db->table('injured j')
            ->select('j.id, j.injured_first_name, j.injured_paternal_surname, j.injured_maternal_surname, j.age, j.sex,
                j.death_flag, j.created_at, c.name AS cause, i.name AS injury', false)
            ->join('injury_causes c', 'c.id = j.cause_id', 'left')
            ->join('injuries i', 'i.id = j.injury_id', 'left');

        $this->whereVisible($builder, 'j.', $base, $dispatch);

        return $builder->orderBy('j.created_at', 'ASC')->orderBy('j.id', 'ASC')->get()->getResultArray();
    }
}

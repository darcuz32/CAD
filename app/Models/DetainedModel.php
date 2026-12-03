<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Detenidos de un incidente (tabla detainees).
 */
class DetainedModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'detainees';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'dispatch_id',
        'incident_id', 'first_name', 'paternal_surname', 'maternal_surname', 'unit_id', 'officer_id',
        'officer_name', 'officer_charge', 'occurred_at', 'sex', 'birth_date', 'age', 'marital_status_id', 'phone',
        'lgbt_flag', 'alias', 'schooling_id', 'occupation_id', 'ine', 'curp', 'tattoo_location', 'tattoo_description',
        'scar_location', 'scar_description', 'detention_address', 'detention_place_info', 'detention_colony',
        'detention_municipality', 'origin_country_id', 'origin_state', 'origin_municipality', 'origin_city',
        'origin_street', 'origin_ext_number', 'origin_int_number', 'contact_provided_flag', 'contact_name',
        'contact_phone', 'contact_relationship', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;

    /**
     * Detenidos visibles para el base o el hijo, con la unidad.
     *
     * @return list<array<string, mixed>>
     */
    public function listVisible(int $base, ?int $dispatch): array
    {
        $builder = $this->db->table('detainees d')
            ->select('d.id, d.first_name, d.paternal_surname, d.maternal_surname, d.age, d.sex, d.occurred_at,
                d.officer_name, d.officer_charge, u.code AS unit_code', false)
            ->join('units u', 'u.id = d.unit_id', 'left');

        $this->whereVisible($builder, 'd.', $base, $dispatch);

        return $builder->orderBy('d.occurred_at', 'ASC')->orderBy('d.id', 'ASC')->get()->getResultArray();
    }
}

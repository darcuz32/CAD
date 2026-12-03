<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Concerns\ScopedToDispatch;

/**
 * Extorsiones de un incidente (tabla extortions).
 */
class ExtortionModel extends Model
{
    use ScopedToDispatch;

    protected $table          = 'extortions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'dispatch_id',
        'incident_id', 'occurred_at', 'phone_number', 'phone_type_id', 'contact_means_id', 'contact_other',
        'extortion_type_id', 'extortion_other', 'identity_id', 'identity_other', 'criminal_group',
        'delivered_good_id', 'goods_value', 'bank', 'account_number', 'complainant', 'age', 'sex',
        'state', 'municipality', 'narrative', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;

    /**
     * Extorsiones visibles para el base o el hijo, con los nombres de sus catálogos.
     *
     * @return list<array<string, mixed>>
     */
    public function listVisible(int $base, ?int $dispatch): array
    {
        $builder = $this->db->table('extortions e')
            ->select('e.id, e.occurred_at, e.phone_number, e.contact_other, e.extortion_other, e.complainant,
                e.municipality, e.goods_value, pt.name AS phone_type, cm.name AS contact_means,
                et.name AS extortion_type, ids.name AS identity, dg.name AS delivered_good', false)
            ->join('phone_types pt', 'pt.id = e.phone_type_id', 'left')
            ->join('contact_means cm', 'cm.id = e.contact_means_id', 'left')
            ->join('extortion_types et', 'et.id = e.extortion_type_id', 'left')
            ->join('identities ids', 'ids.id = e.identity_id', 'left')
            ->join('delivered_goods dg', 'dg.id = e.delivered_good_id', 'left');

        $this->whereVisible($builder, 'e.', $base, $dispatch);

        return $builder->orderBy('e.occurred_at', 'ASC')->orderBy('e.id', 'ASC')->get()->getResultArray();
    }
}

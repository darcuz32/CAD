<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Extorsiones de un incidente (tabla extortions).
 */
class ExtortionModel extends Model
{
    protected $table          = 'extortions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'incident_id', 'occurred_at', 'phone_number', 'phone_type_id', 'contact_means_id', 'contact_other',
        'extortion_type_id', 'extortion_other', 'identity_id', 'identity_other', 'criminal_group',
        'delivered_good_id', 'goods_value', 'bank', 'account_number', 'complainant', 'age', 'sex',
        'state', 'municipality', 'narrative', 'created_by', 'created_at',
    ];
    protected $useTimestamps  = false;
}

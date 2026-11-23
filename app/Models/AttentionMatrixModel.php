<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Matriz de atención: una fila por cada par tipo de incidente - corporación (tabla attention_matrix).
 */
class AttentionMatrixModel extends Model
{
    protected $table          = 'attention_matrix';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = ['incident_type_id', 'corporation_id'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
}

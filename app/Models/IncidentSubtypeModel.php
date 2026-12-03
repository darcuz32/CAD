<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Subtipos de incidentes (tabla incident_subtypes). Cada uno pertenece a un tipo de incidente.
 */
class IncidentSubtypeModel extends Model
{
    protected $table          = 'incident_subtypes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['incident_type_id', 'code', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Consulta base de la tabla de subtipos con el código y nombre de su tipo (DataTables).
     * Con $typeId, solo los subtipos de ese tipo.
     */
    public function dataTableQuery(?int $typeId): BaseBuilder
    {
        $builder = $this->db->table('incident_subtypes s')->where('s.deleted_at', null)
            ->select('s.id, s.code, s.name, s.incident_type_id, s.created_at, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = s.incident_type_id');

        if ($typeId !== null) {
            $builder->where('s.incident_type_id', $typeId);
        }

        return $builder;
    }

    /**
     * Indica si el código ya lo usa otro subtipo (ignora el indicado, al editar).
     */
    public function codeTaken(string $code, ?int $ignoreId = null): bool
    {
        $query = $this->db->table($this->table)->where('code', $code);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        return $query->countAllResults() > 0;
    }
}

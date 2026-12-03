<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Catálogo de tipos de incidentes (tabla incident_types).
 */
class IncidentTypeModel extends Model
{
    protected $table            = 'incident_types';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['code', 'name'];
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Consulta base de la tabla del catálogo (DataTables).
     */
    public function dataTableQuery(): BaseBuilder
    {
        return $this->db->table($this->table)->where('deleted_at', null)->select('id, code, name, created_at', false);
    }

    /**
     * Indica si el código ya lo usa otro tipo (ignora el indicado, al editar).
     */
    public function codeTaken(string $code, ?int $ignoreId = null): bool
    {
        $query = $this->db->table($this->table)->where('code', $code);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        return $query->countAllResults() > 0;
    }

    /**
     * Tipos que coinciden con el texto en código o nombre (máximo 20), para el selector.
     *
     * @return list<array<string, mixed>>
     */
    public function searchOptions(string $q): array
    {
        $builder = $this->select('id, code, name')->orderBy('code', 'ASC');

        if ($q !== '') {
            $builder->groupStart()->like('code', $q)->orLike('name', $q)->groupEnd();
        }

        return $builder->findAll(20);
    }

    /**
     * Cuántos subtipos tiene el tipo (un tipo con subtipos no se elimina).
     */
    public function subtypeCount(int $id): int
    {
        return $this->db->table('incident_subtypes')->where('deleted_at', null)->where('incident_type_id', $id)->countAllResults();
    }
}

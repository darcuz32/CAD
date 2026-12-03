<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Catálogo de corporaciones (tabla corporations).
 */
class CorporationModel extends Model
{
    protected $table          = 'corporations';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['code', 'name', 'service_id', 'zone_id', 'subzone_id', 'zc_id'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Corporaciones ordenadas por código (selectores).
     *
     * @return list<array<string, mixed>>
     */
    public function listForSelect(): array
    {
        return $this->select('id, code, name')->orderBy('code', 'ASC')->findAll();
    }

    /**
     * Consulta base de la tabla del catálogo (DataTables).
     */
    public function dataTableQuery(): BaseBuilder
    {
        return $this->db->table($this->table)->where('deleted_at', null)->select('id, code, name, created_at', false);
    }

    /**
     * Indica si el código ya lo usa otra corporación (ignora la indicada, al editar).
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
     * Una corporación asignada a algún incidente no se elimina.
     */
    public function hasIncidents(int $id): bool
    {
        return $this->db->table('incidents')->where('corporation_id', $id)->countAllResults() > 0;
    }
}

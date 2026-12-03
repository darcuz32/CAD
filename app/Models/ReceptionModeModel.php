<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Catálogo de modos de recepción (tabla reception_modes).
 */
class ReceptionModeModel extends Model
{
    protected $table          = 'reception_modes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['code', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Consulta base de la tabla del catálogo (DataTables).
     */
    public function dataTableQuery(): BaseBuilder
    {
        return $this->db->table($this->table)->where('deleted_at', null)->select('id, code, name, created_at', false);
    }

    /**
     * Indica si el código ya lo usa otro modo (ignora el indicado, al editar).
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

<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo genérico de los catálogos (id, name y fechas): Extorsiones, Heridos, Detenidos y Corporación del incidente.
 * La tabla se elige con forTable(); las claves y títulos están en App\Libraries\ExtortionCatalogs.
 */
class CatalogModel extends Model
{
    protected $table          = 'phone_types';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Modelo del catálogo indicado (nombre de tabla).
     */
    public static function forTable(string $table): self
    {
        $model = new self();
        $model->setTable($table);

        return $model;
    }

    /**
     * Registros ordenados por nombre (para listas y selectores).
     *
     * @return list<array<string, mixed>>
     */
    public function listOrdered(): array
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }

    /**
     * Indica si ya hay otro registro con ese nombre (ignora el registro indicado, al editar).
     */
    public function nameTaken(string $name, ?int $ignoreId = null): bool
    {
        $query = $this->db->table($this->table)->where('deleted_at', null)->where('name', $name);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        return $query->countAllResults() > 0;
    }

    /**
     * Revisa todas las tablas que tienen esa columna (no solo extorsiones): un valor en uso no se elimina.
     */
    public function inUse(string $column, int $id): bool
    {
        $tables = $this->db->query(
            'SELECT DISTINCT TABLE_NAME AS table_name FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND COLUMN_NAME = ?',
            [$column],
        )->getResultArray();

        foreach ($tables as $row) {
            if ($this->db->table($row['table_name'])->where($column, $id)->countAllResults() > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Indica si el id existe en el catálogo.
     */
    public function exists(int $id): bool
    {
        return $this->db->table($this->table)->where('deleted_at', null)->where('id', $id)->countAllResults() > 0;
    }

}

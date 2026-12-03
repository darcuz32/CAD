<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use CodeIgniter\Database\BaseBuilder;

/**
 * Registros de un incidente que pueden pertenecer al base o a un hijo de despacho (columna dispatch_id).
 * El base ve solo los suyos (dispatch_id vacío); un hijo ve los del base y los propios.
 */
trait ScopedToDispatch
{
    /**
     * Agrega al builder el filtro de incidente y de visibilidad. El prefijo es el alias de la tabla (p. ej. "d.").
     */
    protected function whereVisible(BaseBuilder $builder, string $prefix, int $base, ?int $dispatch): BaseBuilder
    {
        $builder
            ->where($prefix . 'incident_id', $base)
            ->groupStart()->where($prefix . 'dispatch_id', null)->orWhere($prefix . 'dispatch_id', $dispatch)->groupEnd();

        // Borrado lógico: los registros eliminados siguen en la base de datos, pero no se muestran.
        if ($this->useSoftDeletes) {
            $builder->where($prefix . 'deleted_at', null);
        }

        return $builder;
    }

    /**
     * Cuenta los registros visibles para el base o el hijo, opcionalmente filtrados por columnas (p. ej. death_flag).
     *
     * @param array<string, mixed> $where
     */
    public function countVisible(int $base, ?int $dispatch, array $where = []): int
    {
        $builder = $this->db->table($this->table);

        foreach ($where as $column => $value) {
            $builder->where($column, $value);
        }

        return $this->whereVisible($builder, '', $base, $dispatch)->countAllResults();
    }
}

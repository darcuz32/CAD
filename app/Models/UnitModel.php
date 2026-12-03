<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

/**
 * Catálogo de unidades (tabla units). El código es el de la corporación + "-" + un consecutivo de 3 dígitos
 * que empieza en 001 para cada corporación.
 */
class UnitModel extends Model
{
    protected $table          = 'units';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['corporation_id', 'consecutive', 'code', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Unidades con el código y nombre de su corporación, ordenadas por corporación y consecutivo.
     *
     * @return list<array<string, mixed>>
     */
    public function listWithCorporation(): array
    {
        return $this->db->table('units u')->where('u.deleted_at', null)
            ->select('u.id, u.code, u.name, c.code AS corporation_code, c.name AS corporation_name', false)
            ->join('corporations c', 'c.id = u.corporation_id')
            ->orderBy('c.code', 'ASC')
            ->orderBy('u.consecutive', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Crea una unidad con el siguiente consecutivo de su corporación. El consecutivo se calcula dentro de una
     * transacción bloqueando las filas de la corporación, para que dos altas simultáneas no repitan código.
     *
     * @param array{id: int, code: string} $corporation
     *
     * @return array{id: int, code: string}
     *
     * @throws RuntimeException cuando la transacción no se completa
     */
    public function createForCorporation(array $corporation, string $name): array
    {
        $this->db->transStart();

        $next = (int) $this->db->query(
            'SELECT COALESCE(MAX(consecutive), 0) + 1 AS next FROM units WHERE corporation_id = ? FOR UPDATE',
            [$corporation['id']],
        )->getRow()->next;

        $code = $corporation['code'] . '-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);

        $this->insert([
            'corporation_id' => $corporation['id'],
            'consecutive'    => $next,
            'code'           => $code,
            'name'           => $name,
        ]);
        $id = (int) $this->getInsertID();

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            throw new RuntimeException('No se pudo crear la unidad. Intenta de nuevo.');
        }

        return ['id' => $id, 'code' => $code];
    }

    /**
     * Unidades de una corporación (o todas, si es null), ordenadas por código.
     *
     * @return list<array<string, mixed>>
     */
    public function forCorporation(?int $corporationId): array
    {
        $builder = $this->db->table($this->table)->where('deleted_at', null)->select('id, code, name')->orderBy('code', 'ASC');

        if ($corporationId !== null) {
            $builder->where('corporation_id', $corporationId);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Todas las unidades con su corporación, ordenadas por código.
     *
     * @return list<array<string, mixed>>
     */
    public function allOrdered(): array
    {
        return $this->db->table($this->table)->where('deleted_at', null)->select('id, corporation_id, code, name')->orderBy('code', 'ASC')->get()->getResultArray();
    }
}

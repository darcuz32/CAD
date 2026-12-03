<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Matriz de atención: una fila por cada par tipo de incidente - corporación (tabla attention_matrix).
 */
class AttentionMatrixModel extends Model
{
    protected $table          = 'attention_matrix';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['incident_type_id', 'corporation_id'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Filas de la matriz con el tipo y la corporación, ordenadas por tipo y corporación.
     *
     * @return list<array<string, mixed>>
     */
    public function groupedRows(): array
    {
        return $this->db->table('attention_matrix m')->where('m.deleted_at', null)
            ->select('m.incident_type_id, m.corporation_id, t.code AS type_code, t.name AS type_name, c.code AS corp_code, c.name AS corp_name')
            ->join('incident_types t', 't.id = m.incident_type_id')
            ->join('corporations c', 'c.id = m.corporation_id')
            ->orderBy('t.code', 'ASC')
            ->orderBy('c.code', 'ASC')
            ->get()->getResultArray();
    }

    public function typeHasMatrix(int $typeId): bool
    {
        return $this->db->table($this->table)->where('deleted_at', null)->where('incident_type_id', $typeId)->countAllResults() > 0;
    }

    /**
     * Corporaciones de un tipo con su código y nombre, para mostrarlas ya elegidas.
     *
     * @return list<array{id: int, code: string, name: string}>
     */
    public function corporationsFor(int $typeId): array
    {
        $rows = $this->db->table('attention_matrix m')->where('m.deleted_at', null)
            ->select('c.id, c.code, c.name')
            ->join('corporations c', 'c.id = m.corporation_id')
            ->where('m.incident_type_id', $typeId)
            ->orderBy('c.code', 'ASC')
            ->get()->getResultArray();

        return array_map(static fn (array $row): array => [
            'id'   => (int) $row['id'],
            'code' => $row['code'],
            'name' => $row['name'],
        ], $rows);
    }

    /**
     * @return list<int>
     */
    public function corporationIdsFor(int $typeId): array
    {
        $rows = $this->db->table($this->table)->where('deleted_at', null)->select('corporation_id')
            ->where('incident_type_id', $typeId)->orderBy('corporation_id')
            ->get()->getResultArray();

        return array_map('intval', array_column($rows, 'corporation_id'));
    }

    /**
     * Código y nombre de las corporaciones de un tipo (solo informativo, para el tab de incidentes).
     *
     * @return list<array<string, mixed>>
     */
    public function namesForType(int $typeId): array
    {
        return $this->db->table('attention_matrix m')->where('m.deleted_at', null)
            ->select('c.code, c.name')
            ->join('corporations c', 'c.id = m.corporation_id')
            ->where('m.incident_type_id', $typeId)
            ->orderBy('c.code', 'ASC')
            ->get()->getResultArray();
    }

    public function deleteForType(int $typeId): void
    {
        $this->db->table($this->table)->where('deleted_at', null)->where('incident_type_id', $typeId)->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Sustituye todas las corporaciones de un tipo por las indicadas, en una sola transacción.
     *
     * @param list<int> $ids
     *
     * @throws \RuntimeException cuando la transacción no se completa
     */
    public function replaceCorporations(int $typeId, array $ids): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->transStart();

        // Todas las filas del tipo, también las borradas: el par (tipo, corporación) es único en la base.
        $rows = [];

        foreach ($this->db->table($this->table)->where('incident_type_id', $typeId)->get()->getResultArray() as $row) {
            $rows[(int) $row['corporation_id']] = $row;
        }

        foreach ($rows as $corporationId => $row) {
            if ($row['deleted_at'] === null && ! in_array($corporationId, $ids, true)) {
                $this->db->table($this->table)->where('id', (int) $row['id'])->update(['deleted_at' => $now, 'updated_at' => $now]);
            }
        }

        foreach ($ids as $corporationId) {
            if (isset($rows[$corporationId])) {
                if ($rows[$corporationId]['deleted_at'] !== null) {
                    $this->db->table($this->table)->where('id', (int) $rows[$corporationId]['id'])->update(['deleted_at' => null, 'updated_at' => $now]);
                }

                continue;
            }

            $this->db->table($this->table)->insert([
                'incident_type_id' => $typeId,
                'corporation_id'   => $corporationId,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            throw new \RuntimeException('No se pudo guardar la matriz. Intenta de nuevo.');
        }
    }

    public function inMatrix(int $typeId, int $corporationId): bool
    {
        return $this->db->table($this->table)
            ->where('deleted_at', null)
            ->where('incident_type_id', $typeId)
            ->where('corporation_id', $corporationId)
            ->countAllResults() > 0;
    }

}

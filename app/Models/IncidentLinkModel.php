<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Incidentes ligados entre sí (tabla incident_links). La relación es bidireccional.
 */
class IncidentLinkModel extends Model
{
    protected $table          = 'incident_links';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Ids de los incidentes ligados con el indicado.
     *
     * @return list<int>
     */
    public function linkedIds(int $id): array
    {
        $links = $this->linkedQuery($id)->get()->getResultArray();

        return array_map(
            static fn (array $link): int => (int) $link['incident_a_id'] === $id ? (int) $link['incident_b_id'] : (int) $link['incident_a_id'],
            $links,
        );
    }

    public function countFor(int $id): int
    {
        return $this->linkedQuery($id)->countAllResults();
    }

    private function linkedQuery(int $id): \CodeIgniter\Database\BaseBuilder
    {
        return $this->db->table($this->table)
            ->where('deleted_at', null)
            ->groupStart()->where('incident_a_id', $id)->orWhere('incident_b_id', $id)->groupEnd();
    }

    /**
     * Indica si los dos incidentes ya están ligados (a y b en el orden guardado: a < b).
     */
    public function existsPair(int $a, int $b): bool
    {
        return $this->db->table($this->table)->where('incident_a_id', $a)->where('incident_b_id', $b)->where('deleted_at', null)->countAllResults() > 0;
    }

    /**
     * Liga dos incidentes y devuelve el id del vínculo.
     */
    public function insertLink(int $a, int $b, int $userId): int
    {
        $now = date('Y-m-d H:i:s');

        // Si el par se desligó antes (borrado lógico), se reactiva el mismo vínculo: el par es único en la base.
        $previous = $this->db->table($this->table)->where('incident_a_id', $a)->where('incident_b_id', $b)->get()->getRowArray();

        if ($previous !== null) {
            $this->db->table($this->table)->where('id', (int) $previous['id'])->update([
                'deleted_at' => null,
                'created_by' => $userId,
                'created_at' => $now,
            ]);

            return (int) $previous['id'];
        }

        $this->db->table($this->table)->insert([
            'incident_a_id' => $a,
            'incident_b_id' => $b,
            'created_by'    => $userId,
            'created_at'    => $now,
        ]);

        return (int) $this->db->insertID();
    }

    /**
     * El vínculo entre dos incidentes (a y b en orden), o null si no están ligados.
     *
     * @return array<string, mixed>|null
     */
    public function findPair(int $a, int $b): ?array
    {
        return $this->db->table($this->table)->where('incident_a_id', $a)->where('incident_b_id', $b)->where('deleted_at', null)->get()->getRowArray();
    }

    /**
     * Desliga el par marcándolo como eliminado (borrado lógico).
     */
    public function deletePair(int $a, int $b): void
    {
        $this->db->table($this->table)
            ->where('incident_a_id', $a)
            ->where('incident_b_id', $b)
            ->where('deleted_at', null)
            ->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }
}

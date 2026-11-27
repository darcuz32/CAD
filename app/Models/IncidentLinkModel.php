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
    protected $useSoftDeletes = false;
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
            ->groupStart()->where('incident_a_id', $id)->orWhere('incident_b_id', $id)->groupEnd();
    }

    /**
     * Indica si los dos incidentes ya están ligados (a y b en el orden guardado: a < b).
     */
    public function existsPair(int $a, int $b): bool
    {
        return $this->db->table($this->table)->where('incident_a_id', $a)->where('incident_b_id', $b)->countAllResults() > 0;
    }

    /**
     * Liga dos incidentes y devuelve el id del vínculo.
     */
    public function insertLink(int $a, int $b, int $userId): int
    {
        $this->db->table($this->table)->insert([
            'incident_a_id' => $a,
            'incident_b_id' => $b,
            'created_by'    => $userId,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

}

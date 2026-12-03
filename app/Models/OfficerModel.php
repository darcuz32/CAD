<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Catálogo de oficiales (tabla officers): personas de una corporación, con nombre y cargo.
 */
class OfficerModel extends Model
{
    protected $table          = 'officers';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['corporation_id', 'first_name', 'paternal_surname', 'maternal_surname', 'charge'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Oficiales con el código y nombre de su corporación, ordenados por corporación y apellido.
     *
     * @return list<array<string, mixed>>
     */
    public function listWithCorporation(): array
    {
        return $this->db->table('officers o')->where('o.deleted_at', null)
            ->select('o.id, o.first_name, o.paternal_surname, o.maternal_surname, o.charge, c.code AS corporation_code, c.name AS corporation_name', false)
            ->join('corporations c', 'c.id = o.corporation_id')
            ->orderBy('c.code', 'ASC')
            ->orderBy('o.paternal_surname', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Un oficial con detenidos registrados no se elimina.
     */
    public function hasDetainees(int $id): bool
    {
        return $this->db->table('detainees')->where('officer_id', $id)->countAllResults() > 0;
    }

    /**
     * Oficiales para el selector (con el código de su corporación), ordenados por nombre.
     *
     * @return list<array<string, mixed>>
     */
    public function listForSelect(): array
    {
        return $this->db->table('officers o')->where('o.deleted_at', null)
            ->select('o.id, o.first_name, o.paternal_surname, o.maternal_surname, o.charge, c.code AS corp', false)
            ->join('corporations c', 'c.id = o.corporation_id')
            ->orderBy('o.first_name', 'ASC')
            ->get()->getResultArray();
    }

}

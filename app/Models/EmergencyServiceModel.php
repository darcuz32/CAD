<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

/**
 * Catálogo de servicios de emergencia (tabla emergency_services).
 */
class EmergencyServiceModel extends Model
{
    protected $table          = 'emergency_services';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['phone', 'name'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Consulta base de la tabla del catálogo (DataTables).
     */
    public function dataTableQuery(): BaseBuilder
    {
        return $this->db->table($this->table)->where('deleted_at', null)->select('id, phone, name, created_at', false);
    }

    /**
     * Un servicio con usuarios o incidentes asociados no se elimina.
     */
    public function hasUsersOrIncidents(int $id): bool
    {
        $users     = $this->db->table('users')->where('emergency_service_id', $id)->countAllResults();
        $incidents = $this->db->table('incidents')->where('emergency_service_id', $id)->countAllResults();

        return $users > 0 || $incidents > 0;
    }
}

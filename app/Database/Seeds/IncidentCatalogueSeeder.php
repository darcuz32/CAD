<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Datos iniciales de la app: catálogos, servicios, corporaciones, tipos de incidente con su matriz,
 * 50 unidades por corporación y usuarios (uno por rol, y uno de despachador y coordinador por corporación).
 *
 * Contraseña de los usuarios iniciales: Demo12345! (cámbiala al primer uso).
 */
class IncidentCatalogueSeeder extends Seeder
{
    private const PASSWORD = 'Demo12345!';
    private const UNITS_PER_CORPORATION = 50;

    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // Catálogos con sus ids originales
        foreach (CatalogData::TABLES as $table => $rows) {
            if ($rows !== [] && $this->db->table($table)->countAllResults() === 0) {
                $this->db->table($table)->insertBatch($rows);
            }
        }

        $serviceId = (int) $this->db->table('emergency_services')->orderBy('id', 'ASC')->get()->getRow('id');

        // Servicios de corporación (incident_services)
        $serviceIds = [];
        foreach (IncidentCatalogueData::DATA['services'] as $service) {
            $this->db->table('incident_services')->insert(['name' => $service['name'], 'created_at' => $now]);
            $serviceIds[$service['name']] = (int) $this->db->insertID();
        }

        // Corporaciones
        $corporationIds = [];
        foreach (IncidentCatalogueData::DATA['corporations'] as $corporation) {
            $this->db->table('corporations')->insert([
                'code'       => $corporation['code'],
                'name'       => $corporation['service_name'],
                'service_id' => $serviceIds[$corporation['service_name']] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $corporationIds[$corporation['code']] = (int) $this->db->insertID();
        }

        // Tipos de incidente y matriz de atención
        foreach (IncidentCatalogueData::DATA['types'] as $type) {
            $this->db->table('incident_types')->insert(['code' => $type['code'], 'name' => $type['name'], 'created_at' => $now]);
            $typeId = (int) $this->db->insertID();

            foreach ($type['corps'] as $code) {
                $this->db->table('attention_matrix')->insert([
                    'incident_type_id' => $typeId,
                    'corporation_id'   => $corporationIds[$code],
                    'created_at'       => $now,
                ]);
            }
        }

        // Unidades: 50 por corporación
        foreach ($corporationIds as $code => $corporationId) {
            $batch = [];
            for ($n = 1; $n <= self::UNITS_PER_CORPORATION; $n++) {
                $batch[] = [
                    'corporation_id' => $corporationId,
                    'consecutive'    => $n,
                    'code'           => $code . '-' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                    'name'           => 'Unidad ' . $n . ' de ' . $code,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
            }
            $this->db->table('units')->insertBatch($batch);
        }

        // Usuarios por rol
        $userAdmin = service('userAdmin');
        $rbac      = service('rbac');

        $global = [
            'superadmin.demo' => 'superadmin',
            'admin.demo'      => 'admin',
            'operador.demo'   => 'operador',
        ];

        // El primer superadmin se crea como en el comando de administrador: primero sin rol por defecto
        // (el servicio de usuarios exige que ya exista quien gestione roles).
        $users = model(\App\Models\UserModel::class);
        $first = new \CodeIgniter\Shield\Entities\User(['username' => 'superadmin.demo', 'password' => self::PASSWORD]);
        $users->save($first);
        $superId = (int) $users->getInsertID();
        $users->findById($superId)->activate();
        $users->setAssignments($superId, $serviceId, null);
        $rbac->setUserAccess($superId, ['superadmin'], []);

        unset($global['superadmin.demo']);

        // El supervisor no pertenece a un servicio de emergencia: ve los incidentes de todos.
        $supervisor = new \CodeIgniter\Shield\Entities\User(['username' => 'supervisor.demo', 'password' => self::PASSWORD]);
        $users->save($supervisor);
        $supervisorId = (int) $users->getInsertID();
        $users->findById($supervisorId)->activate();
        $users->setAssignments($supervisorId, null, null);
        $rbac->setUserAccess($supervisorId, ['supervisor'], []);
        foreach ($global as $username => $role) {
            $id = $userAdmin->create($username, self::PASSWORD, $serviceId, null);
            $rbac->setUserAccess($id, [$role], []);
        }

        // Despachador y coordinador de cada corporación
        foreach ($corporationIds as $code => $corporationId) {
            foreach (['despachador', 'coordinador'] as $role) {
                $username = $role . '.' . strtolower($code);
                $id       = $userAdmin->create($username, self::PASSWORD, $serviceId, $corporationId);
                $rbac->setUserAccess($id, [$role], []);
            }
        }
    }
}

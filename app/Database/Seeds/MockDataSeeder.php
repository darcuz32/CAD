<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Datos de prueba: servicios, corporaciones, unidades, oficiales, catálogos, usuarios, matriz e incidentes
 * en distintos estados (capturando, pendiente con hijos, activo, cancelado, cerrado).
 *
 * Requiere InitialStateSeeder (roles). Todos los usuarios de prueba tienen la contraseña: Demo12345!
 * Se ejecuta con: php spark db:seed MockDataSeeder
 */
class MockDataSeeder extends Seeder
{
    private const PASSWORD = 'Demo12345!';

    private string $now;

    public function run(): void
    {
        $this->now = date('Y-m-d H:i:s');

        $this->emergencyServices();
        $corporations = $this->corporations();
        $this->units($corporations);
        $this->officers($corporations);
        $this->catalogs();
        $this->incidentTypesAndMatrix($corporations);

        $users = $this->users($corporations);
        $this->incidents($users, $corporations);
    }

    private function emergencyServices(): void
    {
        $this->db->table('emergency_services')->insertBatch([
            ['phone' => '911', 'name' => 'Servicio de emergencia Monclova', 'created_at' => $this->now, 'updated_at' => $this->now],
            ['phone' => '089', 'name' => 'Servicio de emergencia Saltillo', 'created_at' => $this->now, 'updated_at' => $this->now],
        ]);
    }

    /**
     * @return array<string, int> código => id
     */
    private function corporations(): array
    {
        $rows = [
            ['code' => 'BOM', 'name' => 'Bomberos'],
            ['code' => 'PCS', 'name' => 'Protección Civil'],
            ['code' => 'TRN', 'name' => 'Tránsito'],
        ];

        $ids = [];

        foreach ($rows as $row) {
            $this->db->table('corporations')->insert($row + ['created_at' => $this->now, 'updated_at' => $this->now]);
            $ids[$row['code']] = (int) $this->db->insertID();
        }

        return $ids;
    }

    /**
     * @param array<string, int> $corporations
     */
    private function units(array $corporations): void
    {
        foreach ($corporations as $code => $corporationId) {
            for ($n = 1; $n <= 2; $n++) {
                $this->db->table('units')->insert([
                    'corporation_id' => $corporationId,
                    'consecutive'    => $n,
                    'code'           => $code . '-' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                    'name'           => "Unidad {$n} de {$code}",
                    'created_at'     => $this->now,
                    'updated_at'     => $this->now,
                ]);
            }
        }
    }

    /**
     * @param array<string, int> $corporations
     */
    private function officers(array $corporations): void
    {
        foreach ($corporations as $code => $corporationId) {
            $this->db->table('officers')->insert([
                'corporation_id'   => $corporationId,
                'first_name'       => 'Oficial',
                'paternal_surname' => $code,
                'maternal_surname' => 'Demo',
                'charge'           => 'Comandante',
                'created_at'       => $this->now,
                'updated_at'       => $this->now,
            ]);
        }
    }

    /**
     * Catálogos de solo nombre (y modos de recepción, que tienen código).
     */
    private function catalogs(): void
    {
        $names = [
            'phone_types'      => ['Celular', 'Fijo', 'Desconocido'],
            'contact_means'    => ['Llamada', 'Mensaje', 'Redes sociales'],
            'extortion_types'  => ['Cobro de piso', 'Secuestro exprés', 'Amenaza'],
            'identities'       => ['Grupo delictivo', 'Particular', 'Autoridad falsa'],
            'delivered_goods'  => ['Efectivo', 'Transferencia', 'Vehículo'],
            'injury_causes'    => ['Arma de fuego', 'Arma blanca', 'Accidente vial'],
            'person_types'     => ['Víctima', 'Probable responsable', 'Testigo'],
            'custodies'        => ['Sin custodia', 'Bajo custodia'],
            'weapons'          => ['Arma de fuego', 'Arma blanca', 'Ninguna'],
            'injury_roles'     => ['Conductor', 'Peatón', 'Pasajero'],
            'injuries'         => ['Herida leve', 'Herida grave', 'Sin lesión'],
            'illnesses'        => ['Ninguna', 'Diabetes', 'Hipertensión'],
            'schooling_levels' => ['Primaria', 'Secundaria', 'Bachillerato', 'Licenciatura'],
            'occupations'      => ['Empleado', 'Comerciante', 'Estudiante', 'Sin ocupación'],
            'countries'        => ['México', 'Estados Unidos', 'Guatemala'],
            'marital_statuses' => ['Soltero', 'Casado', 'Unión libre', 'Divorciado'],
            'incident_services' => ['Atención inmediata', 'Programado'],
            'zones'            => ['Zona Centro', 'Zona Norte', 'Zona Sur'],
            'subzones'         => ['Subzona 1', 'Subzona 2'],
            'zc_codes'         => ['ZC-01', 'ZC-02'],
            'cancel_reasons'   => ['Falsa alarma', 'Duplicado', 'Error de captura'],
            'close_reasons'    => ['Atendido', 'Sin novedad', 'Trasladado a otra corporación'],
        ];

        foreach ($names as $table => $list) {
            $rows = array_map(fn (string $name): array => ['name' => $name, 'created_at' => $this->now, 'updated_at' => $this->now], $list);
            $this->db->table($table)->insertBatch($rows);
        }

        $this->db->table('reception_modes')->insertBatch([
            ['code' => '01', 'name' => 'Llamada al 911', 'created_at' => $this->now, 'updated_at' => $this->now],
            ['code' => '02', 'name' => 'Botón de pánico', 'created_at' => $this->now, 'updated_at' => $this->now],
            ['code' => '03', 'name' => 'Presencial', 'created_at' => $this->now, 'updated_at' => $this->now],
        ]);
    }

    /**
     * Tipos de incidente y subtipos, y la matriz: el tipo 01 va a BOM y PCS; el 02 a TRN; el 03 no tiene matriz.
     *
     * @param array<string, int> $corporations
     */
    private function incidentTypesAndMatrix(array $corporations): void
    {
        $types = [
            '01' => ['Robo', [['01.01', 'Robo a casa habitación'], ['01.02', 'Robo de vehículo']]],
            '02' => ['Accidente vial', [['02.01', 'Choque sin lesionados'], ['02.02', 'Choque con lesionados']]],
            '03' => ['Incendio', [['03.01', 'Incendio de pastizal'], ['03.02', 'Incendio de vivienda']]],
        ];

        foreach ($types as $code => [$name, $subtypes]) {
            $this->db->table('incident_types')->insert(['code' => $code, 'name' => $name, 'created_at' => $this->now, 'updated_at' => $this->now]);
            $typeId = (int) $this->db->insertID();

            foreach ($subtypes as [$subCode, $subName]) {
                $this->db->table('incident_subtypes')->insert([
                    'incident_type_id' => $typeId,
                    'code'             => $subCode,
                    'name'             => $subName,
                    'created_at'       => $this->now,
                    'updated_at'       => $this->now,
                ]);
            }
        }

        $matrix = [['01', 'BOM'], ['01', 'PCS'], ['02', 'TRN']];

        foreach ($matrix as [$typeCode, $corpCode]) {
            $typeId = (int) $this->db->table('incident_types')->where('code', $typeCode)->get()->getRow('id');
            $this->db->table('attention_matrix')->insert([
                'incident_type_id' => $typeId,
                'corporation_id'   => $corporations[$corpCode],
                'created_at'       => $this->now,
                'updated_at'       => $this->now,
            ]);
        }
    }

    /**
     * @param array<string, int> $corporations
     *
     * @return array<string, int> nombre de usuario => id
     */
    private function users(array $corporations): array
    {
        $userAdmin = service('userAdmin');
        $rbac      = service('rbac');
        $serviceId = (int) $this->db->table('emergency_services')->where('phone', '911')->get()->getRow('id');

        $ids = [];

        // Superadmin de prueba (el que gestiona roles desde el inicio).
        // Igual que app:create-admin: el primer usuario se crea sin rol y activo; luego recibe el rol superadmin.
        $users = auth()->getProvider();
        $first = new \App\Entities\User(['username' => 'superadmin.demo', 'password' => self::PASSWORD]);
        $users->save($first);
        $first = $users->findById($users->getInsertID());
        $first->activate();
        $ids['superadmin.demo'] = (int) $first->id;
        $rbac->setUserAccess($ids['superadmin.demo'], ['superadmin'], []);

        // El administrador nace con el rol Operador (necesita servicio); luego se cambian sus roles y se quita el servicio.
        $ids['admin.demo'] = $userAdmin->create('admin.demo', self::PASSWORD, $serviceId, null);
        $rbac->setUserAccess($ids['admin.demo'], ['admin'], []);
        $this->db->table('users')->where('id', $ids['admin.demo'])->update(['emergency_service_id' => null]);

        $ids['operador.demo'] = $userAdmin->create('operador.demo', self::PASSWORD, $serviceId, null);

        $ids['despachador.bom'] = $userAdmin->create('despachador.bom', self::PASSWORD, $serviceId, $corporations['BOM']);
        $rbac->setUserAccess($ids['despachador.bom'], ['despachador'], []);

        $ids['despachador.pcs'] = $userAdmin->create('despachador.pcs', self::PASSWORD, $serviceId, $corporations['PCS']);
        $rbac->setUserAccess($ids['despachador.pcs'], ['despachador'], []);

        return $ids;
    }

    /**
     * Incidentes de prueba en distintos estados, con su flujo real de captura, despacho y avisos.
     *
     * @param array<string, int> $users
     * @param array<string, int> $corporations
     */
    private function incidents(array $users, array $corporations): void
    {
        $operator = $users['operador.demo'];
        $admin    = $users['admin.demo'];
        $bom      = $users['despachador.bom'];
        $pcs      = $users['despachador.pcs'];

        $typeRobo    = $this->idOf('incident_types', 'code', '01');
        $typeAccident = $this->idOf('incident_types', 'code', '02');
        $typeFire    = $this->idOf('incident_types', 'code', '03');
        $subRobo     = $this->idOf('incident_subtypes', 'code', '01.01');
        $subAccident = $this->idOf('incident_subtypes', 'code', '02.02');
        $subFire     = $this->idOf('incident_subtypes', 'code', '03.02');
        $mode911     = $this->idOf('reception_modes', 'code', '01');
        $cancelReason = $this->firstId('cancel_reasons');
        $closeReason  = $this->firstId('close_reasons');

        $incidents = service('incidentService');

        // 1. Capturando (sin terminar), con una nota, una extorsión y un vínculo.
        $draft = $incidents->createDraft($operator, null);
        $incidents->addNote($draft['id'], 'Llamada en curso, se espera ubicación.', $operator);
        $incidents->addExtortion($draft['id'], $this->extortionInput(), $operator);

        // 2. Pendiente con hijos de la matriz (BOM y PCS). Un hijo tomado por BOM con unidad, notas y un herido.
        $robo = $incidents->createDraft($operator, null);
        $incidents->save($robo['id'], $this->captureInput($typeRobo, $subRobo, $mode911), $operator);
        $bomChild = $this->childOf($robo['id'], $corporations['BOM']);
        $pcsChild = $this->childOf($robo['id'], $corporations['PCS']);
        $incidents->addNote($robo['id'], 'Nota del incidente base, visible para todos los hijos.', $operator);
        $incidents->takeDispatch($bomChild, $bom);
        $incidents->addNote($robo['id'], 'Nota del hijo BOM.', $bom, $bomChild);
        $assignment = $incidents->assignUnit($bomChild, $this->firstId('units', 'code', 'BOM-001'), $this->localNow(-60), '', $bom);
        $incidents->addUnitAssignmentNote($bomChild, $assignment, 'Unidad en camino al lugar.', $bom);
        $incidents->addInjured($robo['id'], $this->injuredInput(), $bom, $bomChild);
        $incidents->takeDispatch($pcsChild, $pcs);
        $incidents->closeDispatch($pcsChild, $closeReason, $pcs);

        // 3. Accidente: matriz TRN; un hijo cancelado por error de captura, cancelado por el operador.
        $accident = $incidents->createDraft($operator, null);
        $incidents->save($accident['id'], $this->captureInput($typeAccident, $subAccident, $mode911), $operator);
        $trnChild = $this->childOf($accident['id'], $corporations['TRN']);
        $incidents->cancelDispatch($trnChild, $this->firstId('cancel_reasons', 'name', 'Error de captura'), $operator);

        // 4. Incendio sin matriz: se despacha el incidente base y el administrador agrega TRN (hijo inmediato).
        $fire = $incidents->createDraft($operator, null);
        $incidents->save($fire['id'], $this->captureInput($typeFire, $subFire, $mode911), $operator);
        $incidents->addCorporation($fire['id'], $corporations['TRN'], $admin, true);
        $incidents->addMissingPerson($fire['id'], ['first_name' => 'Juan', 'paternal_surname' => 'Pérez', 'sex' => 'Masculino', 'age' => '61', 'last_seen' => 'Casa, 10:30'], $operator);

        // 5. Robo con corporación adicional guardada como borrador antes de terminar la captura (PCS no está en la matriz de otro tipo).
        $withDraft = $incidents->createDraft($operator, null);
        $incidents->addCorporation($withDraft['id'], $corporations['TRN'], $operator, false);
        $incidents->save($withDraft['id'], $this->captureInput($typeRobo, $subRobo, $mode911), $operator);

        // Ligado: el capturando con el pendiente con hijos.
        $incidents->linkIncidents($draft['id'], $robo['id'], $operator);
        $incidents->addVehicle($robo['id'], ['plate' => 'ABC-123', 'plate_state' => 'Coahuila', 'brand' => 'Nissan', 'model' => 'Versa', 'year' => '2019', 'color' => 'Gris'], $bom, $bomChild);
    }

    private function localNow(int $minutes): string
    {
        // Hora de la región (la misma que espera el servicio), no la del servidor.
        return region_datetime(gmdate('Y-m-d H:i:s', time() + $minutes * 60), 'Y-m-d\TH:i');
    }

    /**
     * @return array<string, mixed>
     */
    private function captureInput(int $typeId, int $subtypeId, int $modeId): array
    {
        return [
            'called_time'         => null,
            'incident_type_id'    => $typeId,
            'incident_subtype_id' => $subtypeId,
            'priority'            => 2,
            'reception_mode_id'   => $modeId,
            'relevant'            => true,
            'reviewed'            => false,
            'happening'           => true,
            'actual_at'           => date('Y-m-d H:i:s', strtotime('-20 minutes')),
            'location'            => [
                'location' => 'Av. Juárez 120', 'cross_streets' => 'Hidalgo y Morelos', 'municipality' => 'Monclova',
                'neighborhood' => 'Centro', 'locality' => 'Monclova', 'state' => 'Coahuila', 'reference' => 'Frente al parque',
                'latitude' => '26.9006', 'longitude' => '-101.4236',
            ],
            'service_id'          => null,
            'zone_id'             => null,
            'subzone_id'          => null,
            'zc_id'               => null,
            'patrol_flag'         => false,
            'corporation_notice'  => '',
            'notice_flag'         => false,
            'dl_flag'             => false,
            'cameras_flag'        => true,
            'corporation_id'      => null,
            'reporter'            => [
                'reporter_first_name' => 'María', 'reporter_paternal_surname' => 'López', 'reporter_age' => '40',
                'reporter_sex' => 'Femenino', 'reporter_phone' => '8661234567', 'reporter_address' => 'Calle 5 #10',
                'reporter_city' => 'Monclova', 'reporter_municipality' => 'Monclova', 'reporter_state' => 'Coahuila',
                'reporter_country' => 'México', 'reporter_nationality' => 'Mexicana',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function extortionInput(): array
    {
        return [
            'occurred_at' => $this->localNow(-45), 'phone_number' => '8669998877',
            'phone_type_id' => (string) $this->firstId('phone_types', 'name', 'Celular'),
            'contact_means_id' => (string) $this->firstId('contact_means', 'name', 'Llamada'), 'contact_other' => '',
            'extortion_type_id' => (string) $this->firstId('extortion_types', 'name', 'Cobro de piso'), 'extortion_other' => '',
            'identity_id' => (string) $this->firstId('identities', 'name', 'Grupo delictivo'), 'identity_other' => '',
            'criminal_group' => 'Grupo no identificado', 'delivered_good_id' => (string) $this->firstId('delivered_goods', 'name', 'Efectivo'),
            'goods_value' => '5000', 'bank' => '', 'account_number' => '', 'complainant' => 'Comerciante local',
            'age' => '45', 'sex' => 'Masculino', 'state' => 'Coahuila', 'municipality' => 'Monclova',
            'narrative' => 'Llamada solicitando pago semanal; se pide reunión en el lugar.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function injuredInput(): array
    {
        return [
            'cause_id' => (string) $this->firstId('injury_causes', 'name', 'Accidente vial'),
            'description' => 'Lesionado al salir de la unidad.', 'unit' => 'U-1', 'base' => 'Base Centro',
            'injured_first_name' => 'Luis', 'injured_paternal_surname' => 'Ramírez', 'injured_maternal_surname' => 'Soto',
            'injured_address' => 'Calle 3 #8', 'doctor_first_name' => '', 'doctor_paternal_surname' => '', 'doctor_maternal_surname' => '',
            'paramedic_first_name' => '', 'paramedic_paternal_surname' => '', 'paramedic_maternal_surname' => '',
            'person_type_id' => (string) $this->firstId('person_types', 'name', 'Víctima'),
            'custody_id' => '', 'weapon_id' => '', 'age' => '34',
            'role_id' => (string) $this->firstId('injury_roles', 'name', 'Conductor'),
            'injury_id' => (string) $this->firstId('injuries', 'name', 'Herida leve'), 'illness_id' => '',
            'transfer' => 'Hospital General', 'report' => '', 'sex' => 'Masculino',
            'transfer_started_at' => $this->localNow(-30), 'hospital_arrival_at' => $this->localNow(-15), 'transfer_reason' => 'Atención médica',
            'result_flag' => '1', 'death_flag' => '', 'drugs_flag' => '', 'alcohol_flag' => '1',
        ];
    }

    private function idOf(string $table, string $column, string $value): int
    {
        return (int) $this->db->table($table)->where($column, $value)->get()->getRow('id');
    }

    private function firstId(string $table, ?string $column = null, ?string $value = null): int
    {
        $builder = $this->db->table($table);

        if ($column !== null) {
            $builder->where($column, $value);
        }

        return (int) $builder->orderBy('id', 'ASC')->get()->getRow('id');
    }

    /**
     * El hijo de un base para una corporación (el que creó la matriz o el borrador).
     */
    private function childOf(int $baseId, int $corporationId): int
    {
        return (int) $this->db->table('incident_dispatches')
            ->where('base_incident_id', $baseId)
            ->where('corporation_id', $corporationId)
            ->get()->getRow('id');
    }
}

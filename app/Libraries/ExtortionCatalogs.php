<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Catálogos de la entidad Extorsiones: clave de la URL, tabla, título y columna que los usa en extortions.
 */
final class ExtortionCatalogs
{
    public const CATALOGS = [
        'phone-types'     => ['table' => 'phone_types', 'title' => 'Tipos de teléfono', 'column' => 'phone_type_id'],
        'contact-means'   => ['table' => 'contact_means', 'title' => 'Medios de contacto', 'column' => 'contact_means_id'],
        'extortion-types' => ['table' => 'extortion_types', 'title' => 'Tipos de extorsión', 'column' => 'extortion_type_id'],
        'identities'      => ['table' => 'identities', 'title' => 'Identidades', 'column' => 'identity_id'],
        'delivered-goods' => ['table' => 'delivered_goods', 'title' => 'Bienes entregados', 'column' => 'delivered_good_id'],
        // Heridos
        'injury-causes'   => ['table' => 'injury_causes', 'title' => 'Causas', 'column' => 'cause_id'],
        'person-types'    => ['table' => 'person_types', 'title' => 'Tipos de persona', 'column' => 'person_type_id'],
        'custodies'       => ['table' => 'custodies', 'title' => 'Custodias', 'column' => 'custody_id'],
        'weapons'         => ['table' => 'weapons', 'title' => 'Armas', 'column' => 'weapon_id'],
        'injury-roles'    => ['table' => 'injury_roles', 'title' => 'Roles', 'column' => 'role_id'],
        'injuries'        => ['table' => 'injuries', 'title' => 'Lesiones', 'column' => 'injury_id'],
        'illnesses'       => ['table' => 'illnesses', 'title' => 'Enfermedades', 'column' => 'illness_id'],
        // Detenidos
        'schooling-levels' => ['table' => 'schooling_levels', 'title' => 'Escolaridades', 'column' => 'schooling_id'],
        'occupations'      => ['table' => 'occupations', 'title' => 'Ocupaciones', 'column' => 'occupation_id'],
        'countries'        => ['table' => 'countries', 'title' => 'Países', 'column' => 'origin_country_id'],
        'marital-statuses' => ['table' => 'marital_statuses', 'title' => 'Estados civiles', 'column' => 'marital_status_id'],
        // Corporación del incidente
        'incident-services' => ['table' => 'incident_services', 'title' => 'Servicios', 'column' => 'service_id'],
        'zones'             => ['table' => 'zones', 'title' => 'Zonas', 'column' => 'zone_id'],
        'subzones'          => ['table' => 'subzones', 'title' => 'Subzonas', 'column' => 'subzone_id'],
        'zc-codes'          => ['table' => 'zc_codes', 'title' => 'ZC', 'column' => 'zc_id'],
        'cancel-reasons'    => ['table' => 'cancel_reasons', 'title' => 'Motivos de cancelación', 'column' => 'cancel_reason_id'],
        'close-reasons'     => ['table' => 'close_reasons', 'title' => 'Motivos de cierre', 'column' => 'close_reason_id'],
        // Vehículos
        'vehicle-plate-states' => ['table' => 'vehicle_plate_states', 'title' => 'Estados que emiten la placa', 'column' => 'plate_state_id'],
        'vehicle-types'        => ['table' => 'vehicle_types', 'title' => 'Tipos de vehículo', 'column' => 'vehicle_type_id'],
        'vehicle-brands'       => ['table' => 'vehicle_brands', 'title' => 'Marcas de vehículo', 'column' => 'brand_id'],
    ];

    /**
     * @return array{table: string, title: string, column: string}
     */
    public static function get(string $key): array
    {
        return self::CATALOGS[$key] ?? throw PageNotFoundException::forPageNotFound();
    }
}

<?php

declare(strict_types=1);

namespace App\Database\Seeds;

/**
 * Catálogos iniciales (valores de la base de datos al reiniciar). Cada tabla lista sus filas con su id.
 */
final class CatalogData
{
    /** @var array<string, list<array<string, mixed>>> */
    public const TABLES = array (
  'phone_types' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Celular',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Fijo',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Desconocido',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'contact_means' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Llamada',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Mensaje',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Redes sociales',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'extortion_types' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Cobro de piso',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Secuestro exprés',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Amenaza',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'identities' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Grupo delictivo',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Particular',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Autoridad falsa',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'delivered_goods' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Efectivo',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Transferencia',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Vehículo',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'injury_causes' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Arma de fuego',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Arma blanca',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Accidente vial',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'person_types' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Víctima',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Probable responsable',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Testigo',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'custodies' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Sin custodia',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Bajo custodia',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'weapons' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Arma de fuego',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Arma blanca',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Ninguna',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'injury_roles' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Conductor',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Peatón',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Pasajero',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'injuries' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Herida leve',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Herida grave',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Sin lesión',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'illnesses' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Ninguna',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Diabetes',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Hipertensión',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'schooling_levels' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Primaria',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Secundaria',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Bachillerato',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    3 => 
    array (
      'id' => '4',
      'name' => 'Licenciatura',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'occupations' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Empleado',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Comerciante',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Estudiante',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    3 => 
    array (
      'id' => '4',
      'name' => 'Sin ocupación',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'countries' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'México',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Estados Unidos',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Guatemala',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'marital_statuses' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Soltero',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Casado',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Unión libre',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    3 => 
    array (
      'id' => '4',
      'name' => 'Divorciado',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'cancel_reasons' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Falsa alarma',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Duplicado',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Error de captura',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'close_reasons' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Atendido',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Sin novedad',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Trasladado a otra corporación',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    3 => 
    array (
      'id' => '4',
      'name' => 'Duplicado',
      'created_at' => '2026-12-02 03:18:34',
      'updated_at' => NULL,
    ),
  ),
  'zones' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Zona Centro',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Zona Norte',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Zona Sur',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'subzones' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Subzona 1',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Subzona 2',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'zc_codes' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'ZC-01',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'ZC-02',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'reception_modes' => 
  array (
    0 => 
    array (
      'id' => '1',
      'code' => '01',
      'name' => 'Llamada al 911',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    1 => 
    array (
      'id' => '2',
      'code' => '02',
      'name' => 'Botón de pánico',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
    2 => 
    array (
      'id' => '3',
      'code' => '03',
      'name' => 'Presencial',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 05:34:46',
    ),
  ),
  'vehicle_plate_states' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Aguascalientes',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Baja California',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Baja California Sur',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    3 => 
    array (
      'id' => '4',
      'name' => 'Campeche',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    4 => 
    array (
      'id' => '5',
      'name' => 'Chiapas',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    5 => 
    array (
      'id' => '6',
      'name' => 'Chihuahua',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    6 => 
    array (
      'id' => '7',
      'name' => 'Ciudad de México',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    7 => 
    array (
      'id' => '8',
      'name' => 'Coahuila',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    8 => 
    array (
      'id' => '9',
      'name' => 'Colima',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    9 => 
    array (
      'id' => '10',
      'name' => 'Durango',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    10 => 
    array (
      'id' => '11',
      'name' => 'Guanajuato',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    11 => 
    array (
      'id' => '12',
      'name' => 'Guerrero',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    12 => 
    array (
      'id' => '13',
      'name' => 'Hidalgo',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    13 => 
    array (
      'id' => '14',
      'name' => 'Jalisco',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    14 => 
    array (
      'id' => '15',
      'name' => 'Estado de México',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    15 => 
    array (
      'id' => '16',
      'name' => 'Michoacán',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    16 => 
    array (
      'id' => '17',
      'name' => 'Morelos',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    17 => 
    array (
      'id' => '18',
      'name' => 'Nayarit',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    18 => 
    array (
      'id' => '19',
      'name' => 'Nuevo León',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    19 => 
    array (
      'id' => '20',
      'name' => 'Oaxaca',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    20 => 
    array (
      'id' => '21',
      'name' => 'Puebla',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    21 => 
    array (
      'id' => '22',
      'name' => 'Querétaro',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    22 => 
    array (
      'id' => '23',
      'name' => 'Quintana Roo',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    23 => 
    array (
      'id' => '24',
      'name' => 'San Luis Potosí',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    24 => 
    array (
      'id' => '25',
      'name' => 'Sinaloa',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    25 => 
    array (
      'id' => '26',
      'name' => 'Sonora',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    26 => 
    array (
      'id' => '27',
      'name' => 'Tabasco',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    27 => 
    array (
      'id' => '28',
      'name' => 'Tamaulipas',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    28 => 
    array (
      'id' => '29',
      'name' => 'Tlaxcala',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    29 => 
    array (
      'id' => '30',
      'name' => 'Veracruz',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    30 => 
    array (
      'id' => '31',
      'name' => 'Yucatán',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    31 => 
    array (
      'id' => '32',
      'name' => 'Zacatecas',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
  ),
  'vehicle_types' => 
  array (
    0 => 
    array (
      'id' => '1',
      'name' => 'Automóvil',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    1 => 
    array (
      'id' => '2',
      'name' => 'Camioneta',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    2 => 
    array (
      'id' => '3',
      'name' => 'Motocicleta',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    3 => 
    array (
      'id' => '4',
      'name' => 'Camión',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
    4 => 
    array (
      'id' => '5',
      'name' => 'Otro',
      'created_at' => '2026-12-01 20:50:52',
      'updated_at' => NULL,
    ),
  ),
  'vehicle_brands' => 
  array (
  ),
  'custom_formats' => 
  array (
    0 => 
    array (
      'id' => '1',
      'code' => 'incident-sheet',
      'name' => 'Ficha de incidente',
      'description' => 'Datos del incidente, ubicación, reportante, corporación y unidades asignadas.',
      'created_at' => '2026-12-02 02:43:46',
      'updated_at' => NULL,
    ),
  ),
  'emergency_services' => 
  array (
    0 => 
    array (
      'id' => '1',
      'phone' => '911',
      'name' => 'Servicio de emergencia',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 18:55:03',
    ),
    1 => 
    array (
      'id' => '2',
      'phone' => '089',
      'name' => 'Servicio de denuncias',
      'created_at' => '2026-11-26 05:34:46',
      'updated_at' => '2026-11-26 18:55:11',
    ),
  ),
);
}

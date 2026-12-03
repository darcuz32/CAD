<?php

declare(strict_types=1);

namespace App\Database\Seeds;

/**
 * Tipos de incidente, corporaciones y servicios del archivo "TIPOS DE INCIDENTE Y DIVISIONES 27ENE2026 SURESTE".
 * Cada tipo lista las corporaciones que lo atienden (la columna DIVISIONES es su cantidad).
 */
final class IncidentCatalogueData
{
    public const DATA = array (
  'services' => 
  array (
    0 => 
    array (
      'name' => 'FISCALIA',
      'letter' => 'F',
    ),
    1 => 
    array (
      'name' => 'BOMBEROS',
      'letter' => 'H',
    ),
    2 => 
    array (
      'name' => 'SEGURIDAD',
      'letter' => 'S',
    ),
    3 => 
    array (
      'name' => 'POLICIA ESTATAL',
      'letter' => 'PE',
    ),
    4 => 
    array (
      'name' => 'SEDENA',
      'letter' => 'SE',
    ),
    5 => 
    array (
      'name' => 'GUARDIA NACIONAL',
      'letter' => 'GN',
    ),
    6 => 
    array (
      'name' => 'MEDICO',
      'letter' => 'M',
    ),
    7 => 
    array (
      'name' => 'OTROS SERVICIOS',
      'letter' => 'OS',
    ),
    8 => 
    array (
      'name' => 'PROTECCION CIVIL',
      'letter' => 'PC',
    ),
    9 => 
    array (
      'name' => 'TRANSITO Y VIALIDAD',
      'letter' => 'T',
    ),
    10 => 
    array (
      'name' => 'FGE',
      'letter' => 'FGE',
    ),
  ),
  'corporations' => 
  array (
    0 => 
    array (
      'code' => 'FGE',
      'service_letter' => 'F',
      'service_name' => 'FISCALIA',
    ),
    1 => 
    array (
      'code' => 'HCB',
      'service_letter' => 'H',
      'service_name' => 'BOMBEROS',
    ),
    2 => 
    array (
      'code' => 'SPM',
      'service_letter' => 'S',
      'service_name' => 'SEGURIDAD',
    ),
    3 => 
    array (
      'code' => 'PE',
      'service_letter' => 'PE',
      'service_name' => 'POLICIA ESTATAL',
    ),
    4 => 
    array (
      'code' => 'SEDENA',
      'service_letter' => 'SE',
      'service_name' => 'SEDENA',
    ),
    5 => 
    array (
      'code' => 'GN',
      'service_letter' => 'GN',
      'service_name' => 'GUARDIA NACIONAL',
    ),
    6 => 
    array (
      'code' => 'CRUM',
      'service_letter' => 'M',
      'service_name' => 'MEDICO',
    ),
    7 => 
    array (
      'code' => 'C4',
      'service_letter' => 'OS',
      'service_name' => 'OTROS SERVICIOS',
    ),
    8 => 
    array (
      'code' => 'PC',
      'service_letter' => 'PC',
      'service_name' => 'PROTECCION CIVIL',
    ),
    9 => 
    array (
      'code' => 'TYV',
      'service_letter' => 'T',
      'service_name' => 'TRANSITO Y VIALIDAD',
    ),
    10 => 
    array (
      'code' => 'FGEGE',
      'service_letter' => 'FGE',
      'service_name' => 'FGE',
    ),
  ),
  'types' => 
  array (
    0 => 
    array (
      'code' => '1.4.06',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ARMA CONTUSA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    1 => 
    array (
      'code' => '2.4.11',
      'name' => 'ACCIDENTE DE MANIPULACIÓN Y/O DERRAME CON MATERIAL RADIOACTIVO',
      'corps' => 
      array (
        0 => 'HCB',
        1 => 'SPM',
        2 => 'PE',
        3 => 'FGE',
        4 => 'SEDENA',
        5 => 'GN',
        6 => 'CRUM',
      ),
    ),
    2 => 
    array (
      'code' => '3.4.16',
      'name' => 'ROBO A BANCO SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    3 => 
    array (
      'code' => '3.5.05',
      'name' => 'DIVULGACIÓN DE CONTENIDO SEXUAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'C4',
      ),
    ),
    4 => 
    array (
      'code' => 'SM10',
      'name' => 'SISMO-ÁRBOL LADEADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    5 => 
    array (
      'code' => 'TS2',
      'name' => 'TSUNAMI-VEHÍCULO VARADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    6 => 
    array (
      'code' => 'EV2',
      'name' => 'EVENTO VOLCÁNICO-CAÍDA DE FRAGMENTOS DE MATERIAL VOLCÁNICO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    7 => 
    array (
      'code' => '1.3.10',
      'name' => 'PERSONA(S) LESIONADA(S) POR CORRIENTE ELÉCTRICA/ELECTROCUTADO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'CRUM',
      ),
    ),
    8 => 
    array (
      'code' => '4.1.03',
      'name' => 'PERSONA EN SITUACIÓN DE CALLE',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    9 => 
    array (
      'code' => '5.1.08',
      'name' => 'LLAMADA DE FELICITACIÓN AL DESPACHO Y MONITOREO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    10 => 
    array (
      'code' => 'NF16',
      'name' => 'NEVADAS-ESCASEZ DE PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    11 => 
    array (
      'code' => '2.4.07',
      'name' => 'FUGAS Y DERRAMES DE SUSTANCIAS QUÍMICAS',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    12 => 
    array (
      'code' => '5.1.12',
      'name' => 'LLAMADA DE QUEJA POR DEMORA DEL RECURSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    13 => 
    array (
      'code' => 'TR8',
      'name' => 'TORNADOS- DAÑOS EN INFRAESTRUCTURA EDIFICIO-HOTELES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    14 => 
    array (
      'code' => 'TR16',
      'name' => 'TORNADOS-AFECTACIÓN AL SUMINISTRO DE AGUA POTABLE Y DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    15 => 
    array (
      'code' => '1.3.06',
      'name' => 'PERSONA(S) LESIONADA(S) POR OBJETO CONTUSO O CONTUNDENTE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'CRUM',
      ),
    ),
    16 => 
    array (
      'code' => '3.9.04',
      'name' => 'DENUNCIA DE CULTIVO-SEMBRADIO DE PLANTAS PSICOACTIVAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    17 => 
    array (
      'code' => '3.12.01',
      'name' => 'DAÑOS A LAS VÍAS DE COMUNICACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    18 => 
    array (
      'code' => 'SM18',
      'name' => 'SISMO-EVAUACIÓN- EDIFICIO DE GOBIERNO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    19 => 
    array (
      'code' => '5.1.04',
      'name' => 'LLAMADA DE PRUEBA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    20 => 
    array (
      'code' => 'NF12',
      'name' => 'NEVADAS-CAÍDAS Y LESIONES DE PERSONA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    21 => 
    array (
      'code' => '1.4.02',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ACCIDENTE EN MOTOCICLETA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    22 => 
    array (
      'code' => '3.4.12',
      'name' => 'SAQUEO DE ESTABLECIMIENTO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    23 => 
    array (
      'code' => '3.5.01',
      'name' => 'ACOSO SEXUAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    24 => 
    array (
      'code' => '1.3.02',
      'name' => 'PERSONA(S) LESIONADA(S) POR CAÍDA DE ESTRUCTURA O INMUEBLE',
      'corps' => 
      array (
        0 => 'CRUM',
        1 => 'PC',
      ),
    ),
    25 => 
    array (
      'code' => '2.4.15',
      'name' => 'EXPOSICIÓN A MATERIAL PELIGROSO O RADIOACTIVO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    26 => 
    array (
      'code' => '5.2.04',
      'name' => 'LLAMADAS DE BROMA NIÑOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    27 => 
    array (
      'code' => 'SM14',
      'name' => 'SISMO-POSTE LADEADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    28 => 
    array (
      'code' => 'TS6',
      'name' => 'TSUNAMI- DAÑOS EN INFRAESTRUCTURA CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    29 => 
    array (
      'code' => 'EV6',
      'name' => 'EVENTO VOLCÁNICO-ESTRUCTURA O EDIFICACIÓN EN RIESGO DE COLAPSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    30 => 
    array (
      'code' => '1.2.05',
      'name' => 'ACCIDENTE FERROVIARIO DE CARGA',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'GN',
      ),
    ),
    31 => 
    array (
      'code' => '1.3.14',
      'name' => 'PERSONA(S) LESIONADA(S) POR QUEMADURAS',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    32 => 
    array (
      'code' => '2.4.03',
      'name' => 'FUGA DE GAS EN TANQUE ESTACIONARIO',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    33 => 
    array (
      'code' => '3.4.08',
      'name' => 'ALLANAMIENTO DE MORADA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    34 => 
    array (
      'code' => '3.4.24',
      'name' => 'ROBO A INSTITUCIÓN PÚBLICA-GUBERNAMENTAL SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    35 => 
    array (
      'code' => '3.8.03',
      'name' => 'SUSTRACCIÓN DE MENORES DE EDAD O ADOLESCENTES POR PERSONA DESCONOCIDA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    36 => 
    array (
      'code' => '3.15.04',
      'name' => 'ALMACENAMIENTO ILEGAL DE COMBUSTIBLE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    37 => 
    array (
      'code' => '4.1.07',
      'name' => 'SOLICITUD DE APOYO VIAL POR EMBOTELLAMIENTO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    38 => 
    array (
      'code' => '4.1.23',
      'name' => 'VEHÍCULO A EXCESO DE VELOCIDAD O EN SENTIDO CONTRARIO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    39 => 
    array (
      'code' => 'TS20',
      'name' => 'TSUNAMI- PERSONA ARRASTRADA POR CORRIENTE DE AGUA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    40 => 
    array (
      'code' => 'TR4',
      'name' => 'TORNADOS-DESLAVES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    41 => 
    array (
      'code' => 'TR12',
      'name' => 'TORNADOS- PERSONA FALLECIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    42 => 
    array (
      'code' => '1.2.07',
      'name' => 'ACCIDENTE VEHICULAR MÚLTIPLE',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    43 => 
    array (
      'code' => '2.4.05',
      'name' => 'FUGA DE GAS NATURAL',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    44 => 
    array (
      'code' => '1.3.16',
      'name' => 'PERSONA(S) DE SEGURIDAD PÚBLICA LESIONADA POR ARMA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'CRUM',
      ),
    ),
    45 => 
    array (
      'code' => '3.3.02',
      'name' => 'ACOSO CIBERNÉTICO',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    46 => 
    array (
      'code' => '3.4.26',
      'name' => 'ROBO A ESCUELA SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    47 => 
    array (
      'code' => '3.8.05',
      'name' => 'CORRUPCIÓN DE PERSONAS MENORES DE EDAD O INCAPACES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    48 => 
    array (
      'code' => '4.1.09',
      'name' => 'SOLICITUD DE APOYO POR DETENCIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    49 => 
    array (
      'code' => '5.1.10',
      'name' => 'LLAMADA DE QUEJA AL DESPACHO Y MONITOREO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    50 => 
    array (
      'code' => 'SM40',
      'name' => 'SISMO-PERSONA ATRAPADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    51 => 
    array (
      'code' => 'TS22',
      'name' => 'TSUNAMI-PERSONA ATRAPADA EN ESCOMBROS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    52 => 
    array (
      'code' => '4.1.25',
      'name' => 'SOLICITUD DE APOYO POR ORDEN DE RESTRICCIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    53 => 
    array (
      'code' => 'TR14',
      'name' => 'TORNADOS-PERSONA ATRAPADA EN ESCOMBROS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    54 => 
    array (
      'code' => '1.3.04',
      'name' => 'PERSONA(S) LESIONADA(S) POR PROYECTIL DE ARMA DE FUEGO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'CRUM',
      ),
    ),
    55 => 
    array (
      'code' => '1.6.10',
      'name' => 'TLM-PARTO FORTUITO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    56 => 
    array (
      'code' => '3.4.38',
      'name' => 'ROBO EN TRANSPORTE ESCOLAR-INSTITUCIONAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    57 => 
    array (
      'code' => '3.9.02',
      'name' => 'TRÁFICO-TRASLADO DE DROGA O ESTUPEFACIENTES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    58 => 
    array (
      'code' => '5.2.06',
      'name' => 'LLAMADAS DE ACOSO-OBSCENAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    59 => 
    array (
      'code' => 'SM16',
      'name' => 'SISMO-CHOQUE CON LESIONADOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    60 => 
    array (
      'code' => 'TS4',
      'name' => 'TSUNAMI- COLAPSO DE PUENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    61 => 
    array (
      'code' => 'EV4',
      'name' => 'EVENTO VOLCÁNICO-EMISIÓN DE MAGMA-ERUPCIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    62 => 
    array (
      'code' => 'EV23',
      'name' => 'EVENTO VOLCÁNICO-ROBO A VEHÍCULO QUE TRANSPORTA VÍVERES Y PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    63 => 
    array (
      'code' => 'HT6',
      'name' => 'HURACANES- DAÑOS EN INFRAESTRUCTURA CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    64 => 
    array (
      'code' => 'PE4',
      'name' => 'CREDENCIAL APÓCRIFA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    65 => 
    array (
      'code' => '1.6.18',
      'name' => 'TLM-DESCOMPENSACIÓN DE LA DIABETES',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    66 => 
    array (
      'code' => '3.4.02',
      'name' => 'INTENTO DE FRAUDE',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    67 => 
    array (
      'code' => '3.11.07',
      'name' => 'ALMACENAMIENTO-VENTA DE ARMAS Y EXPLOSIVOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    68 => 
    array (
      'code' => '3.16.06',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE FETO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    69 => 
    array (
      'code' => '4.1.01',
      'name' => 'PERSONA ADULTA EXTRAVIADA-DESORIENTADA',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'SPM',
      ),
    ),
    70 => 
    array (
      'code' => '5.1.06',
      'name' => 'LLAMADA DE FELICITACIÓN AL SERVICIO EN CAMPO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    71 => 
    array (
      'code' => 'SM56',
      'name' => 'SISMO-ACCIDENTES AUTOMOVILÍSTICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    72 => 
    array (
      'code' => 'NF14',
      'name' => 'NEVADAS-AFECTACIÓN AL SUMINISTRO DE AGUA POTABLE Y DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    73 => 
    array (
      'code' => 'TR2',
      'name' => 'TORNADOS- COLAPSO DE ESTRUCTURA O EDIFICACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    74 => 
    array (
      'code' => '1.2.11',
      'name' => 'ACCIDENTE VOLCADURA',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'CRUM',
      ),
    ),
    75 => 
    array (
      'code' => '1.4.04',
      'name' => 'PERSONA(S) FALLECIDA(S) POR PROYECTIL DE ARMA DE FUEGO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    76 => 
    array (
      'code' => '1.4.20',
      'name' => 'PERSONA (S) FALLECIDA (S) POR CAUSA NATURAL- ENFERMEDAD PREVIA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    77 => 
    array (
      'code' => '2.3.05',
      'name' => 'CAÍDA, INCLINACIÓN O DESPRENDIMIENTO DE ANUNCIO O ESPECTACULAR',
      'corps' => 
      array (
        0 => 'PC',
        1 => 'SPM',
      ),
    ),
    78 => 
    array (
      'code' => '3.4.14',
      'name' => 'ROBO A NEGOCIO SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    79 => 
    array (
      'code' => '3.4.30',
      'name' => 'ROBO A TRANSEÚNTE CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    80 => 
    array (
      'code' => '3.5.03',
      'name' => 'HOSTIGAMIENTO SEXUAL-LABORAL',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    81 => 
    array (
      'code' => '3.16.10',
      'name' => 'NOTIFICACIÓN DE OLORES FÉTIDOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    82 => 
    array (
      'code' => 'SM7',
      'name' => 'SISMO-SOCAVÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    83 => 
    array (
      'code' => 'SM48',
      'name' => 'SISMO-ZONA SIN ENERGÍA ELÉCTRICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    84 => 
    array (
      'code' => '1.4.08',
      'name' => 'PERSONA(S)  FALLECIDA(S) EN VÍAS DE TRENES URBANOS-FERROCARRIL',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    85 => 
    array (
      'code' => '2.3.09',
      'name' => 'FALLA ELÉCTRICA-CORTOCIRCUITO',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    86 => 
    array (
      'code' => '2.4.13',
      'name' => 'TRANSPORTE CLANDESTINO O NEGLIGENTE DE SUSTANCIAS PELIGROSAS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    87 => 
    array (
      'code' => '3.4.18',
      'name' => 'ROBO A CUENTAHABIENTE Y/O TARJETAHABIENTE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    88 => 
    array (
      'code' => '3.5.07',
      'name' => 'VIOLENCIA CONTRA LOS DERECHOS REPRODUCTIVOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    89 => 
    array (
      'code' => 'OTR-4',
      'name' => 'SOLICITUD DE OTROS SERVICIOS Y ASISTENCIA PÚBLICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    90 => 
    array (
      'code' => 'SM12',
      'name' => 'SISMO-CAÍDA DE BARDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    91 => 
    array (
      'code' => 'HT2',
      'name' => 'HURACANES-VEHÍCULO VARADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    92 => 
    array (
      'code' => '3.4.34',
      'name' => 'ROBO DE MOTOCICLETA CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'C4',
      ),
    ),
    93 => 
    array (
      'code' => '5.2.02',
      'name' => 'LLAMADAS OFENSIVAS E INSULTOS NIÑOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    94 => 
    array (
      'code' => '1.2.03',
      'name' => 'ACCIDENTE DE AUTOTRANSPORTE DE CARGA',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    95 => 
    array (
      'code' => '1.3.12',
      'name' => 'PERSONA(S) LESIONADA(S) POR PICADURA DE ANIMAL DE PONZOÑA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    96 => 
    array (
      'code' => '2.4.01',
      'name' => 'OLOR A GAS-COMBUSTIBLE-QUÍMICOS',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    97 => 
    array (
      'code' => '3.4.06',
      'name' => 'DAÑOS A SISTEMA DE VIDEOVIGILANCIA DE SEGURIDAD PÚBLICA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    98 => 
    array (
      'code' => '3.4.22',
      'name' => 'ROBO A CASA HABITACIÓN SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    99 => 
    array (
      'code' => '3.8.01',
      'name' => 'ACOSO ESCOLAR (BULLYING)',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    100 => 
    array (
      'code' => '3.11.03',
      'name' => 'PORTACIÓN DE ARMA BLANCA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    101 => 
    array (
      'code' => '3.16.02',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE ARMA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    102 => 
    array (
      'code' => '4.1.05',
      'name' => 'PERSONA EN ACTITUD INUSUAL',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    103 => 
    array (
      'code' => '4.1.21',
      'name' => 'APOYO A OTRO ESTADO/ CENTRO DE COMANDO Y CONTROL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    104 => 
    array (
      'code' => 'NF18',
      'name' => 'NEVADAS- PERSONA FALLECIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    105 => 
    array (
      'code' => 'TR6',
      'name' => 'TORNADOS-CAÍDA DE POSTES Y/O CABLES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    106 => 
    array (
      'code' => 'TR10',
      'name' => 'TORNADOS- DAÑOS EN INFRAESTRUCTURA NEGOCIO-CENTRO COMERCIAL-MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    107 => 
    array (
      'code' => '2.3.01',
      'name' => 'DAÑO ESTRUCTURAL Y/O AGRIETAMIENTOS DE EDIFICACIONES',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    108 => 
    array (
      'code' => '2.4.09',
      'name' => 'ALMACENAMIENTO DE MATERIAL PARA PIROTECNIA',
      'corps' => 
      array (
        0 => 'PC',
        1 => 'PE',
        2 => 'SEDENA',
      ),
    ),
    109 => 
    array (
      'code' => '3.4.10',
      'name' => 'DESPOJO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    110 => 
    array (
      'code' => '3.8.09',
      'name' => 'PORNOGRAFÍA INFANTIL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    111 => 
    array (
      'code' => 'SM3',
      'name' => 'SISMO-DERRUMBE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    112 => 
    array (
      'code' => '3.15.02',
      'name' => 'TRANSPORTE ILEGAL DE COMBUSTIBLE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    113 => 
    array (
      'code' => 'SM44',
      'name' => 'SISMO-PERSONA LESIONADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    114 => 
    array (
      'code' => 'TS26',
      'name' => 'TSUNAMI- SAQUEOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    115 => 
    array (
      'code' => 'TR18',
      'name' => 'TORNADOS-ROBO A VEHÍCULO QUE TRANSPORTA VÍVERES Y PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    116 => 
    array (
      'code' => '1.3.08',
      'name' => 'PERSONA(S) LESIONADA(S) POR HERRAMIENTA O MAQUINARIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    117 => 
    array (
      'code' => '1.6.14',
      'name' => 'TLM-PARO CARDIORRESPIRATORIO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    118 => 
    array (
      'code' => '3.12.03',
      'name' => 'BLOQUEO DE CASETA DE PEAJE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    119 => 
    array (
      'code' => '5.1.02',
      'name' => 'LLAMADA INCOMPLETA - SIN DATOS SUFICIENTES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    120 => 
    array (
      'code' => 'SM52',
      'name' => 'SISMO-PERSONA FALLECIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    121 => 
    array (
      'code' => 'TS8',
      'name' => 'TSUNAMI- DAÑOS EN INFRAESTRUCTURA INSTITUCIONES PÚBLICAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    122 => 
    array (
      'code' => 'EV8',
      'name' => 'EVENTO VOLCÁNICO-DAÑOS EN INFRAESTRUCTURA NEGOCIO-CENTRO COMERCIAL-MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    123 => 
    array (
      'code' => 'NF10',
      'name' => 'NEVADAS-CAMINOS BLOQUEADOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    124 => 
    array (
      'code' => 'PE8',
      'name' => 'QUEMA DEL PAQUETE ELECTORAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    125 => 
    array (
      'code' => '1.6.17',
      'name' => 'TLM-HIPERGLUCEMIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    126 => 
    array (
      'code' => '3.4.01',
      'name' => 'ABUSO DE CONFIANZA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    127 => 
    array (
      'code' => '3.12.02',
      'name' => 'BLOQUEO O CORTE DE VÍAS DE COMUNICACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'TYV',
      ),
    ),
    128 => 
    array (
      'code' => '3.16.05',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE OBJETO SOSPECHOSO O PELIGROSO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    129 => 
    array (
      'code' => '5.1.05',
      'name' => 'SOLICITUD DE INFORMACIÓN POR CONTINGENCIA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    130 => 
    array (
      'code' => 'SM55',
      'name' => 'SISMO-AFECTACIÓN AL SUMINISTRO DE AGUA POTABLE Y DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    131 => 
    array (
      'code' => 'TS9',
      'name' => 'TSUNAMI- DAÑOS EN INFRAESTRUCTURA NEGOCIO-CENTRO COMERCIAL-MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    132 => 
    array (
      'code' => 'EV9',
      'name' => 'EVENTO VOLCÁNICO-DAÑOS EN INFRAESTRUCTURA CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    133 => 
    array (
      'code' => 'EV26',
      'name' => 'EVENTO VOLCÁNICO-SOLICITUD DE INFORMACIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    134 => 
    array (
      'code' => 'NF13',
      'name' => 'NEVADAS-HIPOTERMIA Y CONGELAMIENTO DE PERSONA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    135 => 
    array (
      'code' => 'PE9',
      'name' => 'OBSTRUCCIÓN-BLOQUEOS PARA EL EJERCICIO DEL VOTO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    136 => 
    array (
      'code' => '1.4.03',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ATROPELLAMIENTO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    137 => 
    array (
      'code' => '2.4.08',
      'name' => 'VENTA DE PIROTECNIA',
      'corps' => 
      array (
        0 => 'PC',
        1 => 'PE',
        2 => 'SEDENA',
      ),
    ),
    138 => 
    array (
      'code' => '3.4.13',
      'name' => 'ROBO A NEGOCIO CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    139 => 
    array (
      'code' => '3.8.08',
      'name' => 'TRÁFICO DE MENORES DE EDAD',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    140 => 
    array (
      'code' => 'SM47',
      'name' => 'SISMO-DAÑOS A SISTEMA DE VIDEOVIGILANCIA GUBERNAMENTAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    141 => 
    array (
      'code' => 'TS29',
      'name' => 'TSUNAMI-AFECTACIÓN A VÍAS DE COMUNICACIÓN (CARRETERAS, PUENTES Y LÍNEAS DE FERROCARRIL)',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    142 => 
    array (
      'code' => '1.2.14',
      'name' => 'ATROPELLAMIENTO',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'CRUM',
      ),
    ),
    143 => 
    array (
      'code' => '1.3.03',
      'name' => 'PERSONA(S) LESIONADA(S) POR CAÍDA EN LUGAR PROFUNDO',
      'corps' => 
      array (
        0 => 'CRUM',
        1 => 'HCB',
      ),
    ),
    144 => 
    array (
      'code' => '2.3.08',
      'name' => 'POSTE CAIDO O POR CAER',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    145 => 
    array (
      'code' => '2.4.12',
      'name' => 'ALMACENAMIENTO DE SUSTANCIAS PELIGROSAS',
      'corps' => 
      array (
        0 => 'PC',
        1 => 'SPM',
        2 => 'PE',
        3 => 'FGE',
        4 => 'SEDENA',
        5 => 'GN',
      ),
    ),
    146 => 
    array (
      'code' => '3.4.37',
      'name' => 'ROBO DE OBJETOS AL INTERIOR DE VEHÍCULO-CRISTALAZO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    147 => 
    array (
      'code' => '3.9.01',
      'name' => 'NARCOMENUDEO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    148 => 
    array (
      'code' => '3.5.06',
      'name' => 'TRATA DE PERSONAS CON FINES DE EXPLOTACIÓN SEXUAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    149 => 
    array (
      'code' => '5.2.05',
      'name' => 'LLAMADAS DE BROMA ADOLESCENTES Y ADULTOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    150 => 
    array (
      'code' => 'SM8',
      'name' => 'SISMO-COLAPSO DE PUENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    151 => 
    array (
      'code' => 'SM15',
      'name' => 'SISMO-DESBORDE-CANAL-RÍO-PRESA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    152 => 
    array (
      'code' => 'TS1',
      'name' => 'TSUNAMI-EMBARCACIÓN VARADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    153 => 
    array (
      'code' => 'EV1',
      'name' => 'EVENTO VOLCÁNICO-CAÍDA DE CENIZA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    154 => 
    array (
      'code' => 'HT3',
      'name' => 'HURACANES- COLAPSO DE ESTRUCTURA O EDIFICACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    155 => 
    array (
      'code' => 'PE1',
      'name' => 'QUEJA POR INSTALACIÓN TARDÍA DE CASILLA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    156 => 
    array (
      'code' => '1.2.02',
      'name' => 'ACCIDENTE DE AERONAVE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    157 => 
    array (
      'code' => '1.3.15',
      'name' => 'PERSONA(S) LESIONADA(S) POR SUSPENSIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'CRUM',
      ),
    ),
    158 => 
    array (
      'code' => '3.3.01',
      'name' => 'NOTIFICACIÓN DE CIBER INCIDENTE',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    159 => 
    array (
      'code' => '3.4.09',
      'name' => 'INVASIÓN DE INMUEBLE-PREDIO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    160 => 
    array (
      'code' => '3.4.25',
      'name' => 'ROBO A ESCUELA CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    161 => 
    array (
      'code' => '3.11.02',
      'name' => 'PORTACIÓN DE CARTUCHOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    162 => 
    array (
      'code' => '3.15.05',
      'name' => 'ROBO DE COMBUSTIBLE- HIDROCARBUROS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    163 => 
    array (
      'code' => '4.1.04',
      'name' => 'PERSONA TENDIDA O POSTRADA EN VÍA O ÁREA PÚBLICA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    164 => 
    array (
      'code' => '4.1.20',
      'name' => 'FALLA Y QUEJA DE SERVICIO EN TRENES URBANOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    165 => 
    array (
      'code' => 'TS21',
      'name' => 'TSUNAMI-PERSONA SUMERGIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    166 => 
    array (
      'code' => 'TR7',
      'name' => 'TORNADOS- DAÑOS EN INFRAESTRUCTURA CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    167 => 
    array (
      'code' => 'TR13',
      'name' => 'TORNADOS- PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    168 => 
    array (
      'code' => '1.2.06',
      'name' => 'ACCIDENTE FERROVIARIO DE PASAJEROS',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'GN',
      ),
    ),
    169 => 
    array (
      'code' => '2.4.04',
      'name' => 'FUGAS DE GAS EN PIPA',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    170 => 
    array (
      'code' => '3.4.29',
      'name' => 'ROBO A PERSONA AL INTERIOR DE ESPACIO PÚBLICO O COMERCIO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    171 => 
    array (
      'code' => '3.15.01',
      'name' => 'SUSTRACCIÓN ILEGAL DE COMBUSTIBLE- TOMA CLANDESTINA EN DUCTO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    172 => 
    array (
      'code' => '4.1.08',
      'name' => 'SOLICITUD DE APOYO VIAL POR SEMÁFOROS DESCOMPUESTOS',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    173 => 
    array (
      'code' => '4.1.24',
      'name' => 'FAUNA OBSTRUYENDO VIALIDAD',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    174 => 
    array (
      'code' => '5.1.13',
      'name' => 'LLAMADA DE SEGUIMIENTO O COMPLEMENTO DE INFORMACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    175 => 
    array (
      'code' => 'SM43',
      'name' => 'SISMO-PERSONA ATROPELLADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    176 => 
    array (
      'code' => 'TS25',
      'name' => 'TSUNAMI- ESCASEZ DE PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    177 => 
    array (
      'code' => 'TR17',
      'name' => 'TORNADOS- SOLICITUD DE INFORMACIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    178 => 
    array (
      'code' => '3.8.04',
      'name' => 'MENORES DE EDAD O ADOLESCENTES EXTRAVIADOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'C4',
      ),
    ),
    179 => 
    array (
      'code' => '1.3.07',
      'name' => 'PERSONA(S) LESIONADA(S) POR GOLPES O AGRESIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'CRUM',
      ),
    ),
    180 => 
    array (
      'code' => '1.6.13',
      'name' => 'TLM-ESTADO DE CHOQUE',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    181 => 
    array (
      'code' => '2.4.16',
      'name' => 'DESCARGA DE DESECHOS SIN PERMISOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    182 => 
    array (
      'code' => '3.9.05',
      'name' => 'VENTA ILEGAL DE MEDICAMENTOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    183 => 
    array (
      'code' => '3.16.09',
      'name' => 'NOTIFICACIÓN DE HALLAZGO MANCHAS HEMÁTICAS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    184 => 
    array (
      'code' => '5.1.01',
      'name' => 'TRANSFERENCIA A OTRO C4, C5, O CENTRAL DE LLAMADAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    185 => 
    array (
      'code' => 'SM19',
      'name' => 'SISMO-EVALUACIÓN-CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    186 => 
    array (
      'code' => 'SM51',
      'name' => 'SISMO- PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    187 => 
    array (
      'code' => 'TS5',
      'name' => 'TSUNAMI- ESTRUCTURA O EDIFICACIÓN EN RIESGO DE COLAPSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    188 => 
    array (
      'code' => 'EV5',
      'name' => 'EVENTO VOLCÁNICO-DAÑOS EN INFRAESTRUCTURA EDIFICIO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    189 => 
    array (
      'code' => 'EV22',
      'name' => 'EVENTO VOLCÁNICO-PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    190 => 
    array (
      'code' => 'HT7',
      'name' => 'HURACANES- DAÑOS EN INFRAESTRUCTURA EDIFICIO-HOTELES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    191 => 
    array (
      'code' => 'PE5',
      'name' => 'ROBO DE URNAS O BOLETAS ELECTORALES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    192 => 
    array (
      'code' => '1.3.11',
      'name' => 'PERSONA(S) LESIONADA(S) POR PRÁCTICAS DEPORTIVAS',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    193 => 
    array (
      'code' => '3.4.05',
      'name' => 'DAÑO A BIENES PÚBLICOS, INSTITUCIONES, MONUMENTOS, ENTRE OTROS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    194 => 
    array (
      'code' => '3.4.21',
      'name' => 'ROBO A CASA HABITACIÓN CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    195 => 
    array (
      'code' => '3.11.06',
      'name' => 'VENTA-TRÁFICO DE ARMAS O EXPLOSIVOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    196 => 
    array (
      'code' => '3.16.01',
      'name' => 'NOTIFICACIÓN DE HALLAZGO VEHÍCULO ROBADO-RECUPERADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    197 => 
    array (
      'code' => '5.1.09',
      'name' => 'LLAMADA DE QUEJA A LA ATENCIÓN TELEFÓNICA 9-1-1',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    198 => 
    array (
      'code' => 'NF17',
      'name' => 'NEVADAS- PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    199 => 
    array (
      'code' => 'TR3',
      'name' => 'TORNADOS- COLAPSO DE PUENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    200 => 
    array (
      'code' => '1.2.10',
      'name' => 'ACCIDENTE CON VEHÍCULO ATRAPADO',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'CRUM',
        2 => 'HCB',
      ),
    ),
    201 => 
    array (
      'code' => '1.4.07',
      'name' => 'PERSONA(S) FALLECIDA(S) POR RIÑA O GOLPES',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    202 => 
    array (
      'code' => '2.3.04',
      'name' => 'DERRUMBE DE CASA, EDIFICIO O CONSTRUCCIÓN',
      'corps' => 
      array (
        0 => 'PC',
        1 => 'SPM',
      ),
    ),
    203 => 
    array (
      'code' => '3.4.17',
      'name' => 'ROBO A CAJERO AUTOMÁTICO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    204 => 
    array (
      'code' => '3.5.02',
      'name' => 'ABUSO SEXUAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    205 => 
    array (
      'code' => 'OTR-3',
      'name' => 'OTROS INCIDENTES RELACIONADOS A SEGURIDAD',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    206 => 
    array (
      'code' => '5.2.01',
      'name' => 'NO CONTESTA O CUELGA LA LLAMADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    207 => 
    array (
      'code' => 'SM4',
      'name' => 'SISMO-DESLAVES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    208 => 
    array (
      'code' => 'SM11',
      'name' => 'SISMO-CAÍDA DE ÁRBOL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    209 => 
    array (
      'code' => '3.4.33',
      'name' => 'ROBO DE VEHÍCULO PARTICULAR SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'C4',
        3 => 'PE',
      ),
    ),
    210 => 
    array (
      'code' => '1.2.12',
      'name' => 'ACCIDENTE DE MOTOCICLISTA',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    211 => 
    array (
      'code' => '1.3.01',
      'name' => 'PERSONA(S) LESIONADA(S) POR CAÍDA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    212 => 
    array (
      'code' => '1.4.09',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ATRAGANTAMIENTO-ASFIXIA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    213 => 
    array (
      'code' => '2.3.06',
      'name' => 'CABLES SUSPENDIDOS',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    214 => 
    array (
      'code' => '2.4.10',
      'name' => 'ACCIDENTE DE MANIPULACIÓN Y/O DERRAME CON MATERIAL PELIGROSO',
      'corps' => 
      array (
        0 => 'HCB',
        1 => 'SPM',
        2 => 'PE',
        3 => 'FGE',
        4 => 'SEDENA',
        5 => 'GN',
        6 => 'CRUM',
      ),
    ),
    215 => 
    array (
      'code' => '3.4.19',
      'name' => 'ROBO A CASA DE CAMBIO CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    216 => 
    array (
      'code' => '3.5.04',
      'name' => 'VIOLACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    217 => 
    array (
      'code' => 'SM13',
      'name' => 'SISMO-CAÍDA DE POSTES Y/O CABLES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    218 => 
    array (
      'code' => 'TS3',
      'name' => 'TSUNAMI- COLAPSO DE ESTRUCTURA O EDIFICACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    219 => 
    array (
      'code' => '3.4.35',
      'name' => 'ROBO DE MOTOCICLETA SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'C4',
        3 => 'PE',
      ),
    ),
    220 => 
    array (
      'code' => '5.2.03',
      'name' => 'LLAMADAS OFENSIVAS E INSULTOS ADOLESCENTES Y ADULTOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    221 => 
    array (
      'code' => 'EV3',
      'name' => 'EVENTO VOLCÁNICO-EMISIÓN DE GASES VOLCÁNICOS-FUMAROLA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    222 => 
    array (
      'code' => 'PE3',
      'name' => 'ALTERACIÓN O FALSIFICACIÓN DE BOLETAS O DOCUMENTOS ELECTORALES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    223 => 
    array (
      'code' => '1.3.13',
      'name' => 'PERSONA(S)  LESIONADA(S) POR MORDEDURA DE ANIMAL',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    224 => 
    array (
      'code' => '3.4.07',
      'name' => 'DAÑOS A PROPIEDAD AJENA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    225 => 
    array (
      'code' => '3.4.23',
      'name' => 'ROBO A INSTITUCIÓN PÚBLICA-GUBERNAMENTAL CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    226 => 
    array (
      'code' => '3.16.03',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE CARTUCHOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    227 => 
    array (
      'code' => 'NF19',
      'name' => 'NEVADAS- SAQUEOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    228 => 
    array (
      'code' => 'TR1',
      'name' => 'TORNADOS- ESTRUCTURA O EDIFICACIÓN EN RIESGO DE COLAPSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    229 => 
    array (
      'code' => 'TR11',
      'name' => 'TORNADOS- PERSONA CON DIFICULTAD RESPIRATORIA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    230 => 
    array (
      'code' => '4.1.02',
      'name' => 'PERSONA LOCALIZADA',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'SPM',
        2 => 'C4',
      ),
    ),
    231 => 
    array (
      'code' => '1.2.08',
      'name' => 'CHOQUE VEHICULAR CON  PERSONA LESIONADA',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'CRUM',
      ),
    ),
    232 => 
    array (
      'code' => '1.4.01',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ACCIDENTE VEHICULAR',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    233 => 
    array (
      'code' => '2.4.06',
      'name' => 'FUGAS Y DERRAMES DE PETRÓLEO Y DERIVADOS, O DUCTOS',
      'corps' => 
      array (
        0 => 'HCB',
        1 => 'SPM',
        2 => 'PE',
        3 => 'FGE',
        4 => 'SEDENA',
        5 => 'GN',
      ),
    ),
    234 => 
    array (
      'code' => '3.4.11',
      'name' => 'INTENTO DE SAQUEO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    235 => 
    array (
      'code' => '3.8.06',
      'name' => 'EXPLOTACIÓN DE MENORES DE EDAD',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    236 => 
    array (
      'code' => '3.15.03',
      'name' => 'VENTA ILEGAL DE COMBUSTIBLE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    237 => 
    array (
      'code' => '4.1.26',
      'name' => 'COBERTURA A EVENTOS MASIVOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    238 => 
    array (
      'code' => 'SM2',
      'name' => 'SISMO-DAÑO ESTRUCTURAL-AGRIETAMIENTO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    239 => 
    array (
      'code' => 'SM45',
      'name' => 'SISMO-PERSONA EN CRISIS NERVIOSA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    240 => 
    array (
      'code' => 'TS27',
      'name' => 'TSUNAMI-ROBO A VEHÍCULO QUE TRANSPORTA VÍVERES Y PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    241 => 
    array (
      'code' => 'TR19',
      'name' => 'TORNADOS-ESCASEZ DE PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    242 => 
    array (
      'code' => 'TR9',
      'name' => 'TORNADOS- DAÑOS EN INFRAESTRUCTURA INSTITUCIONES PÚBLICAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    243 => 
    array (
      'code' => '1.3.09',
      'name' => 'PERSONA(S) LESIONADA(S) POR FALLA EN JUEGO MECÁNICO',
      'corps' => 
      array (
        0 => 'CRUM',
        1 => 'PC',
        2 => 'SPM',
      ),
    ),
    244 => 
    array (
      'code' => '1.6.15',
      'name' => 'TLM-PARO-INFARTO/URGENCIA CARDIOLÓGICA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    245 => 
    array (
      'code' => '2.3.10',
      'name' => 'ALCANTARILLA-REGISTRO SIN TAPA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    246 => 
    array (
      'code' => '3.11.08',
      'name' => 'AMENAZA DE BOMBA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    247 => 
    array (
      'code' => '5.1.03',
      'name' => 'SOLICITUD DE INFORMACIÓN -TRANSFERENCIA DE LLAMADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    248 => 
    array (
      'code' => 'SM53',
      'name' => 'SISMO-SAQUEOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    249 => 
    array (
      'code' => 'EV24',
      'name' => 'EVENTO VOLCÁNICO-ESCASEZ DE PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    250 => 
    array (
      'code' => 'HT5',
      'name' => 'HURACANES- ESTRUCTURA O EDIFICACIÓN EN RIESGO DE COLAPSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    251 => 
    array (
      'code' => 'NF11',
      'name' => 'NEVADAS-ACCIDENTES AUTOMOVILÍSTICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    252 => 
    array (
      'code' => '1.6.19',
      'name' => 'TLM-DESHIDRATACIÓN',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    253 => 
    array (
      'code' => '3.4.03',
      'name' => 'FRAUDE',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    254 => 
    array (
      'code' => '3.11.04',
      'name' => 'DETONACIÓN DE ARMA DE FUEGO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    255 => 
    array (
      'code' => '3.16.07',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE CUERPOS-RESTOS-ORGANOS HUMANOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    256 => 
    array (
      'code' => '5.1.07',
      'name' => 'LLAMADA DE FELICITACIÓN A LA ATENCIÓN TELEFÓNICA 9-1-1',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    257 => 
    array (
      'code' => 'SM57',
      'name' => 'SISMO-SISMO DE BAJA INTENSIDAD',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    258 => 
    array (
      'code' => 'HT9',
      'name' => 'HURACANES- DAÑOS EN INFRAESTRUCTURA NEGOCIO-CENTRO COMERCIAL-MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    259 => 
    array (
      'code' => 'NF15',
      'name' => 'NEVADAS- ROBO A VEHÍCULO QUE TRANSPORTA VÍVERES Y PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    260 => 
    array (
      'code' => '1.4.05',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ARMA BLANCA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    261 => 
    array (
      'code' => '1.4.21',
      'name' => 'PERSONA (S) FALLECIDA (S) POR SUICIDIO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    262 => 
    array (
      'code' => 'OTR-1',
      'name' => 'OTROS INCIDENTES MÉDICOS',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    263 => 
    array (
      'code' => '2.3.02',
      'name' => 'BARDA CAÍDA O POR CAER',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    264 => 
    array (
      'code' => '3.4.15',
      'name' => 'ROBO A BANCO CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    265 => 
    array (
      'code' => '3.4.31',
      'name' => 'ROBO A TRANSEÚNTE SIN VIOLENCIA- CARTERISTA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    266 => 
    array (
      'code' => 'SM6',
      'name' => 'SISMO-HUNDIMIENTO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    267 => 
    array (
      'code' => 'SM49',
      'name' => 'SISMO-ROBO A VEHÍCULO QUE TRANSPORTA VÍVERES Y PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    268 => 
    array (
      'code' => '1.3.05',
      'name' => 'PERSONA(S) LESIONADA(S) POR ARMA BLANCA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'CRUM',
      ),
    ),
    269 => 
    array (
      'code' => '1.6.11',
      'name' => 'TLM-TRABAJO DE PARTO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    270 => 
    array (
      'code' => '2.4.14',
      'name' => 'MATERIAL O SUSTANCIAS EN VÍA PÚBLICA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    271 => 
    array (
      'code' => '3.4.39',
      'name' => 'ROBO EN TRANSPORTE PÚBLICO INDIVIDUAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    272 => 
    array (
      'code' => '3.9.03',
      'name' => 'DENUNCIA DE LABORATORIO DE DROGAS O NARCÓTICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    273 => 
    array (
      'code' => 'SM17',
      'name' => 'SISMO-EVACUACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    274 => 
    array (
      'code' => 'TS7',
      'name' => 'TSUNAMI- DAÑOS EN INFRAESTRUCTURA EDIFICIO-HOTELES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    275 => 
    array (
      'code' => 'EV7',
      'name' => 'EVENTO VOLCÁNICO-DAÑOS EN INFRAESTRUCTURA INSTITUCIONES PÚBLICAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    276 => 
    array (
      'code' => 'EV20',
      'name' => 'EVENTO VOLCÁNICO-AFECTACIÓN AL SUMINISTRO DE AGUA POTABLE Y DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    277 => 
    array (
      'code' => 'HT1',
      'name' => 'HURACANES-EMBARCACIÓN VARADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    278 => 
    array (
      'code' => 'PE7',
      'name' => 'QUEMA DE URNAS O BOLETAS ELECTORALES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    279 => 
    array (
      'code' => '5.2.07',
      'name' => 'LLAMADA DE MARCACIÓN POR ERROR',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    280 => 
    array (
      'code' => '1.2.04',
      'name' => 'ACCIDENTE DE AUTOTRANSPORTE DE PASAJEROS',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    281 => 
    array (
      'code' => '2.4.02',
      'name' => 'FUGA DE GAS EN CILINDRO',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    282 => 
    array (
      'code' => '3.3.03',
      'name' => 'VIOLENCIA DIGITAL',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    283 => 
    array (
      'code' => '3.4.27',
      'name' => 'ROBO A TEMPLO RELIGIOSO CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    284 => 
    array (
      'code' => '3.8.02',
      'name' => 'MALTRATO DE MENORES DE EDAD',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    285 => 
    array (
      'code' => '4.1.06',
      'name' => 'PERSONA NEGÁNDOSE A PAGAR',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    286 => 
    array (
      'code' => '4.1.22',
      'name' => 'CHOQUE VEHICULAR SIN LESIONADOS',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    287 => 
    array (
      'code' => '5.1.11',
      'name' => 'LLAMADA DE QUEJA AL SERVICIO EN CAMPO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    288 => 
    array (
      'code' => 'SM41',
      'name' => 'SISMO-PERSONA ATRAPADA-ELEVADOR',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    289 => 
    array (
      'code' => 'TS23',
      'name' => 'TSUNAMI- PERSONA ELECTROCUTADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    290 => 
    array (
      'code' => 'TR5',
      'name' => 'TORNADOS-CAÍDA DE ÁRBOL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    291 => 
    array (
      'code' => 'TR15',
      'name' => 'TORNADOS- ZONA SIN ENERGÍA ELÉCTRICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    292 => 
    array (
      'code' => '1.1.09',
      'name' => 'HEMORRAGIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    293 => 
    array (
      'code' => '1.4.15',
      'name' => 'PERSONA(S) FALLECIDA(S) POR SUMERSIÓN - AHOGAMIENTO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    294 => 
    array (
      'code' => '1.6.08',
      'name' => 'TLM-AMENAZA DE ABORTO-PARTO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    295 => 
    array (
      'code' => '1.6.24',
      'name' => 'TLM-CONGELAMIENTO-HIPOTERMIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    296 => 
    array (
      'code' => '2.1.10',
      'name' => 'INCENDIO DE ESCUELA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    297 => 
    array (
      'code' => '3.17.14',
      'name' => 'JUEGOS DE AZAR Y APUESTAS EN VÍA PÚBLICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    298 => 
    array (
      'code' => '4.2.04',
      'name' => 'ACTIVACION DE ALARMA EN SERVICIOS DE TRANSPORTE',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    299 => 
    array (
      'code' => 'SM23',
      'name' => 'SISMO-INCENDIO CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    300 => 
    array (
      'code' => 'EV17',
      'name' => 'EVENTO VOLCÁNICO- ASFIXIA-INTOXICACIÓN POR GASES EMITIDOS POR EL VOLCÁN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    301 => 
    array (
      'code' => 'HT28',
      'name' => 'HURACANES-ROBO A VEHÍCULO QUE TRANSPORTA VÍVERES Y PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    302 => 
    array (
      'code' => '2.2.06',
      'name' => 'AFECTACIÓN POR CAÍDA DE GRANIZO',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    303 => 
    array (
      'code' => '3.1.07',
      'name' => 'EXPLOTACIÓN DE PERSONAS DISCAPACITADAS',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    304 => 
    array (
      'code' => '3.2.11',
      'name' => 'CONTINGENCIA CON ESPECIE ENDÉMICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    305 => 
    array (
      'code' => '3.6.06',
      'name' => 'LINCHAMIENTO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    306 => 
    array (
      'code' => '3.10.12',
      'name' => 'ABUSO DE AUTORIDAD',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    307 => 
    array (
      'code' => '3.13.03',
      'name' => 'RESCATE DE MIGRANTES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    308 => 
    array (
      'code' => '3.18.02',
      'name' => 'EXTORSIÓN PRESENCIAL-EXIGENCIA DE PAGO O BIENES (DIRECTA)',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    309 => 
    array (
      'code' => '4.3.05',
      'name' => 'FUGA DE AGUA POTABLE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    310 => 
    array (
      'code' => 'SM31',
      'name' => 'SISMO-EXPLOSIÓN NEGOCIO - PLAZA COMERCIAL - MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    311 => 
    array (
      'code' => 'TS16',
      'name' => 'TSUNAMI- ZONA SIN ENERGÍA ELÉCTRICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    312 => 
    array (
      'code' => 'HT12',
      'name' => 'HURACANES-CORTO CIRCUITO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    313 => 
    array (
      'code' => 'TR21',
      'name' => 'TORNADOS-EVACUACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    314 => 
    array (
      'code' => '1.1.01',
      'name' => 'AHOGAMIENTO-SUMERSIÓN',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    315 => 
    array (
      'code' => '2.1.06',
      'name' => 'INCENDIO DE COMERCIO AMBULANTE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    316 => 
    array (
      'code' => '2.1.22',
      'name' => 'INCENDIO QUEMA AGROPECUARIA-PASTIZAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    317 => 
    array (
      'code' => '2.2.10',
      'name' => 'DESBORDAMIENTO DE RÍO O CUERPO DE AGUA',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    318 => 
    array (
      'code' => '2.5.01',
      'name' => 'PERSONA ATRAPADA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    319 => 
    array (
      'code' => '3.4.44',
      'name' => 'ROBO A REPARTIDOR CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    320 => 
    array (
      'code' => '3.4.60',
      'name' => 'ROBO DE CABLES, METALES Y ARTÍCULOS DE INFRAESTRUCTURA PÚBLICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    321 => 
    array (
      'code' => '3.6.10',
      'name' => 'PERSONA EN RIESGO DEFENSORAS DE DH Y PERIODISTAS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    322 => 
    array (
      'code' => '3.17.02',
      'name' => 'NECESIDADES FISIOLÓGICAS EN VÍA PÚBLICA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    323 => 
    array (
      'code' => '3.10.08',
      'name' => 'AMENAZA A LOCALIDADES, CORPORACIONES O SERVIDORES PÚBLICOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    324 => 
    array (
      'code' => '4.1.16',
      'name' => 'VEHÍCULO DESCOMPUESTO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    325 => 
    array (
      'code' => 'SM39',
      'name' => 'SISMO - INFARTO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    326 => 
    array (
      'code' => 'HT20',
      'name' => 'HURACANES-PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    327 => 
    array (
      'code' => '1.5.08',
      'name' => 'INTENTO DE SUICIDIO POR DISPARO DE ARMA DE FUEGO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'CRUM',
      ),
    ),
    328 => 
    array (
      'code' => '2.1.18',
      'name' => 'INCENDIO DE TRANSFORMADOR',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    329 => 
    array (
      'code' => '2.1.34',
      'name' => 'EXPLOSIÓN EN DUCTOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    330 => 
    array (
      'code' => '3.2.07',
      'name' => 'ROBO O EXTRACCIÓN ILÍCITA DE MATERIAL MINERAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    331 => 
    array (
      'code' => '3.4.56',
      'name' => 'ROBO DE GANADO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    332 => 
    array (
      'code' => 'NF6',
      'name' => 'NEVADAS-DAÑOS EN INFRAESTRUCTURA INSTITUCIONES PÚBLICAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    333 => 
    array (
      'code' => 'NF21',
      'name' => 'NEVADAS-ZONA SIN ENERGÍA ELÉCTRICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    334 => 
    array (
      'code' => 'PE12',
      'name' => 'PROSELITISMO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    335 => 
    array (
      'code' => '3.14.03',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - PRIVACIÓN DE LA LIBERTAD',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    336 => 
    array (
      'code' => '2.1.38',
      'name' => 'EXPLOSIÓN EN SUBESTACIÓN ELÉCTRICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    337 => 
    array (
      'code' => '2.2.02',
      'name' => 'DAÑOS A VEHÍCULO POR FENÓMENOS NATURALES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PC',
      ),
    ),
    338 => 
    array (
      'code' => '3.1.03',
      'name' => 'SECUESTRO',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    339 => 
    array (
      'code' => '3.6.02',
      'name' => 'PERSONA AGRESIVA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    340 => 
    array (
      'code' => '3.10.16',
      'name' => 'COMERCIALIZACIÓN ILEGAL DE SANGRE, ÓRGANOS Y TEJIDOS HUMANOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    341 => 
    array (
      'code' => '3.18.06',
      'name' => 'EXTORSIÓN POR INVASIÓN-DESPOJO DE PREDIO',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    342 => 
    array (
      'code' => '4.2.12',
      'name' => 'DETECCIÓN DE VEHÍCULO FUERA DE RUTA-GPS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    343 => 
    array (
      'code' => '4.3.01',
      'name' => 'REPORTE DE AFECTACIÓN AL SUMINISTRO DE AGUA O  SISTEMA DE DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    344 => 
    array (
      'code' => 'TS12',
      'name' => 'TSUNAMI-CORTO CIRCUITO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    345 => 
    array (
      'code' => '1.1.05',
      'name' => 'CONVULSIONES',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    346 => 
    array (
      'code' => '1.4.11',
      'name' => 'PERSONA(S)  FALLECIDA(S) POR SUSPENSIÓN',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    347 => 
    array (
      'code' => '1.6.04',
      'name' => 'TLM-DOLOR CORPORAL PARTE MEDIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    348 => 
    array (
      'code' => '1.6.20',
      'name' => 'TLM-PERSONA CON GOLPE DE CALOR',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    349 => 
    array (
      'code' => '2.1.26',
      'name' => 'EXPLOSIÓN EN DEPÓSITO DE PIROTECNIA-POLVORÍN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    350 => 
    array (
      'code' => '2.2.14',
      'name' => 'TORMENTA DE ARENA-VIENTO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    351 => 
    array (
      'code' => '2.5.05',
      'name' => 'VEHÍCULO  DESBARRANCADO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    352 => 
    array (
      'code' => '3.4.48',
      'name' => 'ROBO A TRANSPORTE DE TRASLADO DE VALORES CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    353 => 
    array (
      'code' => '3.7.03',
      'name' => 'NEGLIGENCIA Y OMISIÓN DE CUIDADO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    354 => 
    array (
      'code' => '3.10.04',
      'name' => 'MOTÍN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    355 => 
    array (
      'code' => '3.17.18',
      'name' => 'VENTA ILÍCITA DE BOLETOS - REVENTA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    356 => 
    array (
      'code' => 'EV13',
      'name' => 'EVENTO VOLCÁNICO-DESLAVES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    357 => 
    array (
      'code' => 'HT24',
      'name' => 'HURACANES- PERSONA ELECTROCUTADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    358 => 
    array (
      'code' => '1.4.19',
      'name' => 'PERSONA (S) FALLECIDA (S) POR PROBABLE COVID',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    359 => 
    array (
      'code' => '1.5.04',
      'name' => 'INTENTO DE SUICIDIO POR ARROJARSE A LAS VÍAS DE TRENES URBANOS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    360 => 
    array (
      'code' => '2.1.14',
      'name' => 'INCENDIO DE GASOLINERA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    361 => 
    array (
      'code' => '2.1.30',
      'name' => 'EXPLOSIÓN EN EDIFICIO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    362 => 
    array (
      'code' => '3.2.03',
      'name' => 'TRÁFICO Y/O VENTA CLANDESTINA DE ANIMALES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    363 => 
    array (
      'code' => '3.4.52',
      'name' => 'ROBO A PASAJEROS EN FERROCARRIL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    364 => 
    array (
      'code' => '3.14.07',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - SOLICITUD DE INFORMACIÓN Y ORIENTACIÓN PSICOLÓGICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    365 => 
    array (
      'code' => '3.17.10',
      'name' => 'CONSUMO DE ALCOHOL EN VÍA Y ÁREAS PÚBLICAS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    366 => 
    array (
      'code' => '4.2.08',
      'name' => 'DETECCIÓN DE PLACA SOBREPUESTA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    367 => 
    array (
      'code' => 'SM27',
      'name' => 'SISMO-INCENDIO TRANSFORMADOR',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    368 => 
    array (
      'code' => 'NF2',
      'name' => 'NEVADAS- COLAPSO DE PUENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    369 => 
    array (
      'code' => '2.1.02',
      'name' => 'INCENDIO DE VEHÍCULO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    370 => 
    array (
      'code' => '3.4.40',
      'name' => 'ROBO EN TRANSPORTE PÚBLICO COLECTIVO CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    371 => 
    array (
      'code' => '3.17.06',
      'name' => 'VEHÍCULO U OBJETOS OBSTRUYENDO ENTRADA/SALIDA DE DOMICILIO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    372 => 
    array (
      'code' => '4.1.12',
      'name' => 'SOLICITUD DE APOYO Y ABANDERAMIENTO VIAL PARA EVENTOS-SIMULACRO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    373 => 
    array (
      'code' => 'SM35',
      'name' => 'SISMO-FUGA DE GAS NATURAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    374 => 
    array (
      'code' => 'HT16',
      'name' => 'HURACANES-EVACUACIONES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    375 => 
    array (
      'code' => '2.1.04',
      'name' => 'INCENDIO DE DEPÓSITO DE PIROTECNIA-POLVORÍN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    376 => 
    array (
      'code' => '2.1.20',
      'name' => 'INCENDIO DE ÁRBOL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    377 => 
    array (
      'code' => '3.4.42',
      'name' => 'ROBO A CONDUCTOR DE TAXI-APLICACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    378 => 
    array (
      'code' => '4.1.14',
      'name' => 'SOLICITUD DE RETIRO VEHÍCULO CHATARRA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    379 => 
    array (
      'code' => 'SM37',
      'name' => 'SISMO - MALESTAR GENERAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    380 => 
    array (
      'code' => 'HT18',
      'name' => 'HURACANES-AFECTACIÓN AL SUMINISTRO DE AGUA POTABLE Y DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    381 => 
    array (
      'code' => '1.1.11',
      'name' => 'AMPUTACIÓN',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    382 => 
    array (
      'code' => '1.5.06',
      'name' => 'INTENTO DE SUICIDIO POR SUSPENSIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'CRUM',
      ),
    ),
    383 => 
    array (
      'code' => '2.1.16',
      'name' => 'INCENDIO DE COMBUSTIBLE-HIDROCARBUROS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    384 => 
    array (
      'code' => '2.1.32',
      'name' => 'EXPLOSIÓN EN ESCUELA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    385 => 
    array (
      'code' => '3.2.05',
      'name' => 'TALA ILEGAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    386 => 
    array (
      'code' => '3.4.54',
      'name' => 'ROBO A EMBARCACIÓN SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    387 => 
    array (
      'code' => '3.10.18',
      'name' => 'PERSONA DETENIDA POR AUTORIDAD',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    388 => 
    array (
      'code' => '3.17.12',
      'name' => 'DISTURBIO-FIESTAS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    389 => 
    array (
      'code' => '3.18.08',
      'name' => 'EXTORSIÓN POR CONTENIDO SEXUAL O INTIMO',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    390 => 
    array (
      'code' => 'SM29',
      'name' => 'SISMO-EXPLOSIÓN EDIFICIO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    391 => 
    array (
      'code' => 'PE10',
      'name' => 'IMPEDIR INSTALACIÓN DE CASILLA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    392 => 
    array (
      'code' => '3.14.01',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES-VERBAL-PSICOLÓGICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    393 => 
    array (
      'code' => '1.5.10',
      'name' => 'INTENTO DE SUICIDIO POR INHALACIÓN DE GASES-QUÍMICOS',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    394 => 
    array (
      'code' => '2.2.04',
      'name' => 'AFECTACIÓN POR CAÍDA DE RAMA',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    395 => 
    array (
      'code' => '3.1.05',
      'name' => 'PROBABLE DESAPARICIÓN DE PERSONA',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    396 => 
    array (
      'code' => '3.6.04',
      'name' => 'DENUNCIA POR PELEAS CLANDESTINAS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    397 => 
    array (
      'code' => '3.10.10',
      'name' => 'QUEJA CONTRA SERVIDORES PÚBLICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    398 => 
    array (
      'code' => '3.13.01',
      'name' => 'ACTOS DELICTIVOS COMETIDOS POR PERSONAS MIGRANTES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    399 => 
    array (
      'code' => '3.17.08',
      'name' => 'CONDUCTOR EBRIO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    400 => 
    array (
      'code' => '4.3.03',
      'name' => 'FALLA DE ALUMBRADO PÚBLICO-ZONA SIN ENERGÍA ELÉCTRICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    401 => 
    array (
      'code' => 'TS14',
      'name' => 'TSUNAMI-DESLAVES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    402 => 
    array (
      'code' => 'HT10',
      'name' => 'HURACANES-CAÍDA DE ÁRBOL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    403 => 
    array (
      'code' => 'NF8',
      'name' => 'NEVADAS- DESLAVES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    404 => 
    array (
      'code' => '1.1.07',
      'name' => 'URGENCIA POR ENFERMEDAD GENERAL',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    405 => 
    array (
      'code' => '1.4.13',
      'name' => 'PERSONA(S) FALLECIDA(S) POR QUEMADURAS',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    406 => 
    array (
      'code' => '1.6.06',
      'name' => 'TLM-INCONSCIENTE',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    407 => 
    array (
      'code' => '1.6.22',
      'name' => 'TLM-SÍNTOMAS PROBABLE COVID',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    408 => 
    array (
      'code' => '2.1.28',
      'name' => 'EXPLOSIÓN DE COMERCIO AMBULANTE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    409 => 
    array (
      'code' => '2.5.07',
      'name' => 'RESCATE ANIMAL',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    410 => 
    array (
      'code' => '3.10.06',
      'name' => 'ENFRENTAMIENTO DE GRUPOS ARMADOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    411 => 
    array (
      'code' => '3.14.09',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - ACOSO EN INSTITUCIÓN EDUCATIVA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    412 => 
    array (
      'code' => '4.2.02',
      'name' => 'ACTIVACION DE ALARMA EN NEGOCIO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    413 => 
    array (
      'code' => 'SM21',
      'name' => 'SISMO-EVALUACIÓN-ESCUELA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    414 => 
    array (
      'code' => 'EV15',
      'name' => 'EVENTO VOLCÁNICO-ACCIDENTES AUTOMOVILÍSTICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    415 => 
    array (
      'code' => 'HT26',
      'name' => 'HURACANES- ESCASEZ DE PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    416 => 
    array (
      'code' => '1.4.17',
      'name' => 'PERSONA (S) FALLECIDA (S) POR DERRUMBE',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    417 => 
    array (
      'code' => '1.5.02',
      'name' => 'PERSONA EN CRISIS POR TRASTORNO MENTAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    418 => 
    array (
      'code' => '1.6.26',
      'name' => 'TLM-TRASLADO INTERHOSPITALARIO-INGRESO A HOSPITAL',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    419 => 
    array (
      'code' => '2.1.12',
      'name' => 'INCENDIO EN INSTALACIONES DE PRODUCCIÓN DE HIDROCARBUROS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    420 => 
    array (
      'code' => '3.2.01',
      'name' => 'ATAQUE CONTRA ESPECIES PROTEGIDAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    421 => 
    array (
      'code' => '3.4.50',
      'name' => 'ROBO A FERROCARRIL DE CARGA CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    422 => 
    array (
      'code' => '3.10.02',
      'name' => 'MANIFESTACIÓN O MARCHA DE PERSONAS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    423 => 
    array (
      'code' => '3.17.16',
      'name' => 'COMERCIO INFORMAL',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    424 => 
    array (
      'code' => '4.2.06',
      'name' => 'SERVICIO DE LOCALIZACIÓN POR LLAMADA SATELITAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    425 => 
    array (
      'code' => 'SM25',
      'name' => 'SISMO-INCENDIO INSTITUCIÓN PÚBLICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    426 => 
    array (
      'code' => 'EV19',
      'name' => 'EVENTO VOLCÁNICO-QUEMADURAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    427 => 
    array (
      'code' => '3.14.05',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - SOLICITUD DE INFORMACIÓN Y ORIENTACIÓN JURÍDICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    428 => 
    array (
      'code' => '2.2.08',
      'name' => 'HUNDIMIENTOS / AGRIETAMIENTOS EN SUELO/ INESTABILIDAD DE LADERA',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    429 => 
    array (
      'code' => '3.1.09',
      'name' => 'TRÁFICO DE PERSONAS/INDOCUMENTADAS',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    430 => 
    array (
      'code' => '3.6.08',
      'name' => 'MALTRATO DE PERSONAS ADULTAS MAYORES',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    431 => 
    array (
      'code' => '3.17.04',
      'name' => 'TIRAR ESCOMBRO EN VÍA PÚBLICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    432 => 
    array (
      'code' => '4.1.10',
      'name' => 'SOLICITUD DE RONDÍN',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    433 => 
    array (
      'code' => 'SM33',
      'name' => 'SISMO-FUGA DE COMBUSTIBLE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    434 => 
    array (
      'code' => 'TS18',
      'name' => 'TSUNAMI-FUGA DE GAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    435 => 
    array (
      'code' => 'HT14',
      'name' => 'HURACANES-INUNDACIONES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    436 => 
    array (
      'code' => '1.1.03',
      'name' => 'ATRAGANTAMIENTO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    437 => 
    array (
      'code' => '1.6.02',
      'name' => 'TLM-ASFIXIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    438 => 
    array (
      'code' => '2.1.08',
      'name' => 'INCENDIO DE EDIFICIO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    439 => 
    array (
      'code' => '2.1.24',
      'name' => 'EXPLOSIÓN EN CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
      ),
    ),
    440 => 
    array (
      'code' => '2.2.12',
      'name' => 'ENCHARCAMIENTO',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    441 => 
    array (
      'code' => '2.5.03',
      'name' => 'RESCATE DE PERSONA NO LOCALIZADA EN ZONA DE DIFÍCIL ACCESO',
      'corps' => 
      array (
        0 => 'HCB',
        1 => 'SPM',
        2 => 'PE',
        3 => 'FGE',
        4 => 'SEDENA',
        5 => 'GN',
      ),
    ),
    442 => 
    array (
      'code' => '3.4.46',
      'name' => 'ROBO DE TRANSPORTE DE CARGA Y/O MERCANCÍA CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    443 => 
    array (
      'code' => '3.4.62',
      'name' => 'ROBO A CASETA DE PEAJE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    444 => 
    array (
      'code' => '3.7.01',
      'name' => 'VIOLENCIA FAMILIAR',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    445 => 
    array (
      'code' => '4.1.18',
      'name' => 'ANIMAL PELIGROSO-SUELTO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    446 => 
    array (
      'code' => 'EV11',
      'name' => 'EVENTO VOLCÁNICO-COLAPSO DE PUENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    447 => 
    array (
      'code' => 'HT22',
      'name' => 'HURACANES-PERSONA SUMERGIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    448 => 
    array (
      'code' => '2.1.36',
      'name' => 'EXPLOSIÓN DE PIPA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    449 => 
    array (
      'code' => '3.1.01',
      'name' => 'TENTATIVA DE PRIVACIÓN DE LA LIBERTAD',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    450 => 
    array (
      'code' => '3.2.09',
      'name' => 'MALTRATO DE ANIMALES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    451 => 
    array (
      'code' => '3.4.58',
      'name' => 'ROBO DE MATERIAL PELIGROSO O RADIOACTIVO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    452 => 
    array (
      'code' => '3.10.14',
      'name' => 'USO DE DINERO FALSO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    453 => 
    array (
      'code' => '3.18.04',
      'name' => 'EXTORSIÓN TELEFÓNICA-VIRTUAL-EXIGENCIA DE PAGO O BIENES (INDIRECTA)',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    454 => 
    array (
      'code' => '4.2.10',
      'name' => 'DETECCIÓN DE VEHÍCULO CON REPORTE DE INCIDENTE PREVIO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    455 => 
    array (
      'code' => 'TS10',
      'name' => 'TSUNAMI-CAÍDA DE ÁRBOL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    456 => 
    array (
      'code' => 'HT30',
      'name' => 'HURACANES- ACCIDENTES AUTOMOVILÍSTICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    457 => 
    array (
      'code' => 'NF4',
      'name' => 'NEVADAS-DAÑOS EN INFRAESTRUCTURA CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    458 => 
    array (
      'code' => 'PE14',
      'name' => 'COMPRA DE VOTOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    459 => 
    array (
      'code' => '2.1.39',
      'name' => 'EXPLOSIÓN DE TRANSFORMADOR',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
      ),
    ),
    460 => 
    array (
      'code' => '2.2.03',
      'name' => 'ÁRBOL CAÍDO O POR CAER',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    461 => 
    array (
      'code' => '3.2.08',
      'name' => 'ABANDONO DE ANIMAL',
      'corps' => 
      array (
        0 => 'C4',
        1 => 'PE',
      ),
    ),
    462 => 
    array (
      'code' => '3.6.03',
      'name' => 'AMENAZA A PERSONA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    463 => 
    array (
      'code' => '3.10.17',
      'name' => 'RUPTURA-QUEBRANTAMIENTO DE SELLOS',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    464 => 
    array (
      'code' => '3.18.07',
      'name' => 'DATOS DE LOCALIZACIÓN Y OPERACIÓN DEL PROBABLE EXTORSIONADOR O GRUPO DELICTIVO',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    465 => 
    array (
      'code' => 'TS13',
      'name' => 'TSUNAMI-INUNDACIONES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    466 => 
    array (
      'code' => 'NF5',
      'name' => 'NEVADAS- DAÑOS EN INFRAESTRUCTURA EDIFICIO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    467 => 
    array (
      'code' => 'NF22',
      'name' => 'NEVADAS-CAÍDA DE POSTES Y/O CABLES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    468 => 
    array (
      'code' => '1.1.02',
      'name' => 'ASFIXIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    469 => 
    array (
      'code' => '1.6.05',
      'name' => 'TLM-DOLOR CORPORAL PARTE INFERIOR',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    470 => 
    array (
      'code' => '1.6.21',
      'name' => 'TLM-SÍNTOMAS DE INFECCIÓN RESPIRATORIA GRAVE',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    471 => 
    array (
      'code' => '2.1.27',
      'name' => 'EXPLOSIÓN EN NEGOCIO - PLAZA COMERCIAL - MERCADO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    472 => 
    array (
      'code' => '2.2.15',
      'name' => 'PRESENCIA DE PLAGAS',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    473 => 
    array (
      'code' => '2.5.02',
      'name' => 'PERSONA PRENSADA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
      ),
    ),
    474 => 
    array (
      'code' => '3.4.49',
      'name' => 'ROBO A TRANSPORTE DE TRASLADO DE VALORES SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    475 => 
    array (
      'code' => '3.10.05',
      'name' => 'FUGA DE REOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    476 => 
    array (
      'code' => '3.17.19',
      'name' => 'PERSONA QUEMANDO PIROTECNIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    477 => 
    array (
      'code' => '4.2.01',
      'name' => 'ACTIVACION DE ALARMA EN DOMICILIO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    478 => 
    array (
      'code' => 'EV10',
      'name' => 'EVENTO VOLCÁNICO-COLAPSO DE ESTRUCTURA O EDIFICACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    479 => 
    array (
      'code' => 'HT25',
      'name' => 'HURACANES-PERSONA FALLECIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    480 => 
    array (
      'code' => '1.4.16',
      'name' => 'PERSONA(S) FALLECIDA(S) POR CAÍDA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    481 => 
    array (
      'code' => '1.5.05',
      'name' => 'INTENTO DE SUICIDIO POR ARROJARSE AL VACÍO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    482 => 
    array (
      'code' => '2.1.15',
      'name' => 'INCENDIO DE PIPA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    483 => 
    array (
      'code' => '2.1.31',
      'name' => 'EXPLOSIÓN EN INSTALACIONES DE GOBIERNO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    484 => 
    array (
      'code' => '3.4.53',
      'name' => 'ROBO A EMBARCACIÓN CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    485 => 
    array (
      'code' => '3.17.11',
      'name' => 'VENTA IRREGULAR DE BEBIDAS ALCOHÓLICAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    486 => 
    array (
      'code' => '4.2.09',
      'name' => 'SOLICITUD DE ALTA DE PLACA CON REPORTE DE ROBO O INCIDENTE  (ALERTA EN ARCO VIAL ANPR-LPR-RFID)',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    487 => 
    array (
      'code' => 'SM24',
      'name' => 'SISMO-INCENDIO EDIFICIO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    488 => 
    array (
      'code' => 'EV18',
      'name' => 'EVENTO VOLCÁNICO-PERSONA FALLECIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    489 => 
    array (
      'code' => '3.14.04',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - AMENAZA DE MUERTE',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    490 => 
    array (
      'code' => '2.1.03',
      'name' => 'INCENDIO DE CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    491 => 
    array (
      'code' => '3.1.08',
      'name' => 'TRATA DE PERSONAS',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    492 => 
    array (
      'code' => '3.2.12',
      'name' => 'CONTAMINACIÓN DE SUELO, AIRE Y AGUA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    493 => 
    array (
      'code' => '3.4.41',
      'name' => 'ROBO EN TRANSPORTE PÚBLICO COLECTIVO SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    494 => 
    array (
      'code' => '3.17.07',
      'name' => 'ARRANCONES O CARRERAS DE VEHÍCULOS',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    495 => 
    array (
      'code' => '4.1.13',
      'name' => 'SOLICITUD DE APOYO PARA DESALOJO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    496 => 
    array (
      'code' => '4.3.06',
      'name' => 'FUGA DE AGUAS NEGRAS-NO POTABLES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    497 => 
    array (
      'code' => 'SM32',
      'name' => 'SISMO-EXPLOSIÓN TRANSFORMADOR',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    498 => 
    array (
      'code' => 'HT17',
      'name' => 'HURACANES- ZONA SIN ENERGÍA ELÉCTRICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    499 => 
    array (
      'code' => 'TR22',
      'name' => 'TORNADOS- ACCIDENTES AUTOMOVILÍSTICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    500 => 
    array (
      'code' => '1.6.01',
      'name' => 'TLM-ATRAGANTAMIENTO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    501 => 
    array (
      'code' => '2.1.07',
      'name' => 'INCENDIO DE FÁBRICA O INDUSTRIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    502 => 
    array (
      'code' => '2.1.23',
      'name' => 'EXPLOSIÓN DE VEHÍCULO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
      ),
    ),
    503 => 
    array (
      'code' => '2.2.11',
      'name' => 'INUNDACIÓN',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    504 => 
    array (
      'code' => '3.4.45',
      'name' => 'ROBO A REPARTIDOR SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    505 => 
    array (
      'code' => '3.4.61',
      'name' => 'ROBO DE PLACA VEHÍCULAR',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    506 => 
    array (
      'code' => '3.10.09',
      'name' => 'AMENAZA O ATENTADO CONTRA LA SEGURIDAD NACIONAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    507 => 
    array (
      'code' => '3.17.03',
      'name' => 'TIRAR BASURA EN VÍA PÚBLICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    508 => 
    array (
      'code' => '4.1.17',
      'name' => 'VEHÍCULO SOSPECHOSO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    509 => 
    array (
      'code' => 'SM36',
      'name' => 'SISMO - ATRAGANTAMIENTO - ASFIXIA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    510 => 
    array (
      'code' => 'HT21',
      'name' => 'HURACANES-PERSONA ARRASTRADA POR CORRIENTE DE AGUA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    511 => 
    array (
      'code' => '1.1.10',
      'name' => 'FRACTURA-TRAUMATISMO EN EXTREMIDADES',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    512 => 
    array (
      'code' => '1.5.09',
      'name' => 'INTENTO DE SUICIDIO POR CONSUMO DE PASTILLAS O ESTUPEFACIENTES',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    513 => 
    array (
      'code' => '2.1.19',
      'name' => 'INCENDIO FORESTAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    514 => 
    array (
      'code' => '2.1.35',
      'name' => 'EXPLOSIÓN EN GASOLINERA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    515 => 
    array (
      'code' => '3.2.04',
      'name' => 'POSESIÓN DE ESPECIES DE FLORA Y FAUNA SUJETAS A PROTECCIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    516 => 
    array (
      'code' => '3.4.57',
      'name' => 'ROBO DE PRODUCTOS AGROPECUARIOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    517 => 
    array (
      'code' => 'SM28',
      'name' => 'SISMO-EXPLOSIÓN CASA HABITACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    518 => 
    array (
      'code' => 'NF1',
      'name' => 'NEVADAS- COLAPSO DE ESTRUCTURA O EDIFICACIÓN POR NIEVE-GRANIZO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    519 => 
    array (
      'code' => 'PE13',
      'name' => 'USO ILÍCITO DE RECURSOS PÚBLICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    520 => 
    array (
      'code' => '2.2.07',
      'name' => 'DESLAVES',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    521 => 
    array (
      'code' => '3.1.04',
      'name' => 'PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    522 => 
    array (
      'code' => '3.6.07',
      'name' => 'PERSONA ABANDONADA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    523 => 
    array (
      'code' => '3.10.13',
      'name' => 'USURPACIÓN DE FUNCIONES',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    524 => 
    array (
      'code' => '3.18.03',
      'name' => 'EXTORSIÓN POR SECUESTRO VIRTUAL',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    525 => 
    array (
      'code' => '4.3.02',
      'name' => 'SOLICITUD DE ABASTECIMIENTO DE AGUA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    526 => 
    array (
      'code' => 'TS17',
      'name' => 'TSUNAMI-AFECTACIÓN AL SUMINISTRO DE AGUA POTABLE Y DRENAJE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    527 => 
    array (
      'code' => 'HT13',
      'name' => 'HURACANES--DESBORDE-CANAL-RÍO-PRESA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    528 => 
    array (
      'code' => 'NF9',
      'name' => 'NEVADAS-NEBLINA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    529 => 
    array (
      'code' => '1.1.06',
      'name' => 'DOLOR ABDOMINAL/URGENCIA ABDOMINAL',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    530 => 
    array (
      'code' => '1.4.12',
      'name' => 'PERSONA(S) FALLECIDA(S) POR INTOXICACIÓN',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    531 => 
    array (
      'code' => '1.5.01',
      'name' => 'PERSONA EN CRISIS NERVIOSA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    532 => 
    array (
      'code' => '1.6.09',
      'name' => 'TLM-ABORTO ESPONTÁNEO',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    533 => 
    array (
      'code' => '1.6.25',
      'name' => 'TLM-EPIDEMIAS',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    534 => 
    array (
      'code' => '2.1.11',
      'name' => 'INCENDIO DE LOTE BALDÍO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    535 => 
    array (
      'code' => '2.5.06',
      'name' => 'PERSONA O MENOR EN SITUACIÓN DE PELIGRO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    536 => 
    array (
      'code' => '3.10.01',
      'name' => 'CONCENTRACIÓN DE PERSONAS-MITIN',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    537 => 
    array (
      'code' => '3.14.08',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - ACOSO EN TRANSPORTE PÚBLICO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    538 => 
    array (
      'code' => '3.17.15',
      'name' => 'GRAFITIS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    539 => 
    array (
      'code' => '4.2.05',
      'name' => 'BOTÓN DE AUXILIO ACTIVADO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    540 => 
    array (
      'code' => 'SM20',
      'name' => 'SISMO-EVALUACIÓN-EDIFICIO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    541 => 
    array (
      'code' => 'EV14',
      'name' => 'EVENTO VOLCÁNICO-EVACUACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    542 => 
    array (
      'code' => 'HT29',
      'name' => 'HURACANES- SOLICITUD DE INFORMACIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    543 => 
    array (
      'code' => '1.1.08',
      'name' => 'INTOXICACIÓN/SOBREDOSIS/ENVENENAMIENTO POR SUSTANCIAS',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    544 => 
    array (
      'code' => '1.4.14',
      'name' => 'PERSONA(S) FALLECIDA(S) POR CORRIENTE ELÉCTRICA/ELECTROCUTADO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    545 => 
    array (
      'code' => '1.5.03',
      'name' => 'AMENAZA DE SUICIDIO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    546 => 
    array (
      'code' => '2.1.13',
      'name' => 'INCENDIO DE DUCTOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    547 => 
    array (
      'code' => '2.5.08',
      'name' => 'ENJAMBRE',
      'corps' => 
      array (
        0 => 'HCB',
      ),
    ),
    548 => 
    array (
      'code' => '3.4.51',
      'name' => 'ROBO A FERROCARRIL DE CARGA SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    549 => 
    array (
      'code' => '3.10.03',
      'name' => 'TOMA DE INSTALACIONES PÚBLICAS O PRIVADAS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    550 => 
    array (
      'code' => '3.17.17',
      'name' => 'COBRO POR ESTACIONAMIENTO EN VÍA PÚBLICA-FRANELEROS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    551 => 
    array (
      'code' => '4.2.07',
      'name' => 'LLAMADA SILENCIOSA POR APLICACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    552 => 
    array (
      'code' => 'SM22',
      'name' => 'SISMO-EVALUACIÓN-UNIDAD HABITACIONAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    553 => 
    array (
      'code' => 'EV16',
      'name' => 'EVENTO VOLCÁNICO-ESCASA VISIBILIDAD',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    554 => 
    array (
      'code' => '2.1.01',
      'name' => 'INCENDIO DE EMBARCACIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    555 => 
    array (
      'code' => '2.2.09',
      'name' => 'SOCAVÓN',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    556 => 
    array (
      'code' => '3.1.06',
      'name' => 'EXPLOTACIÓN DE PERSONAS',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    557 => 
    array (
      'code' => '3.2.10',
      'name' => 'PELEA CLANDESTINA CON ANIMALES',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    558 => 
    array (
      'code' => '3.6.09',
      'name' => 'DISCRIMINACIÓN',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    559 => 
    array (
      'code' => '3.13.02',
      'name' => 'DISCRIMINACIÓN-TRATA CON PERSONAS MIGRANTES',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    560 => 
    array (
      'code' => '3.17.05',
      'name' => 'DESPERDICIO DE AGUA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    561 => 
    array (
      'code' => '4.1.11',
      'name' => 'SOLICITUD DE SERVICIO DE ESCOLTA PARA OPERACIÓN MONETARIA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    562 => 
    array (
      'code' => '4.3.04',
      'name' => 'VIALIDAD EN MAL ESTADO-BACHES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    563 => 
    array (
      'code' => 'SM30',
      'name' => 'SISMO-EXPLOSIÓN INSTITUCIÓN PÚBLICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    564 => 
    array (
      'code' => 'TS19',
      'name' => 'TSUNAMI-PERSONA NO LOCALIZADA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    565 => 
    array (
      'code' => 'HT15',
      'name' => 'HURACANES-DESLAVES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    566 => 
    array (
      'code' => 'TR20',
      'name' => 'TORNADOS-SAQUEOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    567 => 
    array (
      'code' => '1.6.03',
      'name' => 'TLM-DOLOR CORPORAL PARTE SUPERIOR',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    568 => 
    array (
      'code' => '2.1.09',
      'name' => 'INCENDIO DE INSTALACIONES DE GOBIERNO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    569 => 
    array (
      'code' => '2.2.13',
      'name' => 'BANCO DE NIEBLA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    570 => 
    array (
      'code' => '2.1.25',
      'name' => 'ACCIDENTE O EXPLOSIÓN CON COHETES O FUEGOS ARTIFICIALES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    571 => 
    array (
      'code' => '3.4.47',
      'name' => 'ROBO DE TRANSPORTE DE CARGA Y/O MERCANCÍA SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    572 => 
    array (
      'code' => '3.4.63',
      'name' => 'TENTATIVA DE ROBO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    573 => 
    array (
      'code' => '4.1.19',
      'name' => 'ANIMAL MUERTO EN VÍA PÚBLICA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    574 => 
    array (
      'code' => 'SM38',
      'name' => 'SISMO - INCONSCIENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    575 => 
    array (
      'code' => 'HT23',
      'name' => 'HURACANES-PERSONA ATRAPADA EN ESCOMBROS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    576 => 
    array (
      'code' => '2.1.37',
      'name' => 'EXPLOSIÓN DE COMBUSTIBLE-HIDROCARBUROS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    577 => 
    array (
      'code' => '2.2.01',
      'name' => 'DAÑOS A INMUEBLE POR FENÓMENOS NATURALES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PC',
      ),
    ),
    578 => 
    array (
      'code' => '3.2.06',
      'name' => 'TRÁFICO DE MADERA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'FGE',
        3 => 'SEDENA',
        4 => 'GN',
      ),
    ),
    579 => 
    array (
      'code' => '3.6.01',
      'name' => 'AGRESIÓN FÍSICA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    580 => 
    array (
      'code' => '3.4.59',
      'name' => 'ROBO DE ARTÍCULOS DEL PATRIMONIO CULTURAL',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    581 => 
    array (
      'code' => '3.10.15',
      'name' => 'USO O PRESENTACIÓN DE DOCUMENTO FALSO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    582 => 
    array (
      'code' => '3.14.02',
      'name' => 'VIOLENCIA FÍSICA CONTRA LAS MUJERES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    583 => 
    array (
      'code' => '3.18.05',
      'name' => 'EXTORSIÓN ESCRITA-OTROS MEDIOS EXIGENCIA DE PAGO O BIENES (INDIRECTA)',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    584 => 
    array (
      'code' => '4.2.11',
      'name' => 'DETECCIÓN DE VEHÍCULO CON REPORTE DE ROBO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    585 => 
    array (
      'code' => 'TS11',
      'name' => 'TSUNAMI-CAÍDA DE POSTES Y/O CABLES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    586 => 
    array (
      'code' => 'HT31',
      'name' => 'HURACANES-AFECTACIÓN A VÍAS DE COMUNICACIÓN (CARRETERAS, PUENTES Y LÍNEAS DE FERROCARRIL)',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    587 => 
    array (
      'code' => 'NF7',
      'name' => 'NEVADAS-DAÑOS EN INFRAESTRUCTURA NEGOCIO-CENTRO COMERCIAL-MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    588 => 
    array (
      'code' => 'NF20',
      'name' => 'NEVADAS-SOLICITUD DE INFORMACIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    589 => 
    array (
      'code' => 'PE15',
      'name' => 'RETIRO DE PROPAGANDA ELECTORAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    590 => 
    array (
      'code' => '2.2.05',
      'name' => 'DAÑOS POR CAÍDA DE RAYO',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    591 => 
    array (
      'code' => '3.1.02',
      'name' => 'PRIVACIÓN DE LA LIBERTAD',
      'corps' => 
      array (
        0 => 'PE',
        1 => 'FGE',
        2 => 'SPM',
      ),
    ),
    592 => 
    array (
      'code' => '3.6.05',
      'name' => 'RIÑA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    593 => 
    array (
      'code' => '3.10.11',
      'name' => 'USURPACIÓN DE IDENTIDAD',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    594 => 
    array (
      'code' => '3.17.09',
      'name' => 'CONSUMO DE DROGAS EN VÍA Y ÁREAS PÚBLICAS',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    595 => 
    array (
      'code' => '3.18.01',
      'name' => 'FRAUDE-ENGAÑO TELEFÓNICO-VIRTUAL',
      'corps' => 
      array (
        0 => 'FGE',
        1 => 'C4',
      ),
    ),
    596 => 
    array (
      'code' => 'TS15',
      'name' => 'TSUNAMI-EVACUACIÓN',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    597 => 
    array (
      'code' => 'HT11',
      'name' => 'HURACANES-CAÍDA DE POSTES Y/O CABLES',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    598 => 
    array (
      'code' => '1.1.04',
      'name' => 'DIFICULTAD RESPIRATORIA/URGENCIA RESPIRATORIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    599 => 
    array (
      'code' => '1.4.10',
      'name' => 'PERSONA(S) FALLECIDA(S) POR ESTRANGULAMIENTO',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    600 => 
    array (
      'code' => '1.6.07',
      'name' => 'TLM-URGENCIA EN PACIENTE EMBARAZADA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    601 => 
    array (
      'code' => '1.6.23',
      'name' => 'TLM-COVID GRAVE',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    602 => 
    array (
      'code' => '2.1.29',
      'name' => 'EXPLOSIÓN EN FÁBRICA O INDUSTRIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    603 => 
    array (
      'code' => '2.5.04',
      'name' => 'NAUFRAGIO/VARAMIENTO/HUNDIMIENTO DE EMBARCACIÓN',
      'corps' => 
      array (
        0 => 'HCB',
        1 => 'SPM',
        2 => 'PE',
        3 => 'FGE',
        4 => 'SEDENA',
        5 => 'GN',
        6 => 'CRUM',
      ),
    ),
    604 => 
    array (
      'code' => '3.7.02',
      'name' => 'SUSTRACCIÓN, RETENCIÓN U OCULTAMIENTO DE MENORES Y ADOLESCENTES',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    605 => 
    array (
      'code' => '3.10.07',
      'name' => 'AERONAVE SOSPECHOSA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    606 => 
    array (
      'code' => '4.2.03',
      'name' => 'ACTIVACION DE ALARMA EN INSTITUCION PUBLICA',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    607 => 
    array (
      'code' => 'EV12',
      'name' => 'EVENTO VOLCÁNICO -COLAPSO DE CASA HABITACIÓN POR MATERIAL VOLCÁNICO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    608 => 
    array (
      'code' => 'HT27',
      'name' => 'HURACANES- SAQUEOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    609 => 
    array (
      'code' => '1.4.18',
      'name' => 'PERSONA (S) FALLECIDA (S) POR CAUSA IGNORADA',
      'corps' => 
      array (
        0 => 'FGE',
      ),
    ),
    610 => 
    array (
      'code' => '1.5.07',
      'name' => 'INTENTO DE SUICIDIO POR AUTOLESIÓN',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'CRUM',
      ),
    ),
    611 => 
    array (
      'code' => '2.1.17',
      'name' => 'INCENDIO DE SUBESTACIÓN ELÉCTRICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    612 => 
    array (
      'code' => '2.1.33',
      'name' => 'EXPLOSIÓN EN INSTALACIONES DE PRODUCCIÓN DE HIDROCARBUROS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
        3 => 'GN',
        4 => 'PE',
      ),
    ),
    613 => 
    array (
      'code' => '3.2.02',
      'name' => 'CAZA-PESCA ILEGAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    614 => 
    array (
      'code' => '3.4.55',
      'name' => 'ROBO DE ANIMALES-MASCOTAS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    615 => 
    array (
      'code' => '3.14.06',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - SOLICITUD DE INFORMACIÓN Y ORIENTACIÓN MÉDICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    616 => 
    array (
      'code' => '3.17.13',
      'name' => 'RUIDO EXCESIVO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    617 => 
    array (
      'code' => 'SM26',
      'name' => 'SISMO-INCENDIO NEGOCIO - PLAZA COMERCIAL - MERCADO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    618 => 
    array (
      'code' => 'NF3',
      'name' => 'NEVADAS-ESTRUCTURA O EDIFICACIÓN EN RIESGO DE COLAPSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    619 => 
    array (
      'code' => 'PE11',
      'name' => 'DAÑO A INMUEBLE-CASILLA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    620 => 
    array (
      'code' => '2.1.05',
      'name' => 'INCENDIO DE NEGOCIO - PLAZA COMERCIAL - MERCADO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    621 => 
    array (
      'code' => '2.1.21',
      'name' => 'INCENDIO DE RESIDUOS/ BASURA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'HCB',
        2 => 'SEDENA',
      ),
    ),
    622 => 
    array (
      'code' => '3.4.43',
      'name' => 'ROBO A CONDUCTOR DE VEHÍCULO PARTICULAR',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    623 => 
    array (
      'code' => '3.14.10',
      'name' => 'VIOLENCIA CONTRA LAS MUJERES - VIOLENCIA OBSTÉTRICA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
      ),
    ),
    624 => 
    array (
      'code' => '3.17.01',
      'name' => 'PERSONA EXHIBICIONISTA-FALTAS A LA MORAL',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    625 => 
    array (
      'code' => '4.1.15',
      'name' => 'VEHÍCULO ABANDONADO',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    626 => 
    array (
      'code' => 'SM34',
      'name' => 'SISMO-FUGA DE GAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    627 => 
    array (
      'code' => 'HT19',
      'name' => 'HURACANES-FUGA DE GAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    628 => 
    array (
      'code' => '1.2.13',
      'name' => 'ACCIDENTE CICLISTA-VEHÍCULOS DE MICROMOVILIDAD',
      'corps' => 
      array (
        0 => 'TYV',
      ),
    ),
    629 => 
    array (
      'code' => '2.3.07',
      'name' => 'CAÍDA DE CABLES',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    630 => 
    array (
      'code' => 'OTR-2',
      'name' => 'OTROS RIESGOS ASOCIADOS A PROTECCIÓN CIVIL',
      'corps' => 
      array (
        0 => 'PC',
      ),
    ),
    631 => 
    array (
      'code' => 'SM5',
      'name' => 'SISMO-ESTRUCTURA O EDIFICACIÓN EN RIESGO DE COLAPSO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    632 => 
    array (
      'code' => 'PE2',
      'name' => 'AGRESIÓN A FUNCIONARIOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    633 => 
    array (
      'code' => '3.4.32',
      'name' => 'ROBO DE VEHÍCULO PARTICULAR CON VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'C4',
      ),
    ),
    634 => 
    array (
      'code' => '1.2.01',
      'name' => 'ACCIDENTE ACUÁTICO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'PE',
        2 => 'PC',
        3 => 'HCB',
      ),
    ),
    635 => 
    array (
      'code' => '3.4.04',
      'name' => 'ALTERACIÓN COLOCACIÓN DE DISPOSITIVO EN CAJERO',
      'corps' => 
      array (
        0 => 'SPM',
      ),
    ),
    636 => 
    array (
      'code' => '3.4.20',
      'name' => 'ROBO A CASA DE CAMBIO SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'FGEGE',
      ),
    ),
    637 => 
    array (
      'code' => '3.11.01',
      'name' => 'PORTACIÓN DE ARMA DE FUEGO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    638 => 
    array (
      'code' => '1.2.09',
      'name' => 'ACCIDENTE DE TRÁNSITO CON PERSONA PRENSADA',
      'corps' => 
      array (
        0 => 'TYV',
        1 => 'CRUM',
        2 => 'HCB',
      ),
    ),
    639 => 
    array (
      'code' => '3.4.28',
      'name' => 'ROBO A TEMPLO RELIGIOSO SIN VIOLENCIA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    640 => 
    array (
      'code' => '3.8.07',
      'name' => 'TRATA DE MENORES DE EDAD',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
      ),
    ),
    641 => 
    array (
      'code' => 'SM42',
      'name' => 'SISMO-PERSONA ATRAPADA-ESCOMBROS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    642 => 
    array (
      'code' => 'TS24',
      'name' => 'TSUNAMI-PERSONA FALLECIDA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    643 => 
    array (
      'code' => '1.6.12',
      'name' => 'TLM-EVENTO VASCULAR CEREBRAL',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    644 => 
    array (
      'code' => '3.16.08',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE FOSA CLANDESTINA',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    645 => 
    array (
      'code' => 'SM50',
      'name' => 'SISMO- ESCASEZ DE PRODUCTOS BÁSICOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    646 => 
    array (
      'code' => 'EV25',
      'name' => 'EVENTO VOLCÁNICO-SAQUEOS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    647 => 
    array (
      'code' => 'HT4',
      'name' => 'HURACANES-COLAPSO DE PUENTE',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    648 => 
    array (
      'code' => '1.6.16',
      'name' => 'TLM-HIPOGLUCEMIA',
      'corps' => 
      array (
        0 => 'CRUM',
      ),
    ),
    649 => 
    array (
      'code' => '3.11.05',
      'name' => 'DETONACIÓN DE ARTEFACTO EXPLOSIVO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    650 => 
    array (
      'code' => '3.16.04',
      'name' => 'NOTIFICACIÓN DE HALLAZGO DE ARTEFACTO EXPLOSIVO',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
        2 => 'PE',
        3 => 'GN',
        4 => 'SEDENA',
      ),
    ),
    651 => 
    array (
      'code' => 'SM54',
      'name' => 'SISMO-SOLICITUD DE INFORMACIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    652 => 
    array (
      'code' => 'HT8',
      'name' => 'HURACANES- DAÑOS EN INFRAESTRUCTURA INSTITUCIONES PÚBLICAS',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    653 => 
    array (
      'code' => '2.3.03',
      'name' => 'DERRUMBE PARCIAL DE ESTRUCTURA O INMUEBLE',
      'corps' => 
      array (
        0 => 'PC',
        1 => 'SPM',
      ),
    ),
    654 => 
    array (
      'code' => 'SM1',
      'name' => 'SISMO- GRIETAS EN TIERRA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    655 => 
    array (
      'code' => 'SM46',
      'name' => 'SISMO-SE ARROJÓ AL VACÍO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    656 => 
    array (
      'code' => 'TS28',
      'name' => 'TSUNAMI-SOLICITUD DE INFORMACIÓN CIUDADANA',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    657 => 
    array (
      'code' => '3.4.36',
      'name' => 'ROBO DE AUTOPARTES O ACCESORIOS',
      'corps' => 
      array (
        0 => 'SPM',
        1 => 'FGE',
      ),
    ),
    658 => 
    array (
      'code' => 'SM9',
      'name' => 'SISMO-CAÍDA DE ANUNCIO ESPECTACULAR',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    659 => 
    array (
      'code' => 'EV21',
      'name' => 'EVENTO VOLCÁNICO-CONTAMINACIÓN DE AIRE, AGUA Y ALIMENTOS POR CAÍDA DE MATERIAL VOLCÁNICO',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
    660 => 
    array (
      'code' => 'PE6',
      'name' => 'ROBO DEL PAQUETE ELECTORAL',
      'corps' => 
      array (
        0 => 'C4',
      ),
    ),
  ),
);
}

<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Google Maps (sugerencias de direcciones, geocodificación y mapa).
 *
 * En .env:
 *     maps.apiKey = 'TU_CLAVE'
 *
 * Sin clave, o sin conexión, la sección Ubicación se captura a mano.
 */
class Maps extends BaseConfig
{
    /** Clave de la API de Google Maps (restringida por dominio en Google Cloud). */
    public string $apiKey = '';

    /** País para limitar las sugerencias (código ISO 3166-1 alpha-2). */
    public string $countryCode = 'mx';
}

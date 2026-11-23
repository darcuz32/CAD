<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;
use DateTimeZone;

/**
 * Identidad de esta instalación (Región).
 *
 * Cada región tiene su propia base de datos. Estos valores se leen del .env:
 *
 *     region.code = 'NORTE'
 *     region.name = 'Región Norte'
 *     region.timezone = 'UTC-6'
 *
 * Las fechas se guardan siempre en UTC y se muestran en la zona horaria de la región.
 */
class Region extends BaseConfig
{
    /** Código corto y único de la región (sin espacios recomendado). */
    public string $code = 'LOCAL';

    /** Nombre visible de la región. */
    public string $name = 'Región local';

    /**
     * Zona horaria de la región: 'UTC-6', 'UTC+5:30' o un nombre IANA (p. ej. 'America/Mexico_City').
     */
    public string $timezone = 'UTC';

    /**
     * Centro del mapa cuando aún no hay un punto capturado (sin marcador).
     * En .env: region.centerLatitude, region.centerLongitude, region.centerZoom.
     */
    public string $centerLatitude = '23.6345';

    public string $centerLongitude = '-102.5528';

    public string $centerZoom = '5';

    /**
     * @return array{lat: float, lng: float, zoom: int}
     */
    public function center(): array
    {
        return [
            'lat'  => (float) $this->centerLatitude,
            'lng'  => (float) $this->centerLongitude,
            'zoom' => (int) $this->centerZoom,
        ];
    }

    public function timeZone(): DateTimeZone
    {
        $raw = trim($this->timezone);

        // Formato UTC±H o UTC±H:MM, como "UTC-6": se convierte al desfase que entiende PHP.
        if (preg_match('/^UTC([+-])(\d{1,2})(?::?(\d{2}))?$/i', $raw, $m) === 1) {
            return new DateTimeZone(sprintf('%s%02d:%02d', $m[1], (int) $m[2], (int) ($m[3] ?? 0)));
        }

        return new DateTimeZone($raw);
    }
}

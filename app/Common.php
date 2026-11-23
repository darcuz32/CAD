<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('audit')) {
    /**
     * Shortcut to the shared AuditService.
     *
     * audit()->created('users', $id, $data);
     */
    function audit(): App\Services\AuditService
    {
        return service('audit');
    }
}

if (! function_exists('region_datetime')) {
    /**
     * Muestra una fecha guardada en UTC con la zona horaria de la región.
     *
     * region_datetime($incident->created_at, 'd/m/Y H:i');
     */
    function region_datetime(?string $utc, string $format = 'd/m/Y H:i'): ?string
    {
        if ($utc === null || $utc === '') {
            return null;
        }

        return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))
            ->setTimezone(config('Region')->timeZone())
            ->format($format);
    }
}

if (! function_exists('region_to_utc')) {
    /**
     * Convierte una fecha y hora escritas en la zona de la región (Y-m-d H:i:s) a UTC, para guardarlas.
     */
    function region_to_utc(string $local): string
    {
        return (new DateTimeImmutable($local, config('Region')->timeZone()))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s');
    }
}

<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Muestra a qué región y base de datos pertenece esta instalación.
 *
 *   php spark region:info
 */
class RegionInfo extends BaseCommand
{
    protected $group       = 'Región';
    protected $name        = 'region:info';
    protected $description = 'Muestra la región y la base de datos de esta instalación.';

    public function run(array $params): void
    {
        $region = config('Region');
        $db     = config('Database')->default;

        CLI::write('Región de esta instalación', 'yellow');
        CLI::write("  Código:        {$region->code}");
        CLI::write("  Nombre:        {$region->name}");
        CLI::write("  Base de datos: {$db['database']} en {$db['hostname']}:{$db['port']}");
        CLI::write("  Entorno:       " . ENVIRONMENT);
    }
}

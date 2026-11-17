<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Updates the titles and descriptions of the system roles to Spanish.
 * Only system roles are changed; custom roles keep their text.
 */
class TranslateSystemRoles extends Migration
{
    private const TEXTS = [
        'superadmin' => [
            'title'       => 'Superadmin',
            'description' => 'Tiene todos los permisos, incluidos los que se añadan en el futuro.',
        ],
        'admin' => [
            'title'       => 'Administrador',
            'description' => 'Tiene todos los permisos que existen actualmente.',
        ],
        'operador' => [
            'title'       => 'Operador',
            'description' => 'Puede ver la página de inicio.',
        ],
    ];

    public function up(): void
    {
        foreach (self::TEXTS as $name => $text) {
            $this->db->table('auth_roles')
                ->where('name', $name)
                ->where('is_system', 1)
                ->update([
                    'title'       => $text['title'],
                    'description' => $text['description'],
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
        }
    }

    public function down(): void
    {
        // Left in Spanish on purpose.
    }
}

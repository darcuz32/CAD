<?php
declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Exceptions\ValidationException;
use Seld\CliPrompt\CliPrompt;

class CreateAdmin extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'app:create-admin';
    protected $description = 'Crea el primer usuario administrador.';

    public function run(array $params)
    {
        $users = auth()->getProvider();

        // Solo permitir la inicialización si no existen usuarios.
        if ($users->withDeleted()->countAllResults() > 0) {
            CLI::error('Ya existen usuarios. No se puede ejecutar la inicialización.');
            return;
        }

        CLI::write('=== Crear administrador inicial ===', 'yellow');
        CLI::newLine();

        // Solicitar username.
        $username = CLI::prompt(
            'Username',
            null,
            'required|min_length[3]|max_length[30]|regex_match[/\A[a-zA-Z0-9\.]+\z/]'
        );

        // Solicitar contraseña oculta.
        CLI::write('Contraseña: ', 'yellow');
        $password = CliPrompt::hiddenPrompt();

        CLI::newLine();

        CLI::write('Confirmar contraseña: ', 'yellow');
        $passwordConfirmation = CliPrompt::hiddenPrompt();

        CLI::newLine();

        // Validar contraseña.
        if (strlen($password) < config('Auth')->minimumPasswordLength) {
            CLI::error('La contraseña no cumple con la longitud mínima.');
            return;
        }

        if ($password !== $passwordConfirmation) {
            CLI::error('Las contraseñas no coinciden.');
            return;
        }

        // Crear usuario.
        $user = new User([
            'username' => $username,
            'password' => $password,
        ]);

        try {
            $users->save($user);
        } catch (ValidationException $e) {
            CLI::error('No fue posible crear el usuario.');

            foreach ($users->errors() as $error) {
                CLI::write("- {$error}", 'red');
            }

            return;
        }

        // El primer usuario nace activo para que pueda iniciar sesión.
        $created = $users->findById($users->getInsertID());
        $created->activate();

        // Sin roles, nadie podría gestionar los roles: el primer usuario recibe el rol superadmin.
        service('rbac')->setUserAccess((int) $created->id, ['superadmin'], []);

        CLI::newLine();
        CLI::write('Superadministrador inicial creado correctamente (activo, rol superadmin).', 'green');
        CLI::write("Username: {$username}");
    }
}

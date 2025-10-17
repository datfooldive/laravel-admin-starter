<?php

namespace App\Console\Commands;

use App\Services\SeederService;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateSuperAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-super-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the super admin user';

    /**
     * Execute the console command.
     */
    public function handle(SeederService $seeder): void
    {
        $name = text(
            label: 'What should the name of the super admin be?',
            placeholder: 'E.g. Super Admin',
            required: true
        );
        $email = text(
            label: 'What should the email of the super admin be?',
            placeholder: 'E.g. superadmin@example.com',
            required: true
        );
        $password = password(
            label: 'What should the password for the super admin be?',
            required: true
        );

        $seeder->user->add(
            name: $name,
            email: $email,
            password: $password,
            roleName: 'superadmin',
        );

        $this->info('Super admin user created successfully.');
    }
}

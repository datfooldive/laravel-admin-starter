<?php

namespace Database\Seeders;

use App\Services\SeederService;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SeederService $seeder): void
    {
        $seeder->user->add(
            name: 'Super Admin',
            email: 'superadmin@gmail.com',
            password: 'password',
            roleName: 'superadmin',
        );
        $seeder->user->add(
            name: 'Admin User',
            email: 'admin@gmail.com',
            password: 'password',
            roleName: 'admin',
        );
        $seeder->user->add(
            name: 'John Doe',
            email: 'johndoe@gmail.com',
            password: 'password',
            roleName: 'user',
        );
    }
}

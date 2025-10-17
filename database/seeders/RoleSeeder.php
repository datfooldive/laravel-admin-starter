<?php

namespace Database\Seeders;

use App\Services\SeederService;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SeederService $seeder): void
    {
        $seeder->role->add('superadmin');
        $seeder->role->add('admin');
        $seeder->role->add('user');
    }
}

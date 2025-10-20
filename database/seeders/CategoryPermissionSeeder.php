<?php

namespace Database\Seeders;

use App\Services\SeederService;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class CategoryPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SeederService $seeder): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $seeder->permission->add(
            category: 'dashboard',
            permissions: ['view'],
            assignTo: ['user', 'admin'],
        );
        $seeder->permission->add(
            category: 'user',
            permissions: ['crud', 'login_as'],
            assignTo: ['admin'],
        );
        $seeder->permission->add(
            category: 'categories',
            permissions: ['crud'],
            assignTo: ['user', 'admin'],
        );
        $seeder->permission->add(
            category: 'product',
            permissions: ['crud'],
            assignTo: ['user', 'admin'],
        );
    }
}

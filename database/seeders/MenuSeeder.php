<?php

namespace Database\Seeders;

use App\Services\SeederService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SeederService $seeder): void
    {
        $seeder->menu->add([
            'text' => 'Dashboard',
            'route' => 'dashboard',
            'can' => 'view_dashboard',
            'icon' => 'fas fa-fw fa-home',
        ]);
        $seeder->menu->add([
            'header' => 'Master Data',
        ]);
        $seeder->menu->add([
            'text' => 'Categories',
            'route' => 'categories.index',
            'icon' => 'fas fa-fw fa-tags',
        ]);
        $seeder->menu->add([
            'text' => 'Product',
            'route' => 'product.index',
            'icon' => 'fas fa-fw fa-box',
        ]);
        $seeder->menu->add([
            'header' => 'Administration',
            'role' => ['superadmin', 'admin']
        ]);
        $seeder->menu->add([
            'text' => 'Users',
            'route' => 'user.index',
            'icon' => 'fas fa-fw fa-users',
            'role' => ['superadmin', 'admin']
        ]);
        $seeder->menu->add([
            'text' => 'Roles',
            'route' => 'role.index',
            'icon' => 'fas fa-fw fa-user-shield',
            'role' => 'superadmin',
        ]);
        $seeder->menu->add([
            'text' => 'Permissions',
            'route' => 'permission.index',
            'icon' => 'fas fa-fw fa-key',
            'role' => 'superadmin',
        ]);

        $seeder->menu->add([
            'text' => 'Menu',
            'route' => 'menu.index',
            'icon' => 'fas fa-fw fa-bars',
            'role' => 'superadmin',
        ]);
        Cache::forget('menus');
    }
}

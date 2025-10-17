<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SeedCoreDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'core:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the database with core data (permissions, roles, and menus).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('db:seed', ['--class' => 'Database\Seeders\CategoryPermissionSeeder']);
        $this->call('db:seed', ['--class' => 'Database\Seeders\RoleSeeder']);
        $this->call('db:seed', ['--class' => 'Database\Seeders\MenuSeeder']);
    }
}

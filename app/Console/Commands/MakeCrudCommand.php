<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCrudCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:crud {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scaffold a new CRUD resource.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');

        $this->createController($name);
        $this->createRepository($name);
        $this->createRequest($name);
        $this->createViews($name);
        $this->createModel($name);
        $this->createMigration($name);

        $this->info('Controller, Repository, Request, Views, Model and Migration created successfully.');
    }

    protected function createController($name)
    {
        $path = app_path("Http/Controllers/{$name}Controller.php");
        $this->createFile($name, $path, 'controller');
    }

    protected function createRepository($name)
    {
        $path = app_path("Repositories/{$name}Repository.php");
        $this->createFile($name, $path, 'repository');
    }

    protected function createRequest($name)
    {
        $path = app_path("Http/Requests/{$name}Request.php");
        $this->createFile($name, $path, 'request');
    }

    protected function createViews($name)
    {
        $viewPath = resource_path('views/' . Str::snake($name, '-'));

        if (!File::isDirectory($viewPath)) {
            File::makeDirectory($viewPath, 0755, true, true);
        }

        $views = ['index', 'create', 'edit', 'action', 'form'];

        foreach ($views as $view) {
            $newFilePath = "{$viewPath}/{$view}.blade.php";
            if (File::exists($newFilePath)) {
                $this->error("File {$newFilePath} already exists!");
                continue;
            }

            $content = "@extends('base-page.{$view}')";
            File::put($newFilePath, $content);
        }
    }

    protected function createModel($name)
    {
        $path = app_path("Models/{$name}.php");
        $this->createFile($name, $path, 'model');
    }

    protected function createMigration($name)
    {
        $tableName = Str::plural(Str::snake($name));
        $migrationName = "create_{$tableName}_table";
        $timestamp = now()->format('Y_m_d_His');
        $path = database_path("migrations/{$timestamp}_{$migrationName}.php");

        $stub = File::get(base_path("stubs/migration.stub"));
        $stub = Str::replace('{{tableName}}', $tableName, $stub);

        File::put($path, $stub);
    }

    protected function createFile($name, $path, $stubName)
    {
        if (File::exists($path)) {
            $this->error("File {$path} already exists!");
            return;
        }

        $stub = File::get(base_path("stubs/{$stubName}.stub"));
        $stub = Str::replace('{{name}}', $name, $stub);

        $directory = File::dirname($path);
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        File::put($path, $stub);
    }
}

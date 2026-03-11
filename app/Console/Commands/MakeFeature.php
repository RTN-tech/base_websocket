<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeFeature extends Command
{
    protected $signature = 'make:feature {name}
                            {--s|service : Créer le service}
                            {--r|repository : Créer le repository}
                            {--m|migration : Créer la migration}';

    protected $description = 'Génère un module Domain complet (Model, Repository, Service, Controller, Migration)';

    public function handle()
    {
        $name = Str::studly($this->argument('name'));

        $withService   = $this->option('service');
        $withRepo      = $this->option('repository');
        $withMigration = $this->option('migration');

        // 1. Model (toujours créé)
        $this->createModel($name);

        // 2. Migration
        if ($withMigration) {
            $this->createMigration($name);
        }

        // 3. Repository
        if ($withRepo) {
            $this->createRepository($name);
        }

        // 4. Service
        if ($withService) {
            $this->createService($name);
        }

        // 5. Controller (toujours créé)
        $this->createController($name);

        $this->info("✔ Feature {$name} générée avec succès 🚀");
    }

    /* =====================================================
     | MODEL
     ===================================================== */
    protected function createModel(string $name): void
    {
        $path = app_path("Domains/{$name}/Models/{$name}.php");
        File::ensureDirectoryExists(dirname($path));

        if (File::exists($path)) {
            $this->warn("⚠ Model {$name} existe déjà");
            return;
        }

        File::put($path, <<<PHP
<?php

namespace App\Domains\\{$name}\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class {$name} extends Model
{
    use HasFactory;

    protected \$guarded = [];
}
PHP);

        $this->info("✔ Model {$name} créé");
    }

    /* =====================================================
     | MIGRATION
     ===================================================== */
    protected function createMigration(string $name): void
    {
        $table = Str::snake(Str::pluralStudly($name));

        $this->call('make:migration', [
            'name'     => "create_{$table}_table",
            '--create' => $table,
        ]);

        $this->info("✔ Migration pour {$table} créée");
    }

    /* =====================================================
     | REPOSITORY
     ===================================================== */
    protected function createRepository(string $name): void
    {
        $path = app_path("Domains/{$name}/Repositories/{$name}Repository.php");
        File::ensureDirectoryExists(dirname($path));

        if (File::exists($path)) {
            $this->warn("⚠ Repository {$name}Repository existe déjà");
            return;
        }

        File::put($path, <<<PHP
<?php

namespace App\Domains\\{$name}\Repositories;

use App\Domains\\{$name}\Models\\{$name};
use App\Repositories\BaseRepository;

class {$name}Repository extends BaseRepository
{
    public function __construct({$name} \$model)
    {
        parent::__construct(\$model);
    }
}
PHP);

        $this->info("✔ Repository {$name}Repository créé");
    }

    /* =====================================================
     | SERVICE
     ===================================================== */
    protected function createService(string $name): void
    {
        $path = app_path("Domains/{$name}/Services/{$name}Service.php");
        File::ensureDirectoryExists(dirname($path));

        if (File::exists($path)) {
            $this->warn("⚠ Service {$name}Service existe déjà");
            return;
        }

        File::put($path, <<<PHP
<?php

namespace App\Domains\\{$name}\Services;

use App\Domains\\{$name}\Repositories\\{$name}Repository;
use App\Services\BaseService;

class {$name}Service extends BaseService
{
    public function __construct({$name}Repository \$repository)
    {
        parent::__construct(\$repository);
    }
}
PHP);

        $this->info("✔ Service {$name}Service créé");
    }

    /* =====================================================
     | CONTROLLER
     ===================================================== */
    protected function createController(string $name): void
    {
        $path = app_path("Http/Controllers/{$name}Controller.php");
        File::ensureDirectoryExists(dirname($path));

        if (File::exists($path)) {
            $this->warn("⚠ Controller {$name}Controller existe déjà");
            return;
        }

        File::put($path, <<<PHP
<?php

namespace App\Http\Controllers;

use App\Domains\\{$name}\Services\\{$name}Service;
use Illuminate\Http\Request;

class {$name}Controller extends Controller
{
    protected {$name}Service \$service;

    public function __construct({$name}Service \$service)
    {
        \$this->service = \$service;
    }
}
PHP);

        $this->info("✔ Controller {$name}Controller créé");
    }
}
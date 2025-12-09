<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
class CreateCrudModule extends Command
{
    private $module;
    private $namespace;


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:crud {module} {--namespace=  : The namespace for CRUD structure}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a complete CRUD structure for module';


    private function setModule(string $module = ''):self{
        $this->module = $module;
        return $this;
    }

    private function setNamespace(string $namespace = ''){
        $this->namespace = $namespace;
        return $this;
    }
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->setModule($this->argument('module'))
        ->setNamespace($this->option('namespace'))
        ->generateController()
        ->generateRequest()
        ->generateResource()
        ->generateModel()
        ->generateRepo()
        ->generateServicesInterface()
        ->generateServices();

    }

    private function generateController():self{
        $stub = $this->getStubs('controller');
        $target = app_path("Http/Controllers/Api/V1/{$this->namespace}");
        $destination = "{$target}/{$this->module}Controller.php";
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $content = $this->createContent($stub);
        $this->put($destination, $content);
        return $this;
    }

    private function generateRequest():self{
        $target = app_path("Http/Requests/{$this->namespace}/{$this->module}");
        $table = Str::snake($this->module) . 's';
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $stubs = [
            'StoreRequest' => 'store-request',
            'UpdateRequest' => 'update-request',
            'BulkStoreRequest' => 'bulk-store-request',
            'BulkUpdateRequest' => 'bulk-update-request',
            'BulkDestroyRequest' => 'bulk-destroy-request',
        ];
        $extends = [
            [
                '{{table}}'
            ],
            [
                $table
            ]
        ];

        foreach ($stubs as $key => $fileName){
            $stubs = $this->getStubs($fileName);
            $content = $this->createContent($stubs, $extends);
            $destination = "{$target}/{$key}.php";
            $this->put($destination, $content);
        }
        return $this;
    }

    private function generateResource():self{
        $stub = $this->getStubs('resource');
        $target = app_path("Http/Resources/{$this->namespace}");
        $destination = "{$target}/{$this->module}Resource.php";
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $content = $this->createContent($stub);
        $this->put($destination, $content);
        return $this;
    }

    private function generateModel():self{
        $stub = $this->getStubs('model');
        $target = app_path("Models");
        $destination = "{$target}/{$this->module}.php";
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $content = $this->createContent($stub);
        $this->put($destination, $content);
        return $this;
    }

    private function generateRepo():self{
        $stub = $this->getStubs('repository');
        $target = app_path("Http/Repository/{$this->namespace}");
        $destination = "{$target}/{$this->module}Repo.php";
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $content = $this->createContent($stub);
        $this->put($destination, $content);
        return $this;
    }

    private function generateServicesInterface():self{
        $stub = $this->getStubs('services-interface');
        $target = app_path("Services/Interfaces/{$this->namespace}");
        $destination = "{$target}/{$this->module}ServicesInterface.php";
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $content = $this->createContent($stub);
        $this->put($destination, $content);
        return $this;
    }

    private function generateServices():self{
        $stub = $this->getStubs('services');
        $table = Str::snake($this->module) . 's';
        $target = app_path("Services/Impl/{$this->namespace}");
        $destination = "{$target}/{$this->module}Services.php";
        File::ensureDirectoryExists($target); // Kiem tra xem la cai folder dich co ton tai hay khong
        $extends = [
        [
            '{{table}}'
        ],
        [
            $table
        ]
        ];
        $content = $this->createContent($stub, $extends);
        $this->put($destination, $content);
        return $this;
    }

    private function createContent($content, ?array $extends = [] ){
        $newContent = str_replace([
            '{{namespace}}',
            '{{module}}',
            ...(isset($extends[0]) ? $extends[0] : [])
        ],[
            $this->namespace,
            $this->module,
            ...(isset($extends[1]) ? $extends[1] : [])
        ],$content);
        return $newContent;
    }

    private function put($destination, $content){
        if(!File::exists($destination)){
            File::put("{$destination}", $content);
    }
    }

    private function getStubs($fileName = ''):string{
        return File::get(resource_path("views/stubs/{$fileName}.stub"));
    }
}




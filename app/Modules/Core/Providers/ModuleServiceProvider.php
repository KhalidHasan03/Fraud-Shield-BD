<?php

declare(strict_types=1);

namespace App\Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;
use ReflectionClass;

abstract class ModuleServiceProvider extends ServiceProvider
{
    abstract protected function moduleName(): string;

    public function register(): void
    {
        $config = $this->moduleRoot().'/config.php';

        if (is_file($config)) {
            $this->mergeConfigFrom($config, $this->configKey());
        }
    }

    public function boot(): void
    {
        $root = $this->moduleRoot();
        $migrations = $root.'/database/migrations';

        if (is_dir($migrations)) {
            $this->loadMigrationsFrom($migrations);
        }

        foreach (['web', 'api'] as $route) {
            $file = $root.'/routes/'.$route.'.php';

            if (is_file($file)) {
                $this->loadRoutesFrom($file);
            }
        }

        $views = $root.'/resources/views';

        if (is_dir($views)) {
            $this->loadViewsFrom($views, $this->viewNamespace());
        }

        $lang = $root.'/lang';

        if (is_dir($lang)) {
            $this->loadTranslationsFrom($lang, $this->viewNamespace());
        }
    }

    protected function moduleRoot(): string
    {
        return dirname((new ReflectionClass($this))->getFileName(), 2);
    }

    protected function configKey(): string
    {
        return 'module_'.mb_strtolower($this->moduleName());
    }

    protected function viewNamespace(): string
    {
        return mb_strtolower($this->moduleName());
    }
}

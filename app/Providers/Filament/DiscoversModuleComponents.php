<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use Filament\Panel;

trait DiscoversModuleComponents
{
    protected function discoverModuleComponents(Panel $panel): Panel
    {
        foreach (config('modules.modules', []) as $module => $meta) {
            $root = app_path('Modules/'.$module.'/Filament');
            $namespace = 'App\\Modules\\'.$module.'\\Filament';

            foreach (['Resources', 'Pages', 'Widgets'] as $type) {
                $directory = $root.'/'.$type;

                if (! is_dir($directory)) {
                    continue;
                }

                match ($type) {
                    'Resources' => $panel->discoverResources(in: $directory, for: $namespace.'\\Resources'),
                    'Pages' => $panel->discoverPages(in: $directory, for: $namespace.'\\Pages'),
                    'Widgets' => $panel->discoverWidgets(in: $directory, for: $namespace.'\\Widgets'),
                };
            }
        }

        return $panel;
    }
}

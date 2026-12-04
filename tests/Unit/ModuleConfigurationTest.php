<?php

declare(strict_types=1);

use App\Modules\Core\Providers\ModuleServiceProvider;

it('registers each configured module provider', function (): void {
    $modules = config('modules.modules');

    expect($modules)->toBeArray()->not->toBeEmpty();

    $registered = require base_path('bootstrap/providers.php');

    foreach ($modules as $module => $meta) {
        expect($meta)->toHaveKeys(['provider', 'label', 'phase', 'owner']);
        expect($meta['provider'])->toBeString();
        expect(class_exists($meta['provider']))->toBeTrue("Provider for {$module} does not exist.");
        expect(is_subclass_of($meta['provider'], ModuleServiceProvider::class))->toBeTrue("Provider for {$module} must extend the module base provider.");
        expect($registered)->toContain($meta['provider']);
    }
});

it('uses strict types in module providers', function (): void {
    $files = glob(app_path('Modules/*/Providers/*.php'));

    expect($files)->toBeArray()->not->toBeEmpty();

    foreach ($files as $file) {
        expect(file_get_contents($file))->toContain('declare(strict_types=1);');
    }
});

it('keeps module phases within the delivery roadmap', function (): void {
    foreach (config('modules.modules') as $module => $meta) {
        expect($meta['phase'])->toBeInt()->toBeBetween(1, 10, "Module {$module} has an invalid phase.");
    }
});

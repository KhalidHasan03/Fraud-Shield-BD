<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\Pages;

use App\Modules\Cases\Filament\Resources\Cases\CaseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCases extends ListRecords
{
    protected static string $resource = CaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => auth()->user()?->can('cases.create') ?? false),
        ];
    }
}

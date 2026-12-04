<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Filament\Resources\PrivacyRequests\Schemas;

use App\Modules\Privacy\Models\PrivacyRequest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PrivacyRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('status')
                    ->options(PrivacyRequest::statuses())
                    ->required(),
                Textarea::make('response_notes')
                    ->label('Response notes')
                    ->rows(5)
                    ->maxLength(5000),
            ]);
    }
}

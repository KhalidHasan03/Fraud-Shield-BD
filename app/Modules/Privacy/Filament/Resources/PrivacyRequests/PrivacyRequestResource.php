<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Filament\Resources\PrivacyRequests;

use App\Modules\Privacy\Filament\Resources\PrivacyRequests\Pages\EditPrivacyRequest;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\Pages\ListPrivacyRequests;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\Pages\ViewPrivacyRequest;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\Schemas\PrivacyRequestForm;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\Schemas\PrivacyRequestInfolist;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\Tables\PrivacyRequestsTable;
use App\Modules\Privacy\Models\PrivacyRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

final class PrivacyRequestResource extends Resource
{
    protected static ?string $model = PrivacyRequest::class;

    protected static ?string $recordTitleAttribute = 'public_id';

    protected static ?string $navigationLabel = 'Privacy requests';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    public static function form(Schema $schema): Schema
    {
        return PrivacyRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PrivacyRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PrivacyRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPrivacyRequests::route('/'),
            'view' => ViewPrivacyRequest::route('/{record}'),
            'edit' => EditPrivacyRequest::route('/{record}/edit'),
        ];
    }
}

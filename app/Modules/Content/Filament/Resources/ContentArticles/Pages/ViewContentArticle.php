<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentArticles\Pages;

use App\Modules\Content\Filament\Resources\ContentArticles\ContentArticleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContentArticle extends ViewRecord
{
    protected static string $resource = ContentArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

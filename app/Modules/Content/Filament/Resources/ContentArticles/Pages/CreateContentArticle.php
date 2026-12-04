<?php

declare(strict_types=1);

namespace App\Modules\Content\Filament\Resources\ContentArticles\Pages;

use App\Modules\Content\Filament\Resources\ContentArticles\ContentArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContentArticle extends CreateRecord
{
    protected static string $resource = ContentArticleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['author_id'] = auth()->id();

        return $data;
    }
}

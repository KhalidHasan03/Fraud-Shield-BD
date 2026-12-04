<?php

declare(strict_types=1);

namespace App\Modules\Content\Providers;

use App\Modules\Content\Models\ContentArticle;
use App\Modules\Content\Models\ContentCategory;
use App\Modules\Content\Policies\ContentArticlePolicy;
use App\Modules\Content\Policies\ContentCategoryPolicy;
use App\Modules\Core\Providers\ModuleServiceProvider;
use Illuminate\Support\Facades\Gate;

final class ContentServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Content';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(ContentArticle::class, ContentArticlePolicy::class);
        Gate::policy(ContentCategory::class, ContentCategoryPolicy::class);
    }
}

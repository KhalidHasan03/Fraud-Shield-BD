<?php

declare(strict_types=1);

namespace App\Modules\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Content\Models\ContentArticle;
use App\Modules\Content\Models\ContentCategory;
use Illuminate\Contracts\View\View;

final class LearnController extends Controller
{
    public function index(): View
    {
        $categories = ContentCategory::query()
            ->where('is_active', true)
            ->withCount([
                'articles' => static fn ($query) => $query->published(),
            ])
            ->orderBy('sort_order')
            ->get();

        $articles = ContentArticle::query()
            ->published()
            ->with('category')
            ->orderByDesc('published_at')
            ->get();

        return view('content.index', [
            'categories' => $categories,
            'articles' => $articles,
        ]);
    }

    public function show(string $slug): View
    {
        $article = ContentArticle::query()
            ->published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = ContentArticle::query()
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('content.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }
}

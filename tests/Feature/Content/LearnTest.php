<?php

declare(strict_types=1);

use App\Modules\Content\Database\Seeders\ContentSeeder;
use App\Modules\Content\Models\ContentArticle;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(ContentSeeder::class);
});

it('lists published guides publicly', function (): void {
    $this->get(route('content.index'))
        ->assertOk()
        ->assertSee(__('content.title'))
        ->assertSee('ভুয়া পেমেন্ট অনুরোধ চেনার উপায়');
});

it('lists guides in english when the locale is english', function (): void {
    $this->withSession(['locale' => 'en'])
        ->get(route('content.index'))
        ->assertOk()
        ->assertSee('How to spot a fake payment request');
});

it('shows a published guide', function (): void {
    $article = ContentArticle::query()->where('slug', 'what-to-do-after-fraud')->firstOrFail();

    $this->get(route('content.show', $article->slug))
        ->assertOk()
        ->assertSee('প্রতারণার শিকার হলে কী করবেন')
        ->assertSee(__('content.report_cta'));
});

it('hides draft and future guides from the public', function (): void {
    $draft = ContentArticle::query()->create([
        'slug' => 'hidden-draft',
        'status' => ContentArticle::STATUS_DRAFT,
        'title_bn' => 'খসড়া নির্দেশনা',
        'title_en' => 'Hidden draft guide',
        'body_bn' => 'খসড়া',
        'body_en' => 'Draft body',
    ]);

    $future = ContentArticle::query()->create([
        'slug' => 'future-guide',
        'status' => ContentArticle::STATUS_PUBLISHED,
        'title_bn' => 'ভবিষ্যৎ নির্দেশনা',
        'title_en' => 'Future guide',
        'body_bn' => 'ভবিষ্যৎ',
        'body_en' => 'Future body',
        'published_at' => now()->addDay(),
    ]);

    $this->get(route('content.index'))
        ->assertOk()
        ->assertDontSee('Hidden draft guide')
        ->assertDontSee('Future guide');

    $this->get(route('content.show', $draft->slug))->assertNotFound();
    $this->get(route('content.show', $future->slug))->assertNotFound();
});

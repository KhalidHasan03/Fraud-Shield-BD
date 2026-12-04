<?php

declare(strict_types=1);

namespace App\Modules\Content\Models;

use App\Modules\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property int|null $category_id
 * @property int|null $author_id
 * @property string $slug
 * @property string $status
 * @property string $title_bn
 * @property string $title_en
 * @property string|null $summary_bn
 * @property string|null $summary_en
 * @property string $body_bn
 * @property string $body_en
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ContentArticle extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'author_id',
        'slug',
        'status',
        'title_bn',
        'title_en',
        'summary_bn',
        'summary_en',
        'body_bn',
        'body_en',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $article): void {
            $article->public_id ??= (string) Str::ulid();
        });
    }

    /**
     * @return BelongsTo<ContentCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ContentCategory::class, 'category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @param  Builder<ContentArticle>  $query
     * @return Builder<ContentArticle>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function title(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        return (string) ($this->{'title_'.$locale} ?? $this->title_en);
    }

    public function summary(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        return $this->{'summary_'.$locale} ?? $this->summary_en;
    }

    public function body(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        return (string) ($this->{'body_'.$locale} ?? $this->body_en);
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PUBLISHED => 'Published',
            self::STATUS_ARCHIVED => 'Archived',
        ];
    }
}

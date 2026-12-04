<?php

declare(strict_types=1);

namespace App\Modules\Content\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property string $slug
 * @property string $name_bn
 * @property string $name_en
 * @property string|null $description_bn
 * @property string|null $description_en
 * @property int $sort_order
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ContentCategory extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name_bn',
        'name_en',
        'description_bn',
        'description_en',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $category): void {
            $category->public_id ??= (string) Str::ulid();
        });
    }

    /**
     * @return HasMany<ContentArticle, $this>
     */
    public function articles(): HasMany
    {
        return $this->hasMany(ContentArticle::class, 'category_id');
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        return (string) ($this->{'name_'.$locale} ?? $this->name_en);
    }

    public function description(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        return $this->{'description_'.$locale} ?? $this->description_en;
    }
}

<?php

declare(strict_types=1);

namespace App\Modules\Location\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property string $name_bn
 * @property string $name_en
 * @property string $slug
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Division extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name_bn',
        'name_en',
        'slug',
    ];

    /**
     * @return HasMany<District, $this>
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    /**
     * @return HasManyThrough<Upazila, District, $this>
     */
    public function upazilas(): HasManyThrough
    {
        return $this->hasManyThrough(Upazila::class, District::class);
    }

    public function displayName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'bn' ? $this->name_bn : $this->name_en;
    }
}

<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Models;

use App\Modules\Identity\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $channel
 * @property string $event
 * @property bool $enabled
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class NotificationPreference extends Model
{
    public const CHANNEL_IN_APP = 'in_app';

    public const CHANNEL_MAIL = 'mail';

    public const EVENT_REPORT_UPDATES = 'report_updates';

    public const EVENT_CASE_UPDATES = 'case_updates';

    public const EVENT_SECURITY = 'security';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'channel',
        'event',
        'enabled',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

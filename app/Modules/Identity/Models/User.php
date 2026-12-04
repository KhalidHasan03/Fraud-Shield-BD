<?php

declare(strict_types=1);

namespace App\Modules\Identity\Models;

use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $public_id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $locale
 * @property string $timezone
 * @property string $status
 * @property Carbon|null $last_login_at
 * @property array<string, mixed>|null $notification_preferences
 * @property array<string, mixed>|null $privacy_settings
 * @property string|null $app_authentication_secret
 * @property array<string>|null $app_authentication_recovery_codes
 * @property bool $legal_hold
 * @property Carbon|null $anonymized_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, Notifiable;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_DEACTIVATED = 'deactivated';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'locale',
        'timezone',
        'status',
        'last_login_at',
        'notification_preferences',
        'privacy_settings',
        'legal_hold',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'notification_preferences' => 'array',
            'privacy_settings' => 'array',
            'legal_hold' => 'boolean',
            'anonymized_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            $user->public_id ??= (string) Str::ulid();
        });
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->hasAnyRole([
                'super_admin',
                'administrator',
                'partner_manager',
                'auditor',
            ]),
            'staff' => $this->hasAnyRole([
                'super_admin',
                'moderator',
                'senior_moderator',
                'investigator',
                'lead_investigator',
                'analyst',
                'evidence_officer',
                'support_agent',
                'content_editor',
                'auditor',
            ]),
            default => false,
        };
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isStaff(): bool
    {
        return $this->hasAnyRole([
            'moderator',
            'senior_moderator',
            'investigator',
            'lead_investigator',
            'analyst',
            'evidence_officer',
            'support_agent',
            'content_editor',
            'auditor',
            'administrator',
            'partner_manager',
            'super_admin',
        ]);
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['administrator', 'super_admin']);
    }

    public function requiresTwoFactor(): bool
    {
        if (! (bool) config('security.two_factor.require_for_privileged', true)) {
            return false;
        }

        return $this->hasAnyRole((array) config('security.two_factor.roles', []));
    }

    public function hasEnabledTwoFactor(): bool
    {
        return filled($this->getAppAuthenticationSecret());
    }

    public function preferredLocale(): string
    {
        return in_array($this->locale, ['bn', 'en'], true) ? $this->locale : 'bn';
    }
}

<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Services;

use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Identity\Models\User;
use App\Modules\Privacy\Exceptions\LegalHoldException;
use App\Modules\Reporting\Models\Report;
use App\Modules\Reporting\Models\ReportMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

final class UserAnonymizer
{
    public function anonymize(User $user): void
    {
        if ($user->legal_hold) {
            throw LegalHoldException::forUser((int) $user->getKey());
        }

        DB::transaction(function () use ($user): void {
            Report::query()
                ->where('reporter_id', $user->getKey())
                ->update([
                    'reporter_id' => null,
                    'contact_name' => null,
                    'contact_email' => null,
                    'contact_phone' => null,
                    'contact_verified_at' => null,
                ]);

            ReportMessage::query()
                ->where('sender_id', $user->getKey())
                ->update(['sender_id' => null]);

            EvidenceFile::query()
                ->where('uploader_id', $user->getKey())
                ->update(['uploader_id' => null]);

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $user->getKey())->delete();
            }

            $user->forceFill([
                'name' => 'Deleted user '.$user->getKey(),
                'email' => 'deleted+'.$user->getKey().'@anon.invalid',
                'password' => Hash::make(Str::random(64)),
                'email_verified_at' => null,
                'remember_token' => null,
                'last_login_at' => null,
                'status' => User::STATUS_DEACTIVATED,
                'notification_preferences' => null,
                'privacy_settings' => null,
                'app_authentication_secret' => null,
                'app_authentication_recovery_codes' => null,
                'legal_hold' => false,
                'anonymized_at' => now(),
            ])->save();

            $user->syncRoles([]);
        });
    }
}

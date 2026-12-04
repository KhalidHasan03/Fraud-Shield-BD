<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->ulid('public_id')->nullable()->unique()->after('id');
            $table->string('locale', 5)->default('bn')->after('password');
            $table->string('timezone', 64)->default('Asia/Dhaka')->after('locale');
            $table->string('status', 20)->default('active')->index()->after('timezone');
            $table->timestamp('last_login_at')->nullable()->after('status');
            $table->json('notification_preferences')->nullable()->after('last_login_at');
            $table->json('privacy_settings')->nullable()->after('notification_preferences');
        });

        DB::table('users')
            ->whereNull('public_id')
            ->select('id')
            ->orderBy('id')
            ->each(function (object $user): void {
                DB::table('users')->where('id', $user->id)->update([
                    'public_id' => (string) Str::ulid(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'public_id',
                'locale',
                'timezone',
                'status',
                'last_login_at',
                'notification_preferences',
                'privacy_settings',
            ]);
        });
    }
};

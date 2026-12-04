<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Modules\Identity\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class CreateAdminCommand extends Command
{
    protected $signature = 'app:create-admin
                            {--name= : Full name}
                            {--email= : Email address}
                            {--password= : Password (minimum 12 characters)}';

    protected $description = 'Create or promote a verified super administrator';

    public function handle(): int
    {
        if (! Role::where('name', 'super_admin')->exists()) {
            $this->error('Roles are not seeded. Run: php artisan db:seed');

            return self::FAILURE;
        }

        $name = (string) ($this->option('name') ?: $this->ask('Full name'));
        $email = Str::lower((string) ($this->option('email') ?: $this->ask('Email address')));
        $password = (string) ($this->option('password') ?: $this->secret('Password'));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Enter a valid email address.');

            return self::FAILURE;
        }

        if (mb_strlen($password) < 12) {
            $this->error('Password must be at least 12 characters.');

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = Hash::make($password);
        $user->email_verified_at ??= now();
        $user->status = User::STATUS_ACTIVE;
        $user->locale ??= 'bn';
        $user->save();
        $user->assignRole('super_admin');

        $this->info("Super administrator ready: {$email}");

        return self::SUCCESS;
    }
}

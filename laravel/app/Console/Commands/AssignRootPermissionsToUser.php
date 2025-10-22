<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class AssignRootPermissionsToUser extends Command
{
    protected $signature = 'user:assign-root-permissions';

    protected $description = 'Assigns root rights to a user via email';

    public function handle(): int
    {
        $email = $this->ask('User email');

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User not found: $email");
            return self::FAILURE;
        }

        $user->givePermissionTo(config('permission.root-name'));

        $this->info("Success!");

        return self::SUCCESS;
    }
}

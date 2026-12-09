<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    // Makes the manager and front desk logins on the live site.
    // The passwords come from Azure's settings, so they are never in the code.
    public function run(): void
    {
        $this->makeStaff('Manager', env('MANAGER_EMAIL'), env('MANAGER_PASSWORD'), 'manager');
        $this->makeStaff('Front Desk', env('DESK_EMAIL'), env('DESK_PASSWORD'), 'front_desk');
    }

    private function makeStaff(string $name, ?string $email, ?string $password, string $role): void
    {
        // Skip if the settings are missing
        if (! $email || ! $password) {
            return;
        }

        // If the account is already there, just set the password.
        // This is how to reset a forgotten staff password: add the setting in Azure and restart.
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->password = $password; // gets hashed by the User model
            $user->save();

            return;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password, // gets hashed by the User model
        ]);

        // role isn't fillable (so guests can't make themselves staff), so set it by hand
        $user->role = $role;
        $user->email_verified_at = now();
        $user->save();
    }
}

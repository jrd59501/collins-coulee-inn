<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;

class UpdateUserPassword implements UpdatesUserPasswords
{
    use PasswordValidationRules;

    // Changes the password from the Account page. They need the old one first
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'current_password' => $this->currentPasswordRules(),
            'password' => $this->passwordRules(),
        ], [
            'current_password.current_password' => 'That isn\'t your current password.',
        ])->validateWithBag('updatePassword');

        // The User model hashes this automatically
        $user->forceFill([
            'password' => $input['password'],
        ])->save();
    }
}

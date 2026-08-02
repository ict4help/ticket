<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserService
{
    /**
     * Find an existing user by email or create one.
     */
    public static function createUser(string $email, ?string $name = null): User
    {
        return User::firstOrCreate(
            [
                'email' => strtolower(trim($email))
            ],
            [
                'name'       => $name ?: Str::headline(Str::before($email, '@')),
                'role'       => 'User',
                'status'     => 'Active',
                'company_id' => 0,
                'password'   => Hash::make(Str::random(32)),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
                'created_at' => Now(),
                'updated_at' => Now(),
                'deleted_at' => null,
            ]
        );
    }
}
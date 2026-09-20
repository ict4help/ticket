<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Mail\WelcomeUserMail;
use App\Models\User;

class UserService
{
    /**
     * Find an existing user by email or create one.
     */
    public static function createCustomer(string $email, ?string $name = null): User
    {
        $email = strtolower(trim($email));

        $user = User::withTrashed()->where('email', $email)->first();

        // dd($user);

        if (!$user) {
            $user = User::firstOrCreate(
                [
                    'email' => $email,
                ],
                [
                    // 'name'              => $name ?: Str::headline(Str::before($email, '@')),
                    'name'              => 'Customer',
                    'role'              => 'User',
                    'status'            => 'Active',
                    'company_id'        => 0,
                    'department_id'     => 0,
                    'password'          => Hash::make(Str::random(64)),
                    'email_verified_at' => null,
                    'created_by'        => auth()->id(),
                    'updated_by'        => auth()->id(),
                ]
            );

            Mail::to($user)->send(new WelcomeUserMail($user));
        }        

        /*if ($user->wasRecentlyCreated) {
            Mail::to($user)->send(new WelcomeUserMail($user));
        }*/

        return $user;
    }
}
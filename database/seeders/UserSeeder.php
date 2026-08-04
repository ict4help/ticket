<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // User::factory()->create();

        // We canot use factory for more than 1 user, so we have to add them here
        User::insert([
            [
                'name' => 'Agent',
                'role' => 'Agent',
                'status' => 'Active',
                'company_id' => null,
                'email' => 'agent@admin.com',
                'password' => Hash::make('agent123456'),
                'created_by' => 2,
                'updated_by' => 2,
            ],
            [
                'name' => 'User',
                'role' => 'User',
                'status' => 'Active',
                'company_id' => null,
                'email' => 'user@admin.com',
                'password' => Hash::make('user123456'),
                'created_by' => 2,
                'updated_by' => 2,
            ],
        ]);
    }
}

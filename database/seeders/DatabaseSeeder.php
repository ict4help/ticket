<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\ArticleNote;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // We canot use User Factory for more than 1 user, so we have to add them with Insert
        User::insert([
            [
                'name' => 'Agent',
                'role' => 'Agent',
                'status' => 'Active',
                'company_id' => null,
                'email' => 'agent@admin.com',
                'password' => Hash::make('agent123456'),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'name' => 'User',
                'role' => 'User',
                'status' => 'Active',
                'company_id' => null,
                'email' => 'user@admin.com',
                'password' => Hash::make('user123456'),
                'created_by' => 1,
                'updated_by' => 1,
            ],
        ]);

        // User::factory()->create();
        Company::factory()->count(10)->create();
        Ticket::factory()->count(1000)->create();
        Article::factory()->count(5000)->create();
        ArticleNote::factory()->count(500)->create();

        // Create other users for test if needed
        // User::factory()->count(10)->create();
    }
}

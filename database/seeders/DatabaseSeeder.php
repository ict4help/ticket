<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\Customer;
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
        // User::factory()->create();
        Company::factory()->count(10)->create();
        // Customer::factory()->count(50)->create();      
        Ticket::factory()->count(100)->create();
        Article::factory()->count(1000)->create();
        ArticleNote::factory()->count(100)->create();

        // $company = Company::inRandomOrder()->first();        

        /*User::factory()->create([
            'name' => 'Agent',
            'role' => 'Agent',
            'status' => 'Active',
            'company_id'    => $company?->id,
            'email' => 'agent@admin.com',
            'password' => Hash::make('agent123456'),
            'created_by' => 2,
            'updated_by' => 2,
        ]);

        User::factory()->create([
            'name' => 'User',
            'role' => 'User',
            'status' => 'Active',
            'company_id'    => $company?->id,
            'email' => 'user@admin.com',
            'password' => Hash::make('user123456'),
            'created_by' => 2,
            'updated_by' => 2,
        ]);*/


        // Create other users for test if needed
        // User::factory()->count(10)->create();
    }
}

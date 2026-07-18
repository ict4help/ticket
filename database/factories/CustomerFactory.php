<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Customer;
use App\Models\Company;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        $company = Company::inRandomOrder()->first();

        return [            
            'name'          => fake()->name(),
            'email'         => fake()->unique()->safeEmail(),
            'company_id'    => $company?->id,
            'created_by'    => 2,
            'updated_by'    => 2,
        ];
    }
}
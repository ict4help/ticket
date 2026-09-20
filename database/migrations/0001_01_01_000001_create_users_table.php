<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->string('status', 9);
            $table->string('role', 6);            
            $table->unsignedInteger('company_id')->nullable();
            $table->unsignedInteger('department_id')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // Insert some stuff
        DB::table('users')->insert(
            array(
                [
                    'id' => 1,
                    'name' => 'Admin',
                    'status' => 'Active',
                    'role' => 'Admin',                    
                    'company_id' => null,
                    'email' => 'admin@admin.com',
                    'password' => Hash::make('admin123456'),
                    'created_by' => 2,
                    'updated_by' => 2,
                    'created_at' => Now(),
                    'updated_at' => Now(),
                    'deleted_at' => null,
                ],
                [
                    'id' => 2,
                    'name' => 'System',
                    'status' => 'Inactive',
                    'role' => 'System',                    
                    'company_id' => null,
                    'email' => 'system@admin.com',
                    'password' => Hash::make(Str::random(32)),
                    'created_by' => 2,
                    'updated_by' => 2,
                    'created_at' => Now(),
                    'updated_at' => Now(),
                    'deleted_at' => null,
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

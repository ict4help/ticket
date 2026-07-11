<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('appname', 45);
            $table->string('appstatus', 8);
            $table->string('email', 100);
            $table->string('timezone', 8);
            $table->string('imgheight', 5);
            $table->string('imgwidth', 5);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'appname' => 'Ticket Management System',
                'appstatus' => 'Active',
                'email' => 'contact@admin.com',
                'imgheight' => '40',
                'imgwidth' => '40',
                'timezone' => 'UTC',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

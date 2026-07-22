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
            $table->string('appstatus', 45);
            $table->string('license', 45);
            $table->string('licenseserverpath', 45);
            $table->string('appemail', 45);
            $table->string('timezone', 45);
            $table->string('cronjobstatus', 10);
            $table->string('logoheight', 5);
            $table->string('logowidth', 5);
            $table->string('appversion', 45);
            $table->string('mfastatus', 45);
            $table->string('useraction_status', 10);
            $table->unsignedInteger('useraction_changes_length');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'appname' => 'Ticket Management System',
                'appstatus' => 'Active',
                'license' => '0',
                'licenseserverpath' => 'http://pms.allinsidemarket.eu',
                'logoheight' => '40',
                'logowidth' => '40',
                'appemail' => 'tms@localhost.com',
                'timezone' => 'UTC',
                'cronjobstatus' => 'Disabled',
                'appversion' => '2.1.0',
                'mfastatus' => 'Disabled',
                'useraction_status' => 'Enabled',
                'useraction_changes_length' => 40,
                'created_by' => 2,
                'updated_by' => 2,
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

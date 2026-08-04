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
            $table->unsignedInteger('logoheight');
            $table->unsignedInteger('logowidth');
            $table->string('appemail', 45);
            $table->string('timezone', 45);
            $table->string('website', 45)->nullable();
            $table->string('appversion', 45);
            $table->unsignedInteger('email_fetch_limit');
            $table->string('email_fetch_folder', 45);
            $table->string('email_processed_folder', 45)->nullable();
            $table->string('email_mark_seen', 10);
            $table->string('email_move_processed', 10);
            $table->string('mfastatus', 45);
            $table->string('useraction_status', 10);
            $table->string('cronjobstatus', 10);            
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
                'licenseserverpath' => 'https://pms.allinsidemarket.eu',
                'logoheight' => 40,
                'logowidth' => 40,
                'appemail' => 'tms@localhost.com',
                'timezone' => 'UTC',
                'website' => 'http://localhost.com',
                'appversion' => '2.1.0',
                'email_fetch_limit' => 5,
                'email_fetch_folder' => 'INBOX',
                'email_processed_folder' => '',
                'email_mark_seen' => 'Enabled',
                'email_move_processed' => 'Enabled',
                'mfastatus' => 'Disabled',
                'useraction_status' => 'Enabled',
                'cronjobstatus' => 'Disabled',                                                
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

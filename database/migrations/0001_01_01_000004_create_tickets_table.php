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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('ticket_number');
            $table->string('status', 10)->nullable()->index(); //'New', 'Open', 'Closed', 'Junk'
            $table->string('priority', 10)->nullable()->index(); //'Critical', 'High',  'Medium', 'Low'
            $table->string('title'); //Mail Subject
            $table->string('customer', 100); //Sender email
            $table->unsignedInteger('owner'); //User ID
            $table->unsignedInteger('created_by')->default(2);
            $table->unsignedInteger('updated_by')->default(2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

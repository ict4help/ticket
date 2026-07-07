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
            $table->enum('status', ['New', 'Open', 'Draft',  'Pending', 'Resolved', 'Closed'])->nullable()->index();
            $table->enum('priority', ['Critical', 'High',  'Medium', 'Low'])->nullable()->index();
            $table->string('title'); //Mail Subject
            $table->string('customer', 100); //Sender email
            $table->unsignedInteger('owner'); //User ID
            $table->unsignedInteger('article_count')->default(0);
            $table->unsignedInteger('attachment_count')->default(0);
            $table->unsignedInteger('last_article_id')->nullable()->index();
            $table->timestamp('last_reply_at')->nullable()->index();
            $table->timestamp('last_customer_reply_at')->nullable()->index();
            $table->timestamp('last_agent_reply_at')->nullable()->index();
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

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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            // Ticket
            $table->unsignedInteger('ticket_id')->index();
            $table->unsignedInteger('ticket_number')->index();

            // Status
            $table->string('status', 10)->nullable()->index(); //'Received', 'Draft', 'Send'

            // Email
            $table->string('a_from', 255);
            $table->text('a_to');
            $table->text('a_cc')->nullable();
            $table->text('a_bcc')->nullable();

            $table->string('a_subject')->nullable();
            $table->string('a_body', 100)->nullable();

            // Incoming | Outgoing | Internal Note
            $table->string('direction', 10)->nullable()->index(); //Incoming', 'Outgoing', 'Internal'

            // Body type
            $table->boolean('is_html')->default(true);

            // Email Threading
            $table->string('message_id')->nullable()->unique();
            $table->string('in_reply_to')->nullable()->index();
            $table->text('references')->nullable();

            // Original email date
            $table->timestamp('mail_date')->nullable()->index();

            // Audit
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');

            $table->softDeletes();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

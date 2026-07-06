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

            // Email
            $table->string('a_from', 255);
            $table->text('a_to');
            $table->text('a_cc')->nullable();
            $table->text('a_bcc')->nullable();

            $table->string('a_subject')->nullable();
            $table->longText('a_body')->nullable();

            // Incoming | Outgoing | Internal Note
            $table->enum('direction', ['Incoming', 'Outgoing', 'Internal'])->default('Incoming')->index();

            // Body type
            $table->boolean('is_html')->default(true);

            // Email Threading
            $table->string('message_id')->nullable()->unique();
            $table->string('in_reply_to')->nullable()->index();
            $table->text('references')->nullable();

            // Original email date
            $table->timestamp('mail_date')->nullable()->index();

            // Outgoing status
            $table->enum('mail_status', ['Draft', 'Queued',  'Sending', 'Sent', 'Failed'])->nullable()->index();

            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable();

            // Audit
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
        Schema::dropIfExists('articles');
    }
};

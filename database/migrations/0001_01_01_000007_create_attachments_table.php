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
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('article_id');
            $table->unsignedInteger('ticket_number');

            // Original name of the file
            $table->string('filename')->nullable();
            $table->string('original_name')->nullable();

            // Storage Path
            $table->string('path');

            // File Type
            $table->string('mime_type')->nullable();

            // Dimension in bytes
            $table->unsignedInteger('size')->default(0);

            // For inline images from email
            $table->string('content_id')->nullable();
            $table->boolean('is_inline')->default(false);

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};

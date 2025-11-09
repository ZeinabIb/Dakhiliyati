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
        Schema::create('document_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type'); // e.g., 'criminal_record', 'birth_certificate', etc.
            $table->text('description')->nullable();
            $table->string('image_path')->nullable(); // Original template image
            $table->string('logo_path')->nullable(); // Logo image for template
            $table->longText('html_content'); // Digital HTML template
            $table->text('css_content')->nullable(); // Custom CSS
            $table->json('fields')->nullable(); // Template fields/variables
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_templates');
    }
};

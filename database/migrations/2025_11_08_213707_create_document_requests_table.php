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
        Schema::create('document_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_template_id')->constrained('document_templates')->onDelete('cascade');
            $table->string('location')->nullable(); // Location where document was issued (e.g., "جونية")
            $table->integer('request_number')->default(1); // Sequential number for this user+template combination
            $table->json('data')->nullable(); // Additional data used in the document
            $table->timestamps();
            
            // Ensure unique request numbers per user+template
            // Use custom name to avoid MySQL 64-character identifier limit
            $table->unique(['user_id', 'document_template_id', 'request_number'], 'doc_req_user_tmpl_reqnum_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_requests');
    }
};

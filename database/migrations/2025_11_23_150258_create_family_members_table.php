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
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The user who added this family member
            $table->string('name'); // Name in Arabic
            $table->string('surname')->nullable(); // Surname in Arabic
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('id_number')->nullable(); // ID number if available
            $table->string('gender')->nullable(); // ذكر/أنثى
            $table->string('marital_status')->nullable();
            $table->string('husband_name')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('neighborhood')->nullable();
            $table->string('governorate')->nullable();
            $table->string('district')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->string('blood_type', 10)->nullable();
            $table->string('relationship')->nullable(); // Relationship to user: زوج/زوجة, ابن/ابنة, أب, أم, etc.
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_members');
    }
};

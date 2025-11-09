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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('email');
            $table->string('image')->nullable()->after('password');
            // ID Card fields
            $table->string('surname')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('id_number')->nullable()->unique();
            $table->string('gender')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('husband_name')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('neighborhood')->nullable();
            $table->string('governorate')->nullable();
            $table->string('district')->nullable();
            $table->date('date_of_issue')->nullable();
            $table->string('blood_type', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'image',
                'surname',
                'father_name',
                'mother_name',
                'place_of_birth',
                'date_of_birth',
                'id_number',
                'gender',
                'marital_status',
                'husband_name',
                'registration_number',
                'neighborhood',
                'governorate',
                'district',
                'date_of_issue',
                'blood_type',
            ]);
        });
    }
};

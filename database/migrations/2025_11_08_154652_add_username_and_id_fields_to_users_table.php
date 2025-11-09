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
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users', 'image')) {
                $table->string('image')->nullable()->after('password');
            }
            // ID Card fields
            if (!Schema::hasColumn('users', 'surname')) {
                $table->string('surname')->nullable();
            }
            if (!Schema::hasColumn('users', 'father_name')) {
                $table->string('father_name')->nullable();
            }
            if (!Schema::hasColumn('users', 'mother_name')) {
                $table->string('mother_name')->nullable();
            }
            if (!Schema::hasColumn('users', 'place_of_birth')) {
                $table->string('place_of_birth')->nullable();
            }
            if (!Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable();
            }
            if (!Schema::hasColumn('users', 'id_number')) {
                $table->string('id_number')->nullable()->unique();
            }
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender')->nullable();
            }
            if (!Schema::hasColumn('users', 'marital_status')) {
                $table->string('marital_status')->nullable();
            }
            if (!Schema::hasColumn('users', 'husband_name')) {
                $table->string('husband_name')->nullable();
            }
            if (!Schema::hasColumn('users', 'registration_number')) {
                $table->string('registration_number')->nullable();
            }
            if (!Schema::hasColumn('users', 'neighborhood')) {
                $table->string('neighborhood')->nullable();
            }
            if (!Schema::hasColumn('users', 'governorate')) {
                $table->string('governorate')->nullable();
            }
            if (!Schema::hasColumn('users', 'district')) {
                $table->string('district')->nullable();
            }
            if (!Schema::hasColumn('users', 'date_of_issue')) {
                $table->date('date_of_issue')->nullable();
            }
            if (!Schema::hasColumn('users', 'blood_type')) {
                $table->string('blood_type', 10)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'username', 'image', 'surname', 'father_name', 'mother_name',
                'place_of_birth', 'date_of_birth', 'id_number', 'gender',
                'marital_status', 'husband_name', 'registration_number',
                'neighborhood', 'governorate', 'district', 'date_of_issue', 'blood_type'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

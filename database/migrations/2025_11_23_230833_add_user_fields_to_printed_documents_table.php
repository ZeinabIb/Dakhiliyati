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
        Schema::table('printed_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('printed_documents', 'user_id_number')) {
                $table->string('user_id_number')->nullable()->after('reference_number');
            }
            if (!Schema::hasColumn('printed_documents', 'user_name')) {
                $table->string('user_name')->nullable()->after('reference_number');
            }
            if (!Schema::hasColumn('printed_documents', 'user_email')) {
                $table->string('user_email')->nullable()->after('reference_number');
            }
            if (!Schema::hasColumn('printed_documents', 'user_username')) {
                $table->string('user_username')->nullable()->after('reference_number');
            }
            if (!Schema::hasColumn('printed_documents', 'user_password')) {
                $table->string('user_password')->nullable()->after('reference_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('printed_documents', function (Blueprint $table) {
            $table->dropColumn(['user_id_number', 'user_name', 'user_email', 'user_username', 'user_password']);
        });
    }
};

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
        Schema::table('document_requests', function (Blueprint $table) {
            // Check if columns exist before adding them (SQLite doesn't support IF NOT EXISTS)
            if (!Schema::hasColumn('document_requests', 'process_code')) {
                $table->string('process_code')->unique()->nullable()->after('request_number');
            }
            if (!Schema::hasColumn('document_requests', 'status')) {
                $table->enum('status', ['pending', 'mukhtar_review', 'ministry_review', 'administrative_officer', 'head_of_division', 'secretary', 'ready_for_collection', 'completed', 'rejected', 'returned'])->default('pending')->after('data');
            }
            if (!Schema::hasColumn('document_requests', 'current_step')) {
                $table->string('current_step')->nullable()->after('status');
            }
            if (!Schema::hasColumn('document_requests', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('current_step');
            }
            if (!Schema::hasColumn('document_requests', 'photo_verified')) {
                $table->boolean('photo_verified')->default(false)->after('photo_path');
            }
            if (!Schema::hasColumn('document_requests', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'processing', 'completed', 'failed'])->default('pending')->after('photo_verified');
            }
            if (!Schema::hasColumn('document_requests', 'payment_amount')) {
                $table->decimal('payment_amount', 10, 2)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('document_requests', 'payment_completed_at')) {
                $table->timestamp('payment_completed_at')->nullable()->after('payment_amount');
            }
            if (!Schema::hasColumn('document_requests', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('payment_completed_at');
            }
            if (!Schema::hasColumn('document_requests', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('rejection_reason');
            }
            if (!Schema::hasColumn('document_requests', 'reference_number')) {
                $table->string('reference_number')->nullable()->after('completed_at');
            }
            if (!Schema::hasColumn('document_requests', 'issued_by_user_id')) {
                $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->onDelete('set null')->after('reference_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            // Only drop if they exist
            $columns = [
                'process_code', 'status', 'current_step', 'photo_path', 'photo_verified',
                'payment_status', 'payment_amount', 'payment_completed_at',
                'rejection_reason', 'completed_at', 'reference_number', 'issued_by_user_id'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('document_requests', $column)) {
                    if ($column === 'issued_by_user_id') {
                        $table->dropForeign(['issued_by_user_id']);
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
};

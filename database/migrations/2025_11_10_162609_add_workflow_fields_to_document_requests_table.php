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
            $table->enum('status', ['pending', 'mukhtar_review', 'ministry_review', 'administrative_officer', 'head_of_division', 'secretary', 'ready_for_collection', 'completed', 'rejected', 'returned'])->default('pending');
            $table->string('current_step')->nullable();
            $table->string('process_code')->unique()->nullable(); // رمز العملية
            $table->string('photo_path')->nullable(); // Uploaded profile photo
            $table->boolean('photo_verified')->default(false);
            $table->enum('payment_status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->decimal('payment_amount', 10, 2)->nullable();
            $table->timestamp('payment_completed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('reference_number')->nullable(); // رقم المرجع
            $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->onDelete('set null'); // Issuing officer
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->dropForeign(['issued_by_user_id']);
            $table->dropColumn([
                'status',
                'current_step',
                'process_code',
                'photo_path',
                'photo_verified',
                'payment_status',
                'payment_amount',
                'payment_completed_at',
                'rejection_reason',
                'completed_at',
                'reference_number',
                'issued_by_user_id',
            ]);
        });
    }
};

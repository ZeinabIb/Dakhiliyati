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
        Schema::table('workflow_steps', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (!Schema::hasColumn('workflow_steps', 'step_label')) {
                $table->string('step_label')->nullable()->after('step_name');
            }
            if (!Schema::hasColumn('workflow_steps', 'step_order')) {
                $table->integer('step_order')->default(0)->after('step_label');
            }
            if (!Schema::hasColumn('workflow_steps', 'assigned_to_role')) {
                $table->string('assigned_to_role')->nullable()->after('step_order');
            }
            if (!Schema::hasColumn('workflow_steps', 'assigned_to_user_id')) {
                $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->onDelete('set null')->after('assigned_to_role');
            }
            if (!Schema::hasColumn('workflow_steps', 'status')) {
                $table->enum('status', ['pending', 'in_progress', 'approved', 'rejected', 'returned'])->default('pending')->after('assigned_to_user_id');
            }
            if (!Schema::hasColumn('workflow_steps', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
            if (!Schema::hasColumn('workflow_steps', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('workflow_steps', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('rejection_reason');
            }
            if (!Schema::hasColumn('workflow_steps', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('started_at');
            }
            if (!Schema::hasColumn('workflow_steps', 'completed_by_user_id')) {
                $table->foreignId('completed_by_user_id')->nullable()->constrained('users')->onDelete('set null')->after('completed_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workflow_steps', function (Blueprint $table) {
            $columns = [
                'step_label', 'step_order', 'assigned_to_role', 'assigned_to_user_id', 'status',
                'notes', 'rejection_reason', 'started_at', 'completed_at', 'completed_by_user_id'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('workflow_steps', $column)) {
                    if ($column === 'assigned_to_user_id' || $column === 'completed_by_user_id') {
                        $table->dropForeign([$column]);
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
};

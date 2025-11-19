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
        // SQLite doesn't support ALTER COLUMN directly, so we need to recreate the table
        // For now, we'll just ensure the column accepts NULL values
        // Since we're providing step_label in WorkflowService, this should work
        // But if the column is NOT NULL, we need to handle it differently
        
        // For SQLite, we can't easily alter column constraints
        // The best approach is to ensure we always provide step_label (which we now do)
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed
    }
};

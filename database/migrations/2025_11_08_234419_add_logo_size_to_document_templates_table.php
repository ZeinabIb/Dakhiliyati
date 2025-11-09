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
        Schema::table('document_templates', function (Blueprint $table) {
            if (!Schema::hasColumn('document_templates', 'logo_width')) {
                $table->integer('logo_width')->default(200)->after('logo_path');
            }
            if (!Schema::hasColumn('document_templates', 'logo_max_height')) {
                $table->integer('logo_max_height')->default(250)->after('logo_width');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_templates', function (Blueprint $table) {
            if (Schema::hasColumn('document_templates', 'logo_width')) {
                $table->dropColumn('logo_width');
            }
            if (Schema::hasColumn('document_templates', 'logo_max_height')) {
                $table->dropColumn('logo_max_height');
            }
        });
    }
};

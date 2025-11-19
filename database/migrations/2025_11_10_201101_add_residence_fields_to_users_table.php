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
            if (!Schema::hasColumn('users', 'place_of_residence')) {
                $table->string('place_of_residence')->nullable()->after('district');
            }
            if (!Schema::hasColumn('users', 'street')) {
                $table->string('street')->nullable()->after('place_of_residence');
            }
            if (!Schema::hasColumn('users', 'building')) {
                $table->string('building')->nullable()->after('street');
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('building');
            }
            if (!Schema::hasColumn('users', 'country')) {
                $table->string('country')->default('Lebanon')->after('city');
            }
            if (!Schema::hasColumn('users', 'profile_photo')) {
                $table->string('profile_photo')->nullable()->after('face_image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'place_of_residence')) {
                $table->dropColumn('place_of_residence');
            }
            if (Schema::hasColumn('users', 'street')) {
                $table->dropColumn('street');
            }
            if (Schema::hasColumn('users', 'building')) {
                $table->dropColumn('building');
            }
            if (Schema::hasColumn('users', 'city')) {
                $table->dropColumn('city');
            }
            if (Schema::hasColumn('users', 'country')) {
                $table->dropColumn('country');
            }
            if (Schema::hasColumn('users', 'profile_photo')) {
                $table->dropColumn('profile_photo');
            }
        });
    }
};

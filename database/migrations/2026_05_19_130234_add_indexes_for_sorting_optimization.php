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
        Schema::table('zones', function (Blueprint $table) {
            $table->index('name');
            $table->index('created_at');
        });

        Schema::table('zone_types', function (Blueprint $table) {
            $table->index('name');
            $table->index('created_at');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('mining_permits', function (Blueprint $table) {
            $table->index('valid_from');
            $table->index('valid_until');
            $table->index('created_at');
            $table->index('updated_at');
        });

        Schema::table('mining_locations', function (Blueprint $table) {
            $table->index('latitude');
            $table->index('longitude');
            $table->index('created_at');
            $table->index('updated_at');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->index('name');
            $table->index('created_at');
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('zones', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('zone_types', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('mining_permits', function (Blueprint $table) {
            $table->dropIndex(['valid_from']);
            $table->dropIndex(['valid_until']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['updated_at']);
        });

        Schema::table('mining_locations', function (Blueprint $table) {
            $table->dropIndex(['latitude']);
            $table->dropIndex(['longitude']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['updated_at']);
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['updated_at']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forest_areas', function (Blueprint $table) {
            $table->string('color', 7)->default('#3388ff')->after('type');
            $table->float('opacity')->default(0.35)->after('color');
            $table->boolean('visible_on_public')->default(true)->after('opacity');
            $table->text('description')->nullable()->after('visible_on_public');
            $table->string('geojson_file')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('forest_areas', function (Blueprint $table) {
            $table->dropColumn(['color', 'opacity', 'visible_on_public', 'description', 'geojson_file']);
        });
    }
};

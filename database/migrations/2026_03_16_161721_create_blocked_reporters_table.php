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
        Schema::create('blocked_reporters', function (Blueprint $table) {
            $table->id();
            $table->string('identifier')->unique(); // Can be IP or Contact (Phone/WA)
            $table->string('type'); // 'ip' or 'contact'
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blocked_reporters');
    }
};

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
        Schema::create('career_application_processes', function (Blueprint $table) {
            $table->id();
            $table->string('title_eng')->nullable();
            $table->string('title_ban')->nullable();
            $table->text('short_eng')->nullable();
            $table->text('short_ban')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_application_processes');
    }
};

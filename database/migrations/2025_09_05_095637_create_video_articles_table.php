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
        Schema::create('video_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title_eng')->nullable();
            $table->string('title_ban')->nullable();
            $table->string('slug')->nullable();
            $table->string('video_date_eng')->nullable();
            $table->string('video_date_ban')->nullable();
            $table->integer('count')->default(1);
            $table->string('video_url')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_articles');
    }
};

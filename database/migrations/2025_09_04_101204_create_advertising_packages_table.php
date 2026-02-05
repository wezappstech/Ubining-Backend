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
        Schema::create('advertising_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title_eng')->nullable();
            $table->string('slug')->nullable();
            $table->string('title_ban')->nullable();
            $table->string('price_eng')->nullable();
            $table->string('price_ban')->nullable();
            $table->text('short_eng')->nullable();
            $table->text('short_ban')->nullable();
            $table->longText('body_eng')->nullable();
            $table->longText('body_ban')->nullable();
            $table->integer('status')->default(1);
            $table->integer('sequence')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertising_packages');
    }
};

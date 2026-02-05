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
        Schema::create('sramabikashes', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
            $table->integer('cat_id')->nullable();
            $table->text('short')->nullable();
            $table->text('body')->nullable();
            $table->string('image')->nullable();
            $table->string('pdf')->nullable();
            $table->string('img_position')->nullable();
            $table->json('tag')->nullable();
            $table->string('author')->nullable();
            $table->string('lan')->default('eng');
            $table->integer('archive')->default(1);
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sramabikashes');
    }
};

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
        Schema::create('advertise_contacts', function (Blueprint $table) {
            $table->id();
            $table->text('short_eng')->nullable();
            $table->text('short_ban')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_eng')->nullable();
            $table->string('phone_ban')->nullable();
            $table->text('office_time_eng')->nullable();
            $table->text('office_time_ban')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertise_contacts');
    }
};

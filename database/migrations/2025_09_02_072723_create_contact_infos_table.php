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
        Schema::create('contact_infos', function (Blueprint $table) {
            $table->id();
            $table->string('phone_eng')->nullable();
            $table->string('phone_ban')->nullable();
            $table->string('mobile_eng')->nullable();
            $table->string('mobile_ban')->nullable();
            $table->string('email')->nullable();
            $table->text('office_time_eng')->nullable();
            $table->text('office_time_ban')->nullable();
            $table->text('dhaka_office_address_eng')->nullable();
            $table->text('dhaka_office_address_ban')->nullable();
            $table->text('work_address_eng')->nullable();
            $table->text('work_address_ban')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_infos');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adhan_sets', function (Blueprint $table) {
            $table->id();
            $table->string('alarm_label');
            $table->string('salah_name');
            $table->string('city_name');
            $table->date('alarm_for')->nullable();
            $table->unsignedInteger('minutes_before')->default(0);
            $table->string('voice_name');
            $table->boolean('enabled')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adhan_sets');
    }
};

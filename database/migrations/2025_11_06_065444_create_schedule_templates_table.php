<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->tinyInteger('weekday');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('label')->nullable();
            $table->timestamps();
            $table->unique(['room_id','weekday','start_time','end_time'], 'st_room_weekday_time_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_templates');
    }
};

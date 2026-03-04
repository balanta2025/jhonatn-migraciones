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
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('course_number');   // Número o código del curso
        $table->string('day');             // Día del curso
        $table->string('schedule')->nullable(); // Horario opcional

        // Relaciones
        $table->foreignId('area_id')
              ->constrained()
              ->onDelete('cascade');

        $table->foreignId('training_center_id')
              ->constrained()
              ->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};

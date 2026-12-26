<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('study_program_id')->constrained('study_programs')->cascadeOnDelete();
            $table->unsignedSmallInteger('graduation_year');
            $table->string('occupation')->nullable();
            $table->string('company')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};

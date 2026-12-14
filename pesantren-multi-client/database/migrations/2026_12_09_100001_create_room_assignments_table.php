<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_assignments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('client_id')->index();
            $table->unsignedBigInteger('student_id')->index();
            $table->string('student_name_snapshot')->nullable();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('status', 10)->default('active');
            // Terisi student_id hanya saat aktif; unique ini menjamin satu santri hanya satu kamar aktif.
            $table->unsignedBigInteger('active_student_id')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'active_student_id'], 'room_assign_one_active_per_student');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_assignments');
    }
};

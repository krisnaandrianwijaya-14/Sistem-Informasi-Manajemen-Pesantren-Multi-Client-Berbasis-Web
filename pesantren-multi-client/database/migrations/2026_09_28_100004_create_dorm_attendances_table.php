<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dorm_attendances', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('client_id')->index();
            $table->unsignedBigInteger('student_id')->index();
            $table->string('student_name_snapshot')->nullable();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->enum('session', ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya', 'malam'])->default('malam');
            $table->enum('status', ['present', 'late', 'absent', 'permission', 'sick'])->default('present');
            $table->date('date');
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'student_id', 'session', 'date'], 'dorm_att_unique_per_session');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dorm_attendances');
    }
};

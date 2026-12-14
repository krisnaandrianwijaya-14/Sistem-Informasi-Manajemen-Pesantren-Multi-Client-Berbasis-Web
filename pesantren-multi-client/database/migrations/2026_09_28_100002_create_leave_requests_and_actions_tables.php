<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('client_id')->index();
            $table->unsignedBigInteger('student_id')->index();
            $table->string('student_name_snapshot')->nullable();
            $table->string('student_nis_snapshot', 50)->nullable();
            $table->unsignedBigInteger('guardian_user_id')->nullable()->index();
            $table->string('permit_code', 50)->unique();
            $table->enum('leave_type', ['pulang', 'keluar_sementara', 'sakit', 'kegiatan_luar'])->default('keluar_sementara');
            $table->string('destination');
            $table->text('reason');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->enum('status', [
                'submitted',
                'reviewed',
                'approved',
                'validated_kamtib',
                'returned',
                'rejected',
                'cancelled',
            ])->default('submitted')->index();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['client_id', 'student_id', 'status']);
        });

        Schema::create('leave_actions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('client_id')->index();
            $table->foreignId('leave_request_id')->constrained('leave_requests')->cascadeOnDelete();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_role', 40);
            $table->string('action', 40);
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_actions');
        Schema::dropIfExists('leave_requests');
    }
};

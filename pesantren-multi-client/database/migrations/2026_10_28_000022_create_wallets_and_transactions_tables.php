<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('client_id')->index();
            $table->unsignedBigInteger('student_id')->index();
            $table->string('student_name_snapshot')->nullable();
            $table->string('student_nis_snapshot', 50)->nullable();
            $table->unsignedBigInteger('guardian_user_id')->nullable()->index();
            $table->unsignedBigInteger('balance')->default(0);
            $table->unsignedBigInteger('daily_limit')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['client_id', 'student_id']);
        });

        Schema::create('wallet_transactions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('client_id')->index();
            $table->foreignId('wallet_id')->constrained('wallets')->cascadeOnDelete();
            $table->string('reference_code', 60)->unique();
            $table->enum('type', ['topup', 'purchase', 'refund', 'adjustment']);
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('balance_before')->default(0);
            $table->unsignedBigInteger('balance_after')->default(0);
            $table->enum('status', ['pending', 'completed', 'rejected'])->default('completed')->index();
            $table->string('payment_method', 50)->nullable();
            $table->string('proof_path')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('wallets');
    }
};

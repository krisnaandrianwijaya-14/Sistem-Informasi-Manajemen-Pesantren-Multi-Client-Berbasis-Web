<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('wallets')) {
            Schema::create('wallets', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->bigInteger('balance')->default(0);
                $table->timestamps();
                $table->unique(['tenant_id', 'student_id']);
            });
        } else {
            if (! Schema::hasColumn('wallets', 'tenant_id')) {
                Schema::table('wallets', function (Blueprint $table): void {
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                });
            }

            if (Schema::hasColumn('wallets', 'client_id')) {
                DB::table('wallets')->whereNull('tenant_id')->update([
                    'tenant_id' => DB::raw('client_id'),
                ]);
            }

            if (! Schema::hasColumn('wallets', 'client_id')) {
                Schema::table('wallets', function (Blueprint $table): void {
                    $table->unsignedBigInteger('client_id')->nullable()->index();
                });

                DB::table('wallets')->whereNull('client_id')->update([
                    'client_id' => DB::raw('tenant_id'),
                ]);
            }

            if (Schema::hasColumn('wallets', 'student_name_snapshot') === false) {
                Schema::table('wallets', function (Blueprint $table): void {
                    $table->string('student_name_snapshot')->nullable();
                    $table->string('student_nis_snapshot', 50)->nullable();
                    $table->unsignedBigInteger('guardian_user_id')->nullable()->index();
                    $table->unsignedBigInteger('daily_limit')->nullable();
                    $table->boolean('is_active')->default(true);
                });
            }

            Schema::table('wallets', function (Blueprint $table): void {
                $table->unique(['tenant_id', 'student_id'], 'wallets_tenant_id_student_id_unique');
            });
        }

        if (! Schema::hasTable('wallet_topups')) {
            Schema::create('wallet_topups', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->index();
                $table->unsignedBigInteger('wallet_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('submitted_by');
                $table->unsignedBigInteger('amount');
                $table->string('proof_path');
                $table->string('sender_note')->nullable();
                $table->string('status', 10)->default('pending');
                $table->unsignedBigInteger('verified_by')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->string('review_note')->nullable();
                $table->timestamps();
                $table->index(['tenant_id', 'status', 'created_at']);
            });
        }

        if (Schema::hasTable('wallet_transactions')) {
            if (! Schema::hasColumn('wallet_transactions', 'tenant_id')) {
                Schema::table('wallet_transactions', function (Blueprint $table): void {
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                });
            }

            if (Schema::hasColumn('wallet_transactions', 'client_id')) {
                DB::table('wallet_transactions')->whereNull('tenant_id')->update([
                    'tenant_id' => DB::raw('client_id'),
                ]);
            }

            if (! Schema::hasColumn('wallet_transactions', 'reference')) {
                Schema::table('wallet_transactions', function (Blueprint $table): void {
                    $table->string('reference', 80)->nullable();
                });

                if (Schema::hasColumn('wallet_transactions', 'reference_code')) {
                    DB::table('wallet_transactions')->whereNull('reference')->update([
                        'reference' => DB::raw('reference_code'),
                    ]);
                }
            }

            if (! Schema::hasColumn('wallet_transactions', 'topup_id')) {
                Schema::table('wallet_transactions', function (Blueprint $table): void {
                    $table->unsignedBigInteger('topup_id')->nullable()->index();
                });
            }
        }
    }

    public function down(): void
    {
        // Tabel milik basis data bersama; migration ini sengaja tidak menghapusnya.
    }
};

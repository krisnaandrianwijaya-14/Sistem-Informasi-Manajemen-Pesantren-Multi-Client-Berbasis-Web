<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('student_cards')) {
            Schema::create('student_cards', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->string('qr_code', 64)->unique();
                $table->timestamp('issued_at')->nullable();
                $table->timestamp('revoked_at')->nullable()->index();
                $table->string('student_name_snapshot')->nullable();
                $table->string('student_nis_snapshot', 50)->nullable();
                $table->string('card_number', 50)->nullable()->unique();
                $table->string('qr_token', 128)->nullable()->unique();
                $table->string('status', 20)->default('active');
                $table->timestamp('expires_at')->nullable();
                $table->string('revoked_reason')->nullable();
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasColumn('student_cards', 'tenant_id')) {
            Schema::table('student_cards', function (Blueprint $table): void {
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
            });
        }

        if (Schema::hasColumn('student_cards', 'client_id')) {
            DB::table('student_cards')
                ->whereNull('tenant_id')
                ->update(['tenant_id' => DB::raw('client_id')]);
        }

        if (! Schema::hasColumn('student_cards', 'qr_code')) {
            Schema::table('student_cards', function (Blueprint $table): void {
                $table->string('qr_code', 64)->nullable();
            });

            if (Schema::hasColumn('student_cards', 'qr_token')) {
                DB::table('student_cards')
                    ->whereNull('qr_code')
                    ->update(['qr_code' => DB::raw('qr_token')]);
            }

            Schema::table('student_cards', function (Blueprint $table): void {
                $table->unique('qr_code');
            });
        }

        if (Schema::hasColumn('student_cards', 'tenant_id')
            && ! Schema::hasColumn('student_cards', 'client_id')) {
            Schema::table('student_cards', function (Blueprint $table): void {
                $table->unsignedBigInteger('client_id')->nullable()->index();
            });
        }

        if (Schema::hasColumn('student_cards', 'client_id')
            && Schema::hasColumn('student_cards', 'tenant_id')) {
            DB::table('student_cards')
                ->whereNull('client_id')
                ->update(['client_id' => DB::raw('tenant_id')]);
        }
    }

    public function down(): void
    {
        // Tabel milik basis data bersama; migration ini sengaja tidak menghapusnya.
    }
};

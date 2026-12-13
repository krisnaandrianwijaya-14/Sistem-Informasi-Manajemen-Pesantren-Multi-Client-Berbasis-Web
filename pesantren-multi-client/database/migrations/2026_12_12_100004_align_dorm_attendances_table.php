<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('dorm_attendances')) {
            return;
        }

        if (! Schema::hasColumn('dorm_attendances', 'tenant_id')) {
            Schema::table('dorm_attendances', function (Blueprint $table): void {
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
            });
        }

        if (Schema::hasColumn('dorm_attendances', 'client_id')) {
            DB::table('dorm_attendances')
                ->whereNull('tenant_id')
                ->update(['tenant_id' => DB::raw('client_id')]);
        }

        if (! Schema::hasColumn('dorm_attendances', 'client_id')) {
            Schema::table('dorm_attendances', function (Blueprint $table): void {
                $table->unsignedBigInteger('client_id')->nullable()->index();
            });
        }

        DB::table('dorm_attendances')
            ->whereNull('client_id')
            ->update(['client_id' => DB::raw('tenant_id')]);
    }

    public function down(): void
    {
        // Tabel milik basis data bersama; migration ini sengaja tidak menghapusnya.
    }
};

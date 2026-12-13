<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wallet_topups') && Schema::hasColumn('wallet_topups', 'proof_path')) {
            Schema::table('wallet_topups', function (Blueprint $table): void {
                $table->string('proof_path')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('wallet_topups') && Schema::hasColumn('wallet_topups', 'proof_path')) {
            Schema::table('wallet_topups', function (Blueprint $table): void {
                $table->string('proof_path')->nullable(false)->change();
            });
        }
    }
};

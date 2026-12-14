<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('wali_santri');
            }

            if (! Schema::hasColumn('users', 'client_id')) {
                $table->unsignedBigInteger('client_id')->nullable()->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $columns = array_filter(['role', 'client_id'], fn (string $col) => Schema::hasColumn('users', $col));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};

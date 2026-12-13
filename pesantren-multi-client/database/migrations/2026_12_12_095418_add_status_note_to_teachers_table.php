<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('teachers') && ! Schema::hasColumn('teachers', 'status_note')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->text('status_note')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('teachers') && Schema::hasColumn('teachers', 'status_note')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->dropColumn('status_note');
            });
        }
    }
};
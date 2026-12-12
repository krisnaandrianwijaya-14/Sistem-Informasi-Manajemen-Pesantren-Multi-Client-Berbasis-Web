<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (! Schema::hasColumn('clients', 'nsp')) {
                $table->string('nsp', 50)->nullable()->after('slug');
            }
            if (! Schema::hasColumn('clients', 'address')) {
                $table->text('address')->nullable()->after('nsp');
            }
            if (! Schema::hasColumn('clients', 'city')) {
                $table->string('city', 100)->nullable()->after('address');
            }
            if (! Schema::hasColumn('clients', 'estimated_students')) {
                $table->unsignedInteger('estimated_students')->nullable()->after('city');
            }
            if (! Schema::hasColumn('clients', 'pic_name')) {
                $table->string('pic_name')->nullable()->after('estimated_students');
            }
            if (! Schema::hasColumn('clients', 'pic_position')) {
                $table->string('pic_position', 100)->nullable()->after('pic_name');
            }
            if (! Schema::hasColumn('clients', 'pic_phone')) {
                $table->string('pic_phone', 30)->nullable()->after('pic_position');
            }
            if (! Schema::hasColumn('clients', 'pic_email')) {
                $table->string('pic_email')->nullable()->after('pic_phone');
            }
            if (! Schema::hasColumn('clients', 'trial_ends_at')) {
                $table->timestamp('trial_ends_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('clients', 'subscription_ends_at')) {
                $table->timestamp('subscription_ends_at')->nullable()->after('trial_ends_at');
            }
            if (! Schema::hasColumn('clients', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('subscription_ends_at');
            }
        });

        // Ubah kolom status jadi string(30) biar bebas nampung pending, trial, active, expired, rejected
        if (Schema::hasColumn('clients', 'status')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('status', 30)->default('pending')->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $columns = [
                'nsp',
                'address',
                'city',
                'estimated_students',
                'pic_name',
                'pic_position',
                'pic_phone',
                'pic_email',
                'trial_ends_at',
                'subscription_ends_at',
                'rejection_reason',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('clients', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

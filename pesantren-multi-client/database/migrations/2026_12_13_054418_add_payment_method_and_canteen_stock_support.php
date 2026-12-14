<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wallet_transactions')) {
            if (Schema::hasColumn('wallet_transactions', 'payment_method')) {
                Schema::table('wallet_transactions', function (Blueprint $table): void {
                    $table->string('payment_method', 50)->nullable()->default('qr')->change();
                });
            }

            if (Schema::hasColumn('wallet_transactions', 'wallet_id')) {
                Schema::table('wallet_transactions', function (Blueprint $table): void {
                    $table->unsignedBigInteger('wallet_id')->nullable()->change();
                });
            }
        }

        if (! Schema::hasTable('canteen_stocks')) {
            Schema::create('canteen_stocks', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->index();
                $table->string('category', 80);
                $table->string('name', 120);
                $table->unsignedInteger('initial_stock')->default(0);
                $table->unsignedInteger('stock')->default(0);
                $table->timestamps();
                $table->unique(['tenant_id', 'category']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('canteen_stocks');
    }
};

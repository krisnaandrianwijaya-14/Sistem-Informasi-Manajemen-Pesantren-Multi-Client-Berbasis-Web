<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('leave_requests')) {
            Schema::create('leave_requests', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('requested_by');
                $table->string('type');
                $table->text('reason');
                $table->string('destination')->nullable();
                $table->dateTime('start_at');
                $table->dateTime('end_at');
                $table->string('status')->default('submitted')->index();
                $table->timestamps();

                $table->index(['tenant_id', 'student_id', 'status']);
            });

            return;
        }

        Schema::table('leave_requests', function (Blueprint $table): void {
            if (! Schema::hasColumn('leave_requests', 'tenant_id')) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
            }
            if (! Schema::hasColumn('leave_requests', 'requested_by')) {
                $table->unsignedBigInteger('requested_by')->nullable();
            }
            if (! Schema::hasColumn('leave_requests', 'type')) {
                $table->string('type')->nullable();
            }
        });

        if (Schema::hasColumn('leave_requests', 'client_id')) {
            DB::table('leave_requests')->whereNull('tenant_id')->update([
                'tenant_id' => DB::raw('client_id'),
            ]);
        }

        if (Schema::hasColumn('leave_requests', 'guardian_user_id')) {
            DB::table('leave_requests')->whereNull('requested_by')->update([
                'requested_by' => DB::raw('guardian_user_id'),
            ]);
        }

        if (Schema::hasColumn('leave_requests', 'leave_type')) {
            DB::table('leave_requests')->whereNull('type')->update([
                'type' => DB::raw('leave_type'),
            ]);
        }

        if (! Schema::hasColumn('leave_requests', 'client_id')) {
            Schema::table('leave_requests', function (Blueprint $table): void {
                $table->unsignedBigInteger('client_id')->nullable()->index();
            });
        }

        DB::table('leave_requests')->whereNull('client_id')->update([
            'client_id' => DB::raw('tenant_id'),
        ]);

        if (! Schema::hasTable('leave_actions')) {
            Schema::create('leave_actions', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->index();
                $table->unsignedBigInteger('leave_request_id')->index();
                $table->unsignedBigInteger('actor_id');
                $table->string('from_status')->nullable();
                $table->string('to_status');
                $table->text('note')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('leave_actions', function (Blueprint $table): void {
            if (! Schema::hasColumn('leave_actions', 'tenant_id')) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
            }
            if (! Schema::hasColumn('leave_actions', 'note')) {
                $table->text('note')->nullable();
            }
        });

        if (Schema::hasColumn('leave_actions', 'client_id')) {
            DB::table('leave_actions')->whereNull('tenant_id')->update([
                'tenant_id' => DB::raw('client_id'),
            ]);
        }

        if (Schema::hasColumn('leave_actions', 'notes')) {
            DB::table('leave_actions')->whereNull('note')->update([
                'note' => DB::raw('notes'),
            ]);
        }

        if (! Schema::hasColumn('leave_actions', 'client_id')) {
            Schema::table('leave_actions', function (Blueprint $table): void {
                $table->unsignedBigInteger('client_id')->nullable()->index();
            });
        }

        DB::table('leave_actions')->whereNull('client_id')->update([
            'client_id' => DB::raw('tenant_id'),
        ]);
    }

    public function down(): void
    {
        // Tabel milik basis data bersama; migration ini sengaja tidak menghapusnya.
    }
};

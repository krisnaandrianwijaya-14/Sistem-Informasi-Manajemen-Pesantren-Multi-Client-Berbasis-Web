<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Selaras dengan basis data bersama (pesantren_db): tabel dormitories, rooms,
 * room_assignments, dan dorm_attendances dibuat bila belum ada (bentuk sama dengan
 * basis data bersama). Bila sudah ada, migration ini hanya MENAMBAH kolom milik
 * modul Operasional Lapangan; kolom yang sudah ada tidak diubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('dormitories')) {
            Schema::create('dormitories', function (Blueprint $t): void {
                $t->id();
                $t->unsignedBigInteger('tenant_id')->index();
                $t->string('name');
                $t->string('code');
                $t->unsignedBigInteger('warden_user_id')->nullable();
                $t->timestamps();
            });
        }
        Schema::table('dormitories', function (Blueprint $t): void {
            if (! Schema::hasColumn('dormitories', 'gender')) {
                $t->string('gender', 10)->default('putra');
            }
            if (! Schema::hasColumn('dormitories', 'description')) {
                $t->text('description')->nullable();
            }
            if (! Schema::hasColumn('dormitories', 'is_active')) {
                $t->boolean('is_active')->default(true);
            }
            if (! Schema::hasColumn('dormitories', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        if (! Schema::hasTable('rooms')) {
            Schema::create('rooms', function (Blueprint $t): void {
                $t->id();
                $t->unsignedBigInteger('tenant_id')->index();
                $t->foreignId('dormitory_id')->constrained('dormitories')->cascadeOnDelete();
                $t->string('name');
                $t->unsignedInteger('capacity')->default(1);
                $t->timestamps();
            });
        }
        Schema::table('rooms', function (Blueprint $t): void {
            if (! Schema::hasColumn('rooms', 'floor')) {
                $t->unsignedSmallInteger('floor')->default(1);
            }
            if (! Schema::hasColumn('rooms', 'status')) {
                $t->string('status', 12)->default('available');
            }
            if (! Schema::hasColumn('rooms', 'notes')) {
                $t->string('notes')->nullable();
            }
            if (! Schema::hasColumn('rooms', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        if (! Schema::hasTable('room_assignments')) {
            Schema::create('room_assignments', function (Blueprint $t): void {
                $t->id();
                $t->unsignedBigInteger('tenant_id')->index();
                $t->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
                $t->unsignedBigInteger('student_id')->index();
                $t->dateTime('started_at')->nullable();
                $t->dateTime('ended_at')->nullable();
                $t->timestamps();
            });
        }
        Schema::table('room_assignments', function (Blueprint $t): void {
            if (! Schema::hasColumn('room_assignments', 'student_name_snapshot')) {
                $t->string('student_name_snapshot')->nullable();
            }
            if (! Schema::hasColumn('room_assignments', 'assigned_by')) {
                $t->unsignedBigInteger('assigned_by')->nullable();
            }
            if (! Schema::hasColumn('room_assignments', 'active_student_id')) {
                // Terisi hanya saat penempatan aktif (ended_at kosong): menjamin satu santri satu kamar aktif.
                $t->unsignedBigInteger('active_student_id')->nullable()
                    ->virtualAs('CASE WHEN ended_at IS NULL THEN student_id END');
                $t->unique(['tenant_id', 'active_student_id'], 'room_assign_one_active_per_student');
            }
        });

        if (! Schema::hasTable('dorm_attendances')) {
            Schema::create('dorm_attendances', function (Blueprint $t): void {
                $t->id();
                $t->unsignedBigInteger('tenant_id')->index();
                $t->unsignedBigInteger('student_id')->index();
                $t->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
                $t->date('date');
                $t->string('session', 20)->default('malam');
                $t->string('status', 10);
                $t->string('method', 10)->default('manual');
                $t->unsignedBigInteger('recorded_by')->nullable();
                $t->timestamp('recorded_at')->nullable();
                $t->timestamps();
                $t->unique(['tenant_id', 'student_id', 'date', 'session'], 'dorm_att_unique_per_session');
            });
        }
        Schema::table('dorm_attendances', function (Blueprint $t): void {
            if (! Schema::hasColumn('dorm_attendances', 'student_name_snapshot')) {
                $t->string('student_name_snapshot')->nullable();
            }
            if (! Schema::hasColumn('dorm_attendances', 'notes')) {
                $t->string('notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Tabel milik basis data bersama; migration ini sengaja tidak menghapusnya.
    }
};

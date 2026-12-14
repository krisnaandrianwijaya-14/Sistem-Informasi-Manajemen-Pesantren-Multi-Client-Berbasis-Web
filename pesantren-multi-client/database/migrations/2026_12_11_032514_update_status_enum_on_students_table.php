<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
public function up(): void
{
    DB::statement("ALTER TABLE students MODIFY COLUMN status ENUM('pending','active','inactive','graduated','suspended') NOT NULL DEFAULT 'active'");
}

public function down(): void
{
    DB::statement("UPDATE students SET status = 'suspended' WHERE status IN ('inactive', 'graduated')");
    DB::statement("ALTER TABLE students MODIFY COLUMN status ENUM('pending','active','suspended') NOT NULL DEFAULT 'active'");
}
};
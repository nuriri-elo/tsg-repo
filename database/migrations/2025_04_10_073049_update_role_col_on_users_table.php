<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('super admin', 'admin', 'member', 'leader') DEFAULT 'member'");
    }

    function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('super admin', 'admin', 'member') DEFAULT 'member'");
    }
};
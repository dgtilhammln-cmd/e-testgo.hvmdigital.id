<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('organizer', 'participant', 'superadmin') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting enum changes with existing data can cause truncation if there are superadmins.
        // It's safer to just leave it or change it back if needed, but for simplicity:
        // DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('organizer', 'participant') NOT NULL");
    }
};

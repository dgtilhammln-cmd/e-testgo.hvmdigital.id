<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE ticket_messages MODIFY sender_role VARCHAR(50) DEFAULT 'participant'");
    }

    public function down(): void
    {
        Schema::table('ticket_messages', function (Blueprint $table) {
            // Revert back to enum if necessary
            DB::statement("ALTER TABLE ticket_messages MODIFY sender_role ENUM('participant', 'organizer', 'superadmin') DEFAULT 'participant'");
        });
    }
};

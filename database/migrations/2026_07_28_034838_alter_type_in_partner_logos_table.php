<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE partner_logos MODIFY COLUMN type ENUM('partner', 'sponsor', 'banner') DEFAULT 'partner'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE partner_logos MODIFY COLUMN type ENUM('partner', 'sponsor') DEFAULT 'partner'");
    }
};

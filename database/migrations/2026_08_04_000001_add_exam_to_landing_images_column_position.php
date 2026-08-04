<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change enum to include 'exam' value
        DB::statement("ALTER TABLE landing_images MODIFY column_position ENUM('left', 'right', 'exam') NOT NULL DEFAULT 'left'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE landing_images MODIFY column_position ENUM('left', 'right') NOT NULL DEFAULT 'left'");
    }
};

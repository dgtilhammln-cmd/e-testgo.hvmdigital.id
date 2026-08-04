<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('organizer_type')->nullable()->after('institution_name');
            $table->string('pic_name')->nullable()->after('organizer_type');
            $table->string('pic_position')->nullable()->after('pic_name');
            $table->text('institution_address')->nullable()->after('pic_position');
            $table->string('institution_city')->nullable()->after('institution_address');
            $table->string('institution_province')->nullable()->after('institution_city');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['organizer_type', 'pic_name', 'pic_position', 'institution_address', 'institution_city', 'institution_province']);
        });
    }
};

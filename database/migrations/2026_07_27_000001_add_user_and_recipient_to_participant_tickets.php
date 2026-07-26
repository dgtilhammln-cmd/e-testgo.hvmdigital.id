<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participant_tickets', function (Blueprint $table) {
            // Who sent it (logged-in user)
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            // 'organizer' or 'superadmin'
            $table->string('recipient_type')->default('organizer')->after('status');
            // Admin reply
            $table->text('reply')->nullable()->after('recipient_type');
            $table->timestamp('replied_at')->nullable()->after('reply');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('participant_tickets', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'recipient_type', 'reply', 'replied_at']);
        });
    }
};

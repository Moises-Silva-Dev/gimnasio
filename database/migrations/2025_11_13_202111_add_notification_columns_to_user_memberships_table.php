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
        Schema::table('user_memberships', function (Blueprint $table) {
            $table->boolean('notified_7_days')->default(false)->comment('Notificación enviada 7 días antes del vencimiento');
            $table->boolean('notified_due_today')->default(false)->comment('Notificación enviada el día del vencimiento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_memberships', function (Blueprint $table) {
            $table->dropColumn(['notified_7_days', 'notified_due_today']);
        });
    }
};

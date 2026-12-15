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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('brigade_id')->nullable()->after('role')->constrained('brigades')->nullOnDelete()->cascadeOnUpdate();
            $table->string('brigade_role')->nullable()->after('brigade_id');
            $table->date('brigade_assigned_at')->nullable()->after('brigade_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('brigade_id');
            $table->dropColumn(['brigade_role', 'brigade_assigned_at']);
        });
    }
};

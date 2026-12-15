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
        Schema::create('construction_objects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('address');
            $table->text('description')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('contract_number')->nullable();
            $table->date('start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->enum('status', ['planned', 'in_progress', 'completed', 'suspended'])->default('planned');
            $table->foreignId('brigade_id')->nullable()->constrained('brigades')->nullOnDelete()->cascadeOnUpdate();
            $table->decimal('budget', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('construction_objects');
    }
};

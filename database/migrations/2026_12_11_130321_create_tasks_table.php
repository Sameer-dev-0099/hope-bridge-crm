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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('contact_id')
              ->constrained('contacts')
              ->cascadeOnDelete();
        $table->foreignId('pipeline_stage_id')
              ->nullable()
              ->constrained('pipeline_stages')
              ->nullOnDelete();
        $table->string('title');
        $table->date('due_date')->index();
        $table->string('status', 30)->default('pending')->index(); // pending, in_progress, completed
        $table->timestamps();

        $table->index(['status', 'due_date']);
        $table->index(['contact_id', 'pipeline_stage_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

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
    Schema::create('contacts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pipeline_stage_id')
              ->constrained('pipeline_stages')
              ->cascadeOnDelete();
        $table->string('contact_type', 30)->index(); // donor_family, volunteer, school_partner
        $table->string('full_name')->index();
        $table->string('organization_name')->nullable();
        $table->string('email')->nullable()->index();
        $table->string('phone', 40)->nullable();
        $table->string('city', 100)->nullable()->index();
        $table->timestamps();

        $table->index(['contact_type', 'pipeline_stage_id']);
        $table->index('created_at');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};

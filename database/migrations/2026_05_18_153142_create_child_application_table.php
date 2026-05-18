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
        Schema::create('child_application', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('child_profile_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('application_id')->constrained()->onDelete('cascade');
            $table->json('settings')->nullable(); // Child-specific overrides
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['child_profile_id', 'application_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('child_application');
    }
};

<?php

use App\Models\Recipe;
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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('checkup_id')->unique()->constrained('checkups')->onDelete('cascade');
            $table->foreignId('apoteker_id')->nullable()->index()->constrained('users')->onDelete('cascade');
            $table->string('status', 50)->default(Recipe::NOT_PROCESSED);
            $table->timestamps();
        });

        Schema::create('recipe_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->index()->constrained('recipes')->onDelete('cascade');
            $table->uuid('medicine_id');
            $table->string('medicine_name');
            $table->integer('medicine_price');
            $table->integer('qty');
            $table->string('dosage');
            $table->json('frequency')->default('[]');
            $table->string('duration');
            $table->enum('duration_unit', ['H', 'D', 'W', 'M', 'Y']);
            $table->enum('eating', ['A', 'B']);
            $table->string('instructions', 1000)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
        Schema::dropIfExists('recipe_details');
    }
};

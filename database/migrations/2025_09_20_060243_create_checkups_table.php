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
        Schema::create('checkups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('doctor_id')->index()->constrained('users')->onDelete('set null');
            $table->foreignId('patient_id')->index()->constrained('patients')->onDelete('cascade');
            $table->dateTime('date')->index();
            $table->float('height')->nullable();
            $table->float('weight')->nullable();
            $table->string('blood', 2)->nullable();
            $table->float('systole')->nullable();
            $table->float('diastole')->nullable();
            $table->float('pulse')->nullable();
            $table->float('temperature')->nullable();
            $table->float('respiratory_rate')->nullable();
            $table->float('oxygen_saturation')->nullable();
            $table->string('note', 1000)->nullable();
            $table->timestamps();
        });

        Schema::create('doc_checkups', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('checkup_id')->index()->constrained('checkups')->onDelete('cascade');
            $table->string('name');
            $table->string('file');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkups');
        Schema::dropIfExists('doc_checkups');
    }
};

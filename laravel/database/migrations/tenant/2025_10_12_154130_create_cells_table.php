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
        Schema::create('cells', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->string('number', 10);
            $table->string('full_address')->nullable();
            $table->string('barcode')->nullable()->unique(); // unique ?
            $table->decimal('width', 6, 2)->nullable();
            $table->decimal('height', 6, 2)->nullable();
            $table->decimal('depth', 6, 2)->nullable();
            $table->decimal('max_weight', 8, 2)->nullable();
            $table->enum('status', \App\Models\Cell::$statuses)->default(\App\Models\Cell::AVAILABLE_STATUS);
            $table->decimal('current_weight', 8, 2)->nullable()->default(0);
            $table->unsignedInteger('parcels_count')->nullable()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cells');
    }
};

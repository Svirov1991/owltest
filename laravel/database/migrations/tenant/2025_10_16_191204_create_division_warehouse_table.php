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
        Schema::create('division_warehouse', function (Blueprint $table) {
            $table->foreignId('division_id')->nullable(false)->constrained('divisions')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable(false)->constrained('warehouses')->onDelete('cascade');
            $table->unique(['division_id', 'warehouse_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('division_warehouse');
    }
};

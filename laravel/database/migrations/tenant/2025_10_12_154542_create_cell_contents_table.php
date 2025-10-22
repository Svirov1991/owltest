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
        Schema::create('cell_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cell_id')->nullable(false)->constrained()->cascadeOnDelete();
            //$table->foreignId('content_id');
            $table->timestamp('placed_at')->nullable();
            $table->unsignedBigInteger('placed_by_user_id')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cell_contents');
    }
};

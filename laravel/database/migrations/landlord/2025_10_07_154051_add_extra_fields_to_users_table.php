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
            $table->foreignId('company_id')->after('id')->nullable()->constrained('companies')->onDelete('cascade');
            $table->string('last_name', 50)->after('name')->nullable();
            $table->string('patronymic', 50)->after('last_name')->nullable();
            $table->json('phones' )->after('patronymic')->nullable();
            $table->date('birth_date')->after('phones')->nullable();
            $table->enum('gender', \App\Models\User::$genders)->after('birth_date')->nullable();
            $table->string('photo')->after('gender')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
            $table->dropColumn('last_name');
            $table->dropColumn('patronymic');
            $table->dropColumn('phone');
            $table->dropColumn('birth_date');
            $table->dropColumn('gender');
            $table->dropColumn('photo');
        });
    }
};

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
        Schema::create('lgu_types', function (Blueprint $table) {
            $table->tinyIncrements('LGU_Type_ID');
            $table->enum('Type_Name', ['Barangay','City', 'Municipality', 'Province']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lgu_types');
    }
};

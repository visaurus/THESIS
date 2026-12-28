<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lgu', function (Blueprint $table) {
            $table->string('LGU_Telephone_Number')->nullable()->change();
            $table->string('Income_Class')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('lgu', function (Blueprint $table) {
            $table->string('LGU_Telephone_Number')->nullable(false)->change();
            $table->string('Income_Class')->nullable(false)->change();
        });
    }
};

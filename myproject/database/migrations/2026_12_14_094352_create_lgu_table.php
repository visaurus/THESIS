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
        Schema::create('lgu', function (Blueprint $table) {
            $table->string('LGU_ID')->primary();
            $table->string('LGU_Name');
            $table->string('LGU_Telephone_Number');
            $table->string('Income_Class');
            $table->unsignedTinyInteger('LGU_Type_ID');

            $table->foreign('LGU_Type_ID')
                    ->references('LGU_Type_ID')
                    ->on('lgu_types')
                    ->onDelete('cascade');
        });
    }

    /* 

                $table->string('User_Role_ID')->primary();
            $table->string('Role_Name');
            $table->string('Role_Description')->nullable();
            $table->dateTime('Updated_At')->nullable();

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lgu');
    }
};

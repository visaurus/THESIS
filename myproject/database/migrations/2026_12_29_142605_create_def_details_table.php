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
        Schema::create('def_details', function (Blueprint $table) {
            $table->bigIncrements('Deficiency_ID');

            $table->unsignedBigInteger('Notice_of_Def_ID');

            $table->foreign('Notice_of_Def_ID')
                ->references('Notice_of_Def_ID')
                ->on('notice_of_def')
                ->onDelete('cascade');

            $table->unsignedBigInteger('Document_Type_ID');

            $table->foreign('Document_Type_ID')
                ->references('Document_Type_ID')
                ->on('document_type')
                ->onDelete('cascade');

            $table->boolean('Is_Resolved');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('def_details');
    }
};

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
        Schema::create('app_assignment', function (Blueprint $table) {
            $table->bigIncrements('Assignment_ID');
            $table->unsignedBigInteger('Application_ID');

            $table->foreign('Application_ID')
                ->references('Application_ID')
                ->on('application')
                ->onDelete('cascade');
            
            $table->unsignedBigInteger('User_ID');

            $table->foreign('User_ID')
                ->references('User_ID')
                ->on('users')
                ->onDelete('cascade');

            $table->dateTime('Assigned_At');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_assignment');
    }
};

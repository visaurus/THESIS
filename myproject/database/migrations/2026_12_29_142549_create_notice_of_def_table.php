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
        Schema::create('notice_of_def', function (Blueprint $table) {
            $table->bigIncrements('Notice_of_Def_ID');
            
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

            $table->dateTime('Compliance_Deadline');

            $table->enum('Status', ['Pending', 'Complied', 'Unresolved']);

            $table->dateTime('Issued_At');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notice_of_def');
    }
};

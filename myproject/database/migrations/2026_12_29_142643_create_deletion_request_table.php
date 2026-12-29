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
        Schema::create('deletion_request', function (Blueprint $table) {
            $table->bigIncrements('Request_ID');

            $table->unsignedBigInteger('Document_ID');

            $table->foreign('Document_ID')
                ->references('Document_ID')
                ->on('document')
                ->onDelete('cascade');

            $table->unsignedBigInteger('User_ID');

            $table->foreign('User_ID')
                ->references('User_ID')
                ->on('users')
                ->onDelete('cascade');

            $table->string('Reason');

            $table->enum('Status', ['Pending', 'Approved', 'Rejected']);

            $table->dateTime('Requested_At');

            $table->dateTime('Processed_At')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deletion_request');
    }
};

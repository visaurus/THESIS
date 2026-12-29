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
        Schema::create('document', function (Blueprint $table) {
            $table->bigIncrements('Document_ID');
            $table->unsignedBigInteger('Application_ID');

            $table->foreign('Application_ID')
                ->references('Application_ID')
                ->on('application')
                ->onDelete('cascade');

            $table->unsignedBigInteger('Document_Type_ID');

            $table->foreign('Document_Type_ID')
                ->references('Document_Type_ID')
                ->on('document_type')
                ->onDelete('cascade');

            $table->string('File_Path');

            $table->enum('File_Type', ['PDF', 'PNG', 'JPG', 'JPEG', 'XLS', 'CSV']);

            $table->dateTime('Uploaded_At');

            $table->enum('Status', ['Submitted', 'Deficient']);


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document');
    }
};

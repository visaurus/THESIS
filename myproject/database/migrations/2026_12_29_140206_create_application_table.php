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
        Schema::create('application', function (Blueprint $table) {
            $table->bigIncrements('Application_ID');
            $table->string('Description');
            $table->decimal('Loan_Amount', 15, 2);
            $table->dateTime('Request_Date');
            $table->dateTime('Deadline_Date');

            $table->string('LGU_ID');

            $table->foreign('LGU_ID')
                ->references('LGU_ID')
                ->on('lgu')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application');
    }
};

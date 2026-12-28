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
            $table->string('Email_OTP')->nullable();
            $table->dateTime('Email_OTP_Expires_At')->nullable();
            $table->unsignedTinyInteger('Email_OTP_Attempts')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //

            $table->dropColumn([
            'Email_OTP',
            'Email_OTP_Expires_At',
            'Email_OTP_Attempts',
            ]);
        });
    }
};

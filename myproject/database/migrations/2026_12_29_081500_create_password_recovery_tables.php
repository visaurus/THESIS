<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_recovery_codes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('code_hash');
            $table->dateTime('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamps();

            $table->foreign('user_id')->references('User_ID')->on('users')->cascadeOnDelete();
        });

        Schema::create('password_recovery_links', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token_hash');
            $table->string('purpose');
            $table->dateTime('expires_at');
            $table->dateTime('created_at');
        });

        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('requester_role_id');
            $table->text('reason');
            $table->string('government_id_path')->nullable();
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('User_ID')->on('users')->cascadeOnDelete();
            $table->foreign('reviewed_by')->references('User_ID')->on('users')->nullOnDelete();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_requests');
        Schema::dropIfExists('password_recovery_links');
        Schema::dropIfExists('password_recovery_codes');
    }
};

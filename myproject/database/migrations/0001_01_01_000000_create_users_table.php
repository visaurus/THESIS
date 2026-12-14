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

        // DEMOGRAPHIC INFORMATION 

        Schema::create('users', function (Blueprint $table) {
            $table->string('User_ID')->primary();
            $table->string('First_Name');
            $table->string('Middle_Name')->nullable();
            $table->string('Surname');
            $table->string('Suffix_Name')->nullable();
            $table->string('Email')->unique();

            // $table->timestamp('email_verified_at')->nullable(); //

            $table->string('User_Address');
            $table->string('Phone_Number');
            $table->string('Password');

            // FOREIGN KEYS

            $table->string('User_Role_ID'); // USER ROLES TABLE

            $table->foreign('User_Role_ID')
                    ->references('User_Role_ID')
                    ->on('user_roles')
                    ->onDelete('cascade');

            $table->string('LGU_ID')->nullable(); // LGU ID TABLE

            $table->foreign('LGU_ID')
                    ->references('LGU_ID')
                    ->on('lgu')
                    ->nullOnDelete();
                
            // DATE TIMES AND ACCOUNT STATUS

            $table->dateTime('Created_At')->nullable();
            $table->dateTime('Updated_At')->nullable();
            $table->unsignedTinyInteger('Failed_Attempt_Count')->default(0);
            $table->dateTime('Locked_Until')->nullable();

            $table->enum('Account_Status', ['Active', 'Inactive', 'Locked', 'Disabled'])->default('Active');

            $table->rememberToken();

            // $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('User_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

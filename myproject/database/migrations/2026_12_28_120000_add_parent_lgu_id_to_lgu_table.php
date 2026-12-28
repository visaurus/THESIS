<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lgu', function (Blueprint $table) {
            $table->string('LGU_Parent_ID')->nullable();
            $table->foreign('LGU_Parent_ID')
                ->references('LGU_ID')
                ->on('lgu')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('lgu', function (Blueprint $table) {
            $table->dropForeign(['LGU_Parent_ID']);
            $table->dropColumn('LGU_Parent_ID');
        });
    }
};

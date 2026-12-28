<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $userIdType = strtolower(Schema::getColumnType('users', 'User_ID'));
        if (! in_array($userIdType, ['string', 'varchar', 'text'], true)) {
            return;
        }

        $users = DB::table('users')
            ->orderBy('Created_At')
            ->orderBy('User_ID')
            ->get(['User_ID']);

        $userIds = [];
        foreach ($users as $index => $user) {
            $newId = $index + 1;
            $userIds[] = ['old' => $user->User_ID, 'new' => $newId];
            DB::table('users')
                ->where('User_ID', $user->User_ID)
                ->update(['User_ID' => "__legacy_user_id_{$newId}__"]);
        }

        foreach ($userIds as $userId) {
            DB::table('users')
                ->where('User_ID', "__legacy_user_id_{$userId['new']}__")
                ->update(['User_ID' => $userId['new']]);

            DB::table('sessions')
                ->where('User_id', $userId['old'])
                ->update(['User_id' => (string) $userId['new']]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->bigInteger('User_ID')->unsigned()->autoIncrement()->primary()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('User_ID')->primary()->change();
        });
    }
};

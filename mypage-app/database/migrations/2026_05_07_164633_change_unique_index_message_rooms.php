<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('message_rooms', function (Blueprint $table) {

            // user_id 単体 UNIQUE を削除
            $table->dropUnique('message_rooms_user_id_unique');

            // user_id + office_code 複合 UNIQUE を追加
            $table->unique(['user_id', 'office_code'], 'message_rooms_user_office_unique');

        });
    }

    public function down(): void
    {
        Schema::table('message_rooms', function (Blueprint $table) {

            // 複合 UNIQUE 削除
            $table->dropUnique('message_rooms_user_office_unique');

            // user_id 単体 UNIQUE を復元
            $table->unique('user_id', 'message_rooms_user_id_unique');

        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_rooms', function (Blueprint $table) {
            $table->id();

            // 求職者ごとにルームは1つ固定
            $table->string('user_id')->unique();

            // 最終メッセージ日時（ルーム一覧ソート用）
            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            $table->index('last_message_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_rooms');
    }
};
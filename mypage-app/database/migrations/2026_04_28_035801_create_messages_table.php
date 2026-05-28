<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // room
            $table->unsignedBigInteger('room_id');

            // contact / notification
            $table->string('category', 30)->default('contact');

            // user / admin
            $table->string('sender_type', 20);

            // 本文
            $table->text('body');

            // 送信日時
            $table->timestamp('sent_at')->nullable();

            // 既読管理
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // 外部キー
            $table->foreign('room_id')
                ->references('id')
                ->on('message_rooms')
                ->onDelete('cascade');

            // index
            $table->index('room_id');
            $table->index(['room_id', 'category']);
            $table->index(['room_id', 'category', 'is_read']);
            $table->index(['room_id', 'sender_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
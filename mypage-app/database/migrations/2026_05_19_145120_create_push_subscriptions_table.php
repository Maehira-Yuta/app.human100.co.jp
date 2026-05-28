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
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();

            // ログインユーザー識別
            $table->string('user_id');

            // 事業所コード
            $table->string('office_code')->nullable();

            // Push購読情報
            $table->string('endpoint', 500)->unique();

            $table->text('public_key');
            $table->text('auth_token');

            $table->string('content_encoding')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
    }
};
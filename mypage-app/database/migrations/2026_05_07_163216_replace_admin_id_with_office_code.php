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
        Schema::table('message_rooms', function (Blueprint $table) {

            // admin_id 削除
            $table->dropColumn('admin_id');

            // office_code 追加
            $table->string('office_code')
                ->nullable()
                ->after('user_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('message_rooms', function (Blueprint $table) {

            // office_code 削除
            $table->dropColumn('office_code');

            // admin_id 復元
            $table->unsignedBigInteger('admin_id')
                ->nullable()
                ->after('user_id');

        });
    }
};
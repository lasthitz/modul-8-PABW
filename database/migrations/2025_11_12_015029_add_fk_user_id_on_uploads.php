<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            // kalau FK belum ada, tambahkan.
            // Nama default FK Laravel: uploads_user_id_foreign
            try {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            } catch (\Throwable $e) {
                // di-skip kalau sudah ada
            }
        });
    }

    public function down(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            // drop kalau ada
            try {
                $table->dropForeign('uploads_user_id_foreign');
            } catch (\Throwable $e) {
                // di-skip kalau sudah terlanjur nggak ada
            }
        });
    }
};

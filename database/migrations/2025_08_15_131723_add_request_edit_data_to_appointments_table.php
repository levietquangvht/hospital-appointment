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
        Schema::table('appointments', function (Blueprint $table) {
            // Thêm cột request_edit_data kiểu text, có thể null, đặt sau cột request_edit_sent
            $table->text('request_edit_data')->nullable()->after('request_edit_sent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Xóa cột request_edit_data khi rollback
            $table->dropColumn('request_edit_data');
        });
    }
};

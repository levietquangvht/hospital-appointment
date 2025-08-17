<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Thêm cột doctor_id (liên kết bảng doctors nếu có)
            if (!Schema::hasColumn('appointments', 'doctor_id')) {
                $table->unsignedBigInteger('doctor_id')->nullable()->after('department');

                // Nếu bảng doctors tồn tại và muốn ràng buộc khóa ngoại:
                // $table->foreign('doctor_id')
                //       ->references('id')
                //       ->on('doctors')
                //       ->onDelete('set null');
            }

            // Thêm cột status
            if (!Schema::hasColumn('appointments', 'status')) {
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])
                      ->default('pending')
                      ->after('doctor_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Nếu có foreign key thì xóa trước
            // $table->dropForeign(['doctor_id']);

            if (Schema::hasColumn('appointments', 'doctor_id')) {
                $table->dropColumn('doctor_id');
            }

            if (Schema::hasColumn('appointments', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};

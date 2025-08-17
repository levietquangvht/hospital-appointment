<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Thêm cột doctor_id và status vào bảng appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('doctor_id')
                  ->nullable()
                  ->after('department')
                  ->constrained('doctors')
                  ->onDelete('set null'); // nếu bác sĩ bị xóa, giữ lịch hẹn nhưng doctor_id = null

            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'edit_requested', 'cancel_requested'])
                  ->default('pending')
                  ->after('doctor_id');
        });

        // 2️⃣ Tạo bảng appointment_histories
        Schema::create('appointment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')
                  ->constrained()
                  ->onDelete('cascade'); // xóa lịch hẹn => xóa lịch sử
            $table->string('action'); // created, confirmed, cancelled, edited,...
            $table->foreignId('changed_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null'); // xóa user => giữ lịch sử nhưng changed_by = null
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // 1️⃣ Xóa bảng appointment_histories trước
        Schema::dropIfExists('appointment_histories');

        // 2️⃣ Xóa cột doctor_id và status khỏi appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('doctor_id');
            $table->dropColumn('status');
        });
    }
};

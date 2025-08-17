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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên bệnh nhân
            $table->string('phone'); // Số điện thoại
            $table->string('email')->nullable(); // Email (không bắt buộc)
            $table->date('appointment_date'); // Ngày hẹn khám
            $table->string('department'); // Khoa khám
            $table->text('notes')->nullable(); // Ghi chú thêm
            $table->timestamps(); // created_at và updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};

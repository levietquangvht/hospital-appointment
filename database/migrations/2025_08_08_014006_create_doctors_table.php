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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id(); // ID tự tăng
            $table->string('name'); // Tên bác sĩ
            $table->string('department'); // Chuyên khoa
            $table->timestamps(); // created_at và updated_at

            // Thêm ràng buộc UNIQUE trên cột name và department
            $table->unique(['name', 'department']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};

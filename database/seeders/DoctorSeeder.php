<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            // Nội tổng quát
            ['name' => 'BS. Nguyễn Văn An', 'department' => 'Nội tổng quát'],
            ['name' => 'BS. Phan Minh Tâm', 'department' => 'Nội tổng quát'],
            ['name' => 'BS. Trần Thị Thu Hà', 'department' => 'Nội tổng quát'],

            // Nhi khoa
            ['name' => 'BS. Trần Thị Bích', 'department' => 'Nhi khoa'],
            ['name' => 'BS. Lê Quốc Anh', 'department' => 'Nhi khoa'],
            ['name' => 'BS. Phạm Thị Ngọc Lan', 'department' => 'Nhi khoa'],

            // Da liễu
            ['name' => 'BS. Lê Văn Công', 'department' => 'Da liễu'],
            ['name' => 'BS. Nguyễn Thị Hồng Nhung', 'department' => 'Da liễu'],
            ['name' => 'BS. Trần Quốc Huy', 'department' => 'Da liễu'],

            // Tai mũi họng
            ['name' => 'BS. Hồ Thị Dung', 'department' => 'Tai mũi họng'],
            ['name' => 'BS. Nguyễn Văn Phúc', 'department' => 'Tai mũi họng'],
            ['name' => 'BS. Trần Thị Thu Trang', 'department' => 'Tai mũi họng'],

            // Tim mạch
            ['name' => 'BS. Phạm Văn Đồng', 'department' => 'Tim mạch'],
            ['name' => 'BS. Nguyễn Hoàng Long', 'department' => 'Tim mạch'],
            ['name' => 'BS. Trần Thị Minh Châu', 'department' => 'Tim mạch'],

            // Chấn thương chỉnh hình
            ['name' => 'BS. Nguyễn Thị Như', 'department' => 'Chấn thương chỉnh hình'],
            ['name' => 'BS. Phạm Văn Quang', 'department' => 'Chấn thương chỉnh hình'],
            ['name' => 'BS. Trần Hữu Nghĩa', 'department' => 'Chấn thương chỉnh hình'],

            // Sản phụ khoa
            ['name' => 'BS. Vũ Văn G', 'department' => 'Sản phụ khoa'],
            ['name' => 'BS. Trần Thị Mai Anh', 'department' => 'Sản phụ khoa'],
            ['name' => 'BS. Nguyễn Thị Thu Hằng', 'department' => 'Sản phụ khoa'],

            // Mắt
            ['name' => 'BS. Đặng Thị Hạnh', 'department' => 'Mắt'],
            ['name' => 'BS. Nguyễn Văn Thành', 'department' => 'Mắt'],
            ['name' => 'BS. Lê Thị Kim Ngân', 'department' => 'Mắt'],
        ];

        foreach ($doctors as $doctor) {
            DB::table('doctors')->updateOrInsert(
                [
                    'name' => $doctor['name'],
                    'department' => $doctor['department'],
                ],
                $doctor
            );
        }
    }
}

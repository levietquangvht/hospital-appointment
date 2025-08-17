<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function __construct()
    {
        // Chỉ admin mới được thao tác quản lý
        $this->middleware('admin')->except(['index', 'getByDepartment']);
    }

    // Danh sách bác sĩ
    public function index()
    {
        $doctors = Doctor::orderBy('name')->get();
        return view('doctors.index', compact('doctors'));
    }

    // Form tạo bác sĩ mới
    public function create()
    {
        return view('doctors.create');
    }

    // Lưu bác sĩ mới
    public function store(Request $request)
    {
        $validated = $this->validateDoctor($request);
        Doctor::create($validated);

        return redirect()->route('doctors.index')
            ->with('success', 'Thêm bác sĩ thành công!');
    }

    // Form chỉnh sửa bác sĩ
    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    // Cập nhật bác sĩ
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $this->validateDoctor($request);
        $doctor->update($validated);

        return redirect()->route('doctors.index')
            ->with('success', 'Cập nhật bác sĩ thành công!');
    }

    // Xóa bác sĩ
    public function destroy(Doctor $doctor)
    {
        if ($doctor->appointments()->exists()) {
            return redirect()->route('doctors.index')
                ->with('error', 'Bác sĩ còn lịch khám, không thể xóa.');
        }

        $doctor->delete();

        return redirect()->route('doctors.index')
            ->with('success', 'Xóa bác sĩ thành công!');
    }

    // API: Lấy danh sách bác sĩ theo chuyên khoa
    public function getByDepartment(Request $request)
    {
        $request->validate([
            'department' => 'required|string|max:255',
        ]);

        $doctors = Doctor::where('department', $request->department)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'count'  => $doctors->count(),
            'data'   => $doctors
        ], 200);
    }

    // Hàm validate chung cho create/update
    private function validateDoctor(Request $request): array
    {
        return $request->validate([
            'name'       => 'required|string|max:255',
            'department' => 'required|string|max:255',
        ]);
    }
}

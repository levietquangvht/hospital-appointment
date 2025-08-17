<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\AppointmentHistory;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Chỉ admin được phép chỉnh sửa, xóa, xác nhận
        $this->middleware('role:admin')->only(['edit', 'update', 'destroy', 'confirm']);

        // Chỉ chủ sở hữu hoặc admin được xem chi tiết, yêu cầu sửa/hủy
        $this->middleware('can:view,appointment')->only(['show', 'showRequestEditForm', 'submitRequestEdit', 'requestCancel']);
    }

    /**
     * Hiển thị danh sách lịch hẹn.
     */
    public function index(): View
    {
        $user = Auth::user();

        $appointments = $user->hasRole('admin')
            ? Appointment::with('doctor')->latest()->paginate(10)
            : Appointment::with('doctor')->where('user_id', $user->id)->latest()->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Hiển thị chi tiết lịch hẹn.
     */
    public function show(Appointment $appointment): View
    {
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Form tạo mới lịch hẹn.
     */
    public function create(): View
    {
        $departments = $this->getDepartments();  // Lấy danh sách chuyên khoa
        return view('appointments.create', compact('departments'));
    }

    /**
     * Xử lý lưu lịch hẹn mới.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = Appointment::STATUS_PENDING;
        $validated['user_id'] = Auth::id();

        $appointment = Appointment::create($validated);

        $this->logHistory($appointment, 'created', 'Tạo mới lịch khám');

        return redirect()->route('appointments.index')
            ->with('success', 'Đặt lịch thành công! Đang chờ xác nhận.');
    }

    /**
     * Form chỉnh sửa lịch hẹn (chỉ admin).
     */
    public function edit(Appointment $appointment): View
    {
        $departments = $this->getDepartments();
        $doctors = Doctor::all();

        return view('appointments.edit', compact('appointment', 'doctors', 'departments'));
    }

    /**
     * Cập nhật thông tin lịch hẹn (chỉ admin).
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validated();

        $oldStatus = $appointment->status;
        $appointment->update($validated);

        $action = $oldStatus !== $validated['status'] ? $validated['status'] : 'updated';
        $note = $oldStatus !== $validated['status']
            ? "Cập nhật trạng thái từ $oldStatus sang {$validated['status']}"
            : 'Cập nhật thông tin lịch hẹn';

        $this->logHistory($appointment, $action, $note);

        return redirect()->route('appointments.index')
            ->with('success', 'Cập nhật lịch khám thành công!');
    }

    /**
     * Xóa lịch hẹn (chỉ admin).
     */
    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->authorize('delete', $appointment);

        $this->logHistory($appointment, 'deleted', 'Xóa lịch khám');
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Xoá lịch khám thành công!');
    }

    /**
     * Xác nhận lịch hẹn (chỉ admin).
     */
    public function confirm(Appointment $appointment): RedirectResponse
    {
        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);
        $this->logHistory($appointment, 'confirmed', 'Admin xác nhận lịch khám');

        return redirect()->route('appointments.index')
            ->with('success', 'Lịch hẹn đã được xác nhận!');
    }

    /**
     * Hiển thị form yêu cầu sửa lịch hẹn cho user.
     */
    public function showRequestEditForm(Appointment $appointment): View|RedirectResponse
    {
        // Kiểm tra quyền user
        if (Auth::id() !== $appointment->user_id) {
            abort(403, 'Bạn không có quyền chỉnh sửa lịch khám này.');
        }

        // Kiểm tra trạng thái, tránh gửi nhiều lần
        if ($appointment->request_edit_sent) {
            return redirect()->route('appointments.index')->with('error', 'Bạn đã gửi yêu cầu sửa trước đó, vui lòng đợi admin xử lý.');
        }

        if (in_array($appointment->status, [Appointment::STATUS_CANCELLED, Appointment::STATUS_CANCEL_REQUESTED])) {
            return redirect()->route('appointments.index')->with('error', 'Không thể yêu cầu sửa vì lịch đã hoặc đang yêu cầu hủy.');
        }

        // Truyền danh sách chuyên khoa vào view
        $departments = $this->getDepartments();  // Lấy danh sách chuyên khoa

        return view('appointments.request_edit', compact('appointment', 'departments'));  // Truyền $departments vào view
    }

    /**
     * Xử lý submit form yêu cầu sửa lịch hẹn.
     */
    public function submitRequestEdit(Request $request, Appointment $appointment): RedirectResponse
    {
        // Kiểm tra quyền user
        if (Auth::id() !== $appointment->user_id) {
            abort(403, 'Bạn không có quyền chỉnh sửa lịch khám này.');
        }

        // Kiểm tra trạng thái, tránh gửi yêu cầu sửa khi đã gửi yêu cầu trước đó
        if ($appointment->request_edit_sent) {
            return redirect()->route('appointments.index')->with('error', 'Bạn đã gửi yêu cầu sửa trước đó, vui lòng đợi admin xử lý.');
        }

        // Kiểm tra trạng thái lịch, tránh yêu cầu sửa khi đã hủy
        if (in_array($appointment->status, [Appointment::STATUS_CANCELLED, Appointment::STATUS_CANCEL_REQUESTED])) {
            return redirect()->route('appointments.index')->with('error', 'Không thể yêu cầu sửa vì lịch hẹn đã bị hủy hoặc đang yêu cầu hủy.');
        }

        // Validate dữ liệu nhập từ người dùng
        $validatedData = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|max:20',
            'date'       => 'required|date|after_or_equal:today', // Kiểm tra ngày phải là ngày hôm nay hoặc tương lai
            'department' => 'required|string|max:255',
        ]);

        // Lưu yêu cầu sửa vào cơ sở dữ liệu
        $appointment->request_edit_data = $validatedData;
        $appointment->request_edit_sent = true;
        $appointment->status = Appointment::STATUS_EDIT_REQUESTED;

        $appointment->save();

        // Log lịch sử thay đổi trạng thái
        $this->logHistory($appointment, 'edit_requested', 'Người dùng gửi yêu cầu sửa lịch khám');

        // Trả về thông báo thành công
        return redirect()->route('appointments.index')->with('success', 'Yêu cầu sửa đã được gửi, vui lòng đợi admin xử lý.');
    }

    /**
     * Người dùng yêu cầu hủy lịch hẹn.
     */
    public function requestCancel(Appointment $appointment): RedirectResponse
    {
        if ($appointment->status === Appointment::STATUS_CANCELLED) {
            return back()->with('error', 'Lịch hẹn này đã bị hủy.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCEL_REQUESTED]);
        $this->logHistory($appointment, 'cancel_requested', 'Người dùng yêu cầu hủy');

        return back()->with('success', 'Yêu cầu hủy đã được gửi đến admin.');
    }

    /**
     * API lấy danh sách bác sĩ theo chuyên khoa.
     */
    public function getDoctorsByDepartment(Request $request): JsonResponse
    {
        $department = $request->query('department');

        if (!$department) {
            return response()->json([
                'status' => 'error',
                'message' => 'Chuyên khoa không được để trống'
            ], 400);
        }

        $doctors = Doctor::where('department', $department)->get(['id', 'name']);

        return response()->json([
            'status' => 'success',
            'data'   => $doctors
        ]);
    }

    /**
     * Ghi lại lịch sử thay đổi trạng thái hoặc hành động.
     */
    private function logHistory(Appointment $appointment, string $action, ?string $note = null): void
    {
        AppointmentHistory::create([
            'appointment_id' => $appointment->id,
            'action'         => $action,
            'changed_by'     => Auth::id(),
            'note'           => $note,
        ]);
    }

    /**
     * Lấy danh sách chuyên khoa duy nhất (đã sắp xếp).
     *
     * @return \Illuminate\Support\Collection
     */
    private function getDepartments()
    {
        return Doctor::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');
    }
}

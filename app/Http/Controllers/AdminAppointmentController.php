<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentHistory;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAppointmentController extends Controller
{
    public function __construct()
    {
        // Chỉ cho phép admin truy cập
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Hiển thị danh sách lịch hẹn cho admin
     */
    public function index()
    {
        $appointments = Appointment::with('doctor')
            ->orderByDesc('appointment_date')
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Hiển thị chi tiết một lịch hẹn
     */
    public function show(Appointment $appointment)
    {
        $appointment->load('doctor');
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Form chỉnh sửa lịch hẹn
     */
    public function edit(Appointment $appointment)
    {
        $departments = Doctor::query()
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $doctors = Doctor::all();

        return view('appointments.edit', compact('appointment', 'doctors', 'departments'));
    }

    /**
     * Cập nhật lịch hẹn
     */
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'phone'            => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'appointment_date' => 'required|date|after_or_equal:today',
            'department'       => 'required|string|max:255',
            'doctor_id'        => 'required|exists:doctors,id',
            'status'           => 'required|in:pending,confirmed,cancelled,edit_requested,cancel_requested',
        ]);

        $oldStatus = $appointment->status;
        $appointment->update($validated);

        // Nếu trạng thái thay đổi, ghi lại lịch sử
        $this->logAppointmentHistory($appointment, $oldStatus, $validated['status']);

        return redirect()->route('admin.appointments.index')->with('success', 'Cập nhật lịch hẹn thành công!');
    }

    /**
     * Xóa lịch hẹn
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('admin.appointments.index')->with('success', 'Xóa lịch hẹn thành công!');
    }

    /**
     * Xác nhận lịch hẹn (chuyển trạng thái từ pending sang confirmed)
     */
    public function confirm(Appointment $appointment)
    {
        if ($appointment->status !== Appointment::STATUS_PENDING) {
            return redirect()->route('admin.appointments.index')
                ->with('error', 'Chỉ có thể xác nhận lịch hẹn đang ở trạng thái chờ xác nhận.');
        }

        $this->updateStatusWithHistory($appointment, Appointment::STATUS_CONFIRMED, 'Xác nhận lịch hẹn');

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Đã xác nhận lịch hẹn thành công.');
    }

    /**
     * Duyệt yêu cầu chỉnh sửa
     */
    public function approveEdit(Appointment $appointment)
    {
        // Kiểm tra trạng thái của lịch hẹn, chỉ duyệt khi trạng thái là edit_requested
        if ($appointment->status !== Appointment::STATUS_EDIT_REQUESTED) {
            return redirect()->route('admin.appointments.index')
                ->with('error', 'Chỉ có thể duyệt yêu cầu chỉnh sửa khi lịch hẹn đang ở trạng thái yêu cầu sửa.');
        }

        // Duyệt yêu cầu sửa lịch hẹn và cập nhật trạng thái
        $this->updateStatusWithHistory($appointment, Appointment::STATUS_CONFIRMED, 'Duyệt yêu cầu chỉnh sửa lịch hẹn');

        return redirect()->route('admin.appointments.index')->with('success', 'Đã duyệt yêu cầu chỉnh sửa!');
    }

    /**
     * Từ chối yêu cầu chỉnh sửa
     */
    public function rejectEdit(Appointment $appointment)
    {
        // Kiểm tra trạng thái của lịch hẹn, chỉ từ chối khi trạng thái là edit_requested
        if ($appointment->status !== Appointment::STATUS_EDIT_REQUESTED) {
            return redirect()->route('admin.appointments.index')
                ->with('error', 'Chỉ có thể từ chối yêu cầu chỉnh sửa khi lịch hẹn đang ở trạng thái yêu cầu sửa.');
        }

        // Từ chối yêu cầu sửa lịch hẹn và cập nhật trạng thái
        $this->updateStatusWithHistory($appointment, Appointment::STATUS_PENDING, 'Từ chối yêu cầu chỉnh sửa lịch hẹn');

        return redirect()->route('admin.appointments.index')->with('success', 'Đã từ chối yêu cầu chỉnh sửa!');
    }

    /**
     * Duyệt yêu cầu hủy lịch
     */
    public function approveCancel(Appointment $appointment)
    {
        $this->updateStatusWithHistory($appointment, Appointment::STATUS_CANCELLED, 'Duyệt yêu cầu hủy lịch hẹn');

        return redirect()->route('admin.appointments.index')->with('success', 'Đã duyệt yêu cầu hủy!');
    }

    /**
     * Từ chối yêu cầu hủy lịch
     */
    public function rejectCancel(Appointment $appointment)
    {
        $this->updateStatusWithHistory($appointment, Appointment::STATUS_CONFIRMED, 'Từ chối yêu cầu hủy lịch hẹn');

        return redirect()->route('admin.appointments.index')->with('success', 'Đã từ chối yêu cầu hủy!');
    }

    /**
     * Cập nhật trạng thái lịch hẹn và ghi lại lịch sử
     */
    private function updateStatusWithHistory(Appointment $appointment, string $newStatus, string $note)
    {
        $oldStatus = $appointment->status;
        $appointment->update(['status' => $newStatus]);

        AppointmentHistory::create([
            'appointment_id' => $appointment->id,
            'action'         => $newStatus,
            'changed_by'     => Auth::id(),
            'note'           => "$note (trạng thái từ $oldStatus sang $newStatus)",
        ]);
    }

    /**
     * Ghi lại lịch sử thay đổi trạng thái lịch hẹn
     */
    private function logAppointmentHistory(Appointment $appointment, string $oldStatus, string $newStatus)
    {
        AppointmentHistory::create([
            'appointment_id' => $appointment->id,
            'action'         => $newStatus !== $oldStatus ? "status_changed_to_$newStatus" : 'updated',
            'changed_by'     => Auth::id(),
            'note'           => $oldStatus !== $newStatus
                ? "Cập nhật trạng thái từ $oldStatus sang $newStatus"
                : 'Cập nhật thông tin lịch hẹn',
        ]);
    }
}

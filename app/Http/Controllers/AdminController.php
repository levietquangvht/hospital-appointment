<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Áp dụng middleware xác thực & phân quyền admin.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Hiển thị trang dashboard cho admin.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('admin.dashboard', [
            'userCount'             => User::count(),
            'appointmentCount'      => Appointment::count(),
            'users'                 => User::latest()->take(10)->get(),
            'appointments'          => Appointment::latest()->take(10)->get(),

            // Dữ liệu yêu cầu chỉnh sửa / hủy
            'pendingEditRequests'   => Appointment::where('status', 'edit_requested')->latest()->get(),
            'pendingCancelRequests' => Appointment::where('status', 'cancel_requested')->latest()->get(),
        ]);
    }

    /**
     * Hiển thị danh sách tất cả lịch hẹn (dành cho admin).
     *
     * @return \Illuminate\View\View
     */
    public function listAppointments()
    {
        $appointments = Appointment::latest()->paginate(10);
        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * Phê duyệt yêu cầu chỉnh sửa lịch hẹn.
     */
    public function approveEdit(Appointment $appointment)
    {
        $appointment->status = 'approved';
        $appointment->save();

        return back()->with('success', 'Đã phê duyệt chỉnh sửa.');
    }

    /**
     * Từ chối yêu cầu chỉnh sửa lịch hẹn.
     */
    public function rejectEdit(Appointment $appointment)
    {
        $appointment->status = 'rejected';
        $appointment->save();

        return back()->with('error', 'Đã từ chối chỉnh sửa.');
    }

    /**
     * Phê duyệt yêu cầu huỷ lịch hẹn.
     */
    public function approveCancel(Appointment $appointment)
    {
        $appointment->status = 'cancelled';
        $appointment->save();

        return back()->with('success', 'Đã phê duyệt huỷ lịch.');
    }

    /**
     * Từ chối yêu cầu huỷ lịch hẹn.
     */
    public function rejectCancel(Appointment $appointment)
    {
        $appointment->status = 'rejected';
        $appointment->save();

        return back()->with('error', 'Đã từ chối huỷ lịch.');
    }
}

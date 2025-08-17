<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\{
    ContactController,
    AppointmentController,
    AdminAppointmentController,
    AdminController,
    DoctorController,
    AuthController
};

// Trang chủ → chuyển đến trang đặt lịch
Route::redirect('/', '/appointments/create');

// Trang đặt lịch (mọi người đều truy cập được)
Route::controller(AppointmentController::class)->group(function () {
    Route::get('/appointments/create', 'create')->name('appointments.create');
    Route::post('/appointments', 'store')->name('appointments.store');
});

// Khu vực người dùng (role: user)
Route::middleware(['auth', 'role:user'])
    ->prefix('appointments')
    ->name('appointments.')
    ->controller(AppointmentController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{appointment}', 'show')->name('show');
        Route::get('/{appointment}/edit', 'edit')->name('edit');
        Route::put('/{appointment}', 'update')->name('update');
        Route::delete('/{appointment}', 'destroy')->name('destroy');

        // Gửi yêu cầu sửa / hủy
        Route::post('/{appointment}/request-edit', 'submitRequestEdit')->name('requestEdit');  // Đã sửa ở đây
        Route::post('/{appointment}/request-cancel', 'requestCancel')->name('requestCancel');
        
        // Thêm route cho form yêu cầu sửa lịch (nếu cần thiết)
        Route::get('/{appointment}/request-edit-form', 'showRequestEditForm')->name('showRequestEditForm'); // Hiển thị form (nếu cần)
    });

// Khu vực quản trị (role: admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard admin
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Quản lý bác sĩ (CRUD) admin
        Route::resource('doctors', DoctorController::class)->except(['show']);

        // Quản lý lịch hẹn toàn quyền dành cho admin
        Route::prefix('appointments')
            ->name('appointments.')
            ->controller(AdminAppointmentController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{appointment}', 'show')->name('show');
                Route::get('/{appointment}/edit', 'edit')->name('edit');
                Route::put('/{appointment}', 'update')->name('update');
                Route::delete('/{appointment}', 'destroy')->name('destroy');

                // Các hành động phê duyệt / từ chối yêu cầu sửa, hủy
                Route::post('/{appointment}/approve-edit', 'approveEdit')->name('approveEdit');
                Route::post('/{appointment}/reject-edit', 'rejectEdit')->name('rejectEdit');
                Route::post('/{appointment}/approve-cancel', 'approveCancel')->name('approveCancel');
                Route::post('/{appointment}/reject-cancel', 'rejectCancel')->name('rejectCancel');

                // Route xác nhận lịch hẹn
                Route::post('/{appointment}/confirm', 'confirm')->name('confirm');
            });
    });

// Trang liên hệ
Route::get('/lien-he', [ContactController::class, 'show'])->name('contact');

// Auth
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');

    Route::get('/register', 'showRegisterForm')->name('register');
    Route::post('/register', 'register');

    Route::post('/logout', 'logout')->name('logout');
});

// API: Lấy danh sách bác sĩ theo chuyên khoa
Route::get('/api/doctors/by-department', [DoctorController::class, 'getByDepartment'])
    ->name('api.doctors.byDepartment');

// Fallback – trang lỗi 404 nếu route không tồn tại
Route::fallback(function () {
    return View::exists('errors.404')
        ? response()->view('errors.404', [], 404)
        : abort(404);
});
// Thêm route submit yêu cầu sửa lịch
Route::post('/{appointment}/request-edit', [AppointmentController::class, 'submitRequestEdit'])->name('appointments.submitEditRequest');

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HolidayController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('users/{id}/login-with-hr', [DashboardController::class, 'loginWithHR'])
    ->name('hr.login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/payroll-chart', [DashboardController::class, 'payrollChartData'])->name('dashboard.payroll.chart');
    Route::get('/dashboard/leaves', [DashboardController::class, 'getLeaves'])->name('dashboard.leaves');
    Route::get('/dashboard/leave/{id}/details', [DashboardController::class, 'getLeaveDetails'])->name('dashboard.leave.details');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clockOut');
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');

    // holidays (admin managed, used only for the attendance report)
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holiday.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holiday.store');
    Route::get('/holidays/{holiday}/edit', [HolidayController::class, 'edit'])->name('holiday.edit');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holiday.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holiday.destroy');

    // users
    Route::resource('user', UserController::class);
    // reset password
    Route::get('/user/{id}/change-password', [UserController::class, 'changePassword'])->name('user.changePassword');
    Route::post('/user/{id}/update-password', [UserController::class, 'updatePassword'])->name('user.updatePassword');

    // employee
    Route::resource('employee', EmployeeController::class);
    Route::post('/employee/status/update', [EmployeeController::class, 'updateStatus'])->name('employee.updateStatus');
    Route::get('/employee/{id}/bank-details', [EmployeeController::class, 'bankDetails'])
    ->name('employee.bank-details');

    //leave
    Route::resource('leave', LeaveController::class);
    Route::get('/leave/{id}/status-update', [LeaveController::class, 'leaveStatus'])->name('leave.Status');
    Route::post('/leave/status/update', [LeaveController::class, 'updateStatus'])->name('leave.updateStatus');

    // payslip
    Route::get('/payslips', [PayslipController::class, 'index'])->name('payslips.index');
    Route::post('/payslips/preview', [PayslipController::class, 'previewMonthlyPayslips'])->name('payslips.preview');
    Route::post('/payslips/store', [PayslipController::class, 'storeMonthlyPayslips'])->name('payslips.store');
    Route::post('/payslips/clear-preview', [PayslipController::class, 'clearPreview'])->name('payslips.clearPreview');
    Route::get('/payslips/{payslip}', [PayslipController::class, 'show'])->name('payslips.show');
    Route::get('/payslips/{payslip}/pdf', [PayslipController::class, 'downloadPdf'])->name('payslips.pdf');
    Route::post('/payslips/{payslip}/mark-paid', [PayslipController::class, 'markAsPaid'])->name('payslips.markPaid');
    Route::get('/payslips/{payslip}/edit', [PayslipController::class, 'edit'])->name('payslips.edit');
    Route::put('/payslips/{payslip}/update', [PayslipController::class, 'update'])->name('payslips.update');
    Route::delete('/payslips/{payslip}', [PayslipController::class, 'destroy'])->name('payslips.destroy');
    
    // notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unreadCount');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

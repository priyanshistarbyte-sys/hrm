<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'Admin') {
            abort_unless(Auth::user()->can('attendance-manage'), 403);

            $query = Attendance::with('employee')->whereHas('employee', function ($query) {
                $query->where('created_by', Auth::id());
            });

            if ($request->filled('date')) {
                $query->whereDate('attendance_date', $request->date);
            }
            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $attendances = $query->latest('attendance_date')->latest('clock_in')->paginate(25)->withQueryString();
            $employees = Employee::where('created_by', Auth::id())->where('status', 1)->orderBy('name')->get();

            return view('attendance.index', compact('attendances', 'employees'));
        }

        abort_unless(Auth::user()->role === 'Employee' && Auth::user()->can('attendance-manage'), 403);

        $employee = Employee::where('user_id', Auth::id())->firstOrFail();
        $today = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();
        $attendances = Attendance::where('employee_id', $employee->id)
            ->latest('attendance_date')->paginate(25);

        return view('attendance.index', compact('employee', 'today', 'attendances'));
    }

    public function clockIn()
    {
        abort_unless(Auth::user()->role === 'Employee' && Auth::user()->can('attendance-manage'), 403);

        $employee = Employee::where('user_id', Auth::id())->firstOrFail();
        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $employee->id, 'attendance_date' => today()],
            ['clock_in' => now(), 'status' => 'Present']
        );

        if (!$attendance->wasRecentlyCreated) {
            return back()->with('warning', 'You have already clocked in today.');
        }

        return back()->with('success', 'Clocked in successfully at ' . $attendance->clock_in->format('h:i A') . '.');
    }

    public function clockOut()
    {
        abort_unless(Auth::user()->role === 'Employee' && Auth::user()->can('attendance-manage'), 403);

        $employee = Employee::where('user_id', Auth::id())->firstOrFail();
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())->first();

        if (!$attendance || !$attendance->clock_in) {
            return back()->with('warning', 'Clock in before clocking out.');
        }
        if ($attendance->clock_out) {
            return back()->with('warning', 'You have already clocked out today.');
        }

        $attendance->update(['clock_out' => now()]);

        return back()->with('success', 'Clocked out successfully at ' . $attendance->fresh()->clock_out->format('h:i A') . '.');
    }

    public function update(Request $request, Attendance $attendance)
    {
        abort_unless(Auth::user()->role === 'Admin' && Auth::user()->can('attendance-manage'), 403);
        abort_unless($attendance->employee?->created_by === Auth::id(), 404);

        $validated = $request->validate([
            'clock_in' => ['nullable', 'date'],
            'clock_out' => ['nullable', 'date', 'after_or_equal:clock_in'],
            'status' => ['required', 'in:Present,Absent,Half Day,On Leave'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $attendance->update($validated);

        return back()->with('success', 'Attendance record updated.');
    }
}
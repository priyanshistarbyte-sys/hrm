<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $year  = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        // Guard against out-of-range values
        $month = min(max($month, 1), 12);
        $selectedMonth = sprintf('%04d-%02d', $year, $month);

        if (Auth::user()->role === 'Admin') {
            abort_unless(Auth::user()->can('attendance-manage'), 403);

            $employees = Employee::where('created_by', Auth::id())->where('status', 1)->orderBy('name')->get();

            $years = $this->availableYears(
                Attendance::whereHas('employee', fn ($q) => $q->where('created_by', Auth::id()))
            );

            // Monthly grid (matrix) for the selected month/year
            $gridEmployees = $request->filled('employee_id')
                ? $employees->where('id', $request->employee_id)->values()
                : $employees;
            $grid = $this->buildGrid($gridEmployees, $selectedMonth);

            // Detailed records for the correction table (same month scope)
            $attendances = Attendance::with('employee')
                ->whereHas('employee', fn ($q) => $q->where('created_by', Auth::id()))
                ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->employee_id))
                ->whereYear('attendance_date', $year)
                ->whereMonth('attendance_date', $month)
                ->latest('attendance_date')->latest('clock_in')
                ->paginate(25)->withQueryString();

            return view('attendance.index', compact('attendances', 'employees', 'grid', 'selectedMonth', 'year', 'month', 'years'));
        }

        abort_unless(Auth::user()->role === 'Employee' && Auth::user()->can('attendance-manage'), 403);

        $employee = Employee::where('user_id', Auth::id())->firstOrFail();
        $today = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();

        $years = $this->availableYears(Attendance::where('employee_id', $employee->id));
        $grid  = $this->buildGrid(collect([$employee]), $selectedMonth);

        return view('attendance.index', compact('employee', 'today', 'grid', 'selectedMonth', 'year', 'month', 'years'));
    }

    /**
     * Distinct years (newest first) that have attendance records, plus the current year.
     */
    private function availableYears($base)
    {
        return (clone $base)
            ->pluck('attendance_date')
            ->map(fn ($date) => (int) Carbon::parse($date)->year)
            ->push((int) Carbon::now()->year)
            ->unique()
            ->sortDesc()
            ->values();
    }

    /**
     * Build a month attendance matrix (rows = employees, columns = each day).
     * Returns ['days' => [...], 'rows' => [...], 'workingDays' => int].
     *
     * Company off-days: every Sunday + the 1st and 3rd Saturday of the month.
     */
    private function buildGrid($employees, string $selectedMonth): array
    {
        $start = Carbon::createFromFormat('Y-m-d', $selectedMonth . '-01')->startOfMonth();
        $end   = (clone $start)->endOfMonth();
        $today = Carbon::today();

        // Admin-defined holidays overlapping this month (attendance report only — no payroll impact).
        // Each holiday is a date range; expand it into the individual dates that fall in the month.
        $holidayDates = [];
        $holidays = Holiday::whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->get();
        foreach ($holidays as $holiday) {
            $hs = Carbon::parse($holiday->start_date)->max($start);
            $he = Carbon::parse($holiday->end_date)->min($end);
            for ($h = (clone $hs); $h <= $he; $h->addDay()) {
                $holidayDates[$h->toDateString()] = true;
            }
        }

        // Column headers + off-day flags + working-day count
        $days = [];
        $workingDays = 0;
        $saturdayCount = 0;
        for ($d = (clone $start); $d <= $end; $d->addDay()) {
            $isSaturday = $d->isSaturday();
            if ($isSaturday) {
                $saturdayCount++;
            }
            $isHoliday = isset($holidayDates[$d->toDateString()]);
            // Weekends are the only non-working days. Holidays remain COUNTED as working
            // days (they must not shrink the total) and are auto-credited below.
            $isWeekendOff = $d->isSunday() || ($isSaturday && in_array($saturdayCount, [1, 3]));
            $isOff = $isWeekendOff;
            if (!$isWeekendOff) {
                $workingDays++;
            }
            $days[] = [
                'day'       => $d->day,
                'dow'       => $d->format('D'),
                'date'      => $d->toDateString(),
                'isOff'     => $isOff,
                'isHoliday' => $isHoliday,
                'isFuture'  => $d->greaterThan($today),
                'isToday'   => $d->isSameDay($today),
            ];
        }

        $employeeIds = $employees->pluck('id');
        $userIds     = $employees->pluck('user_id');

        // Attendance records for the month, grouped by employee
        $records = Attendance::whereIn('employee_id', $employeeIds)
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy('employee_id');

        // Approved full-day leaves -> user_id => [ 'Y-m-d' => true ]
        $leaveDates = [];
        $leaves = Leave::whereIn('user_id', $userIds)
            ->where('status', 'Approve')
            ->where('leave_type', 1)
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->get();
        foreach ($leaves as $leave) {
            $ls = Carbon::parse($leave->start_date)->max($start);
            $le = Carbon::parse($leave->end_date)->min($end);
            for ($d = (clone $ls); $d <= $le; $d->addDay()) {
                $leaveDates[$leave->user_id][$d->toDateString()] = true;
            }
        }

        $rows = [];
        foreach ($employees as $emp) {
            $byDay = ($records[$emp->id] ?? collect())
                ->keyBy(fn ($r) => Carbon::parse($r->attendance_date)->day);

            $cells = [];
            $presentScore = 0;

            foreach ($days as $day) {
                if ($day['isHoliday']) {
                    $status = 'holiday';
                    // A holiday on a working day is paid/credited, so it never lowers the total.
                    if (!$day['isOff']) {
                        $presentScore += 1;
                    }
                } elseif ($day['isOff']) {
                    $status = 'off';
                } elseif ($day['isFuture']) {
                    $status = 'future';
                } else {
                    $rec = $byDay->get($day['day']);
                    if ($rec) {
                        switch ($rec->status) {
                            case 'On Leave':
                                $status = 'leave';
                                break;
                            case 'Absent':
                                $status = 'absent';
                                break;
                            default: // Present (and Half Day counted as present)
                                $status = 'present';
                                $presentScore += 1;
                                break;
                        }
                    } elseif (isset($leaveDates[$emp->user_id][$day['date']])) {
                        $status = 'leave';
                    } else {
                        $status = 'absent';
                    }
                }

                $cells[$day['day']] = $status;
            }

            $rows[] = [
                'employee' => $emp,
                'cells'    => $cells,
                'total'    => $presentScore,
            ];
        }

        return ['days' => $days, 'rows' => $rows, 'workingDays' => $workingDays];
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
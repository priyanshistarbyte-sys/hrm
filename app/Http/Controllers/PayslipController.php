<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Payslip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\PayslipGeneratedMail;
use Yajra\DataTables\Facades\DataTables;

class PayslipController extends Controller
{
    
    public function index(Request $request)
    {
        if (auth()->user()->can('payslip-manage')) {
            if(Auth::user()->role == 'Admin')
            {
                if ($request->ajax()) {
                    $query = Payslip::with('employee')->where('created_by', '=', Auth::user()->id)->orderBy('created_at', 'desc');
                      return DataTables::of($query)
                        ->addIndexColumn()
                        ->addColumn('employee', function ($payslip) {
                                return $payslip->employee ? $payslip->employee->name : '-';
                        })
                        ->filterColumn('employee', function ($query, $keyword) {
                            $query->whereHas('employee', function ($q) use ($keyword) {
                                    $q->where('name', 'like', "%{$keyword}%");
                            });
                        })
                        ->addColumn('monthly_salary', function ($payslip) {
                             return '₹ ' . number_format($payslip->monthly_salary, 2);
                        })
                        ->filterColumn('monthly_salary', function ($query, $keyword) {
                                $keyword = str_replace([',', '₹', ' '], '', $keyword);
                                $query->whereRaw('monthly_salary LIKE ?', ["%{$keyword}%"]);
                        })
                        ->addColumn('net_salary', function ($payslip) {
                            return '₹ ' . number_format($payslip->net_salary, 2);
                        })
                        ->filterColumn('net_salary', function ($query, $keyword) {
                            $keyword = str_replace([',', '₹', ' '], '', $keyword);
                            $query->whereRaw('net_salary LIKE ?', ["%{$keyword}%"]);
                        })
                        ->addColumn('status', function ($payslip) {
                            $status = '';
                            if ($payslip->status == 'Paid') {
                                $status = '<span class="badge bg-success">Paid</span>';
                            } else {
                                $status = '<span class="badge bg-warning text-dark">Generated</span>';
                            } 
                            return $status;
                        })
                        ->filterColumn('status', function ($query, $keyword) {
                                $query->where('status', 'like', "%{$keyword}%");
                        })
                       
                        ->addColumn('actions', function ($payslip) {
                            $buttons = '';
                            if (auth()->user()->can('payslip-show')) {
                                $showUrl = route('payslips.show', $payslip->id);
                                $buttons .= '
                                        <a href="' . $showUrl . '" class="btn btn-sm ms-2 ">
                                            <i class="fa fa-eye me-2"></i> 
                                        </a>
                                    ';
                            }
                            if (auth()->user()->can('payslip-create')) {
                                $editUrl = route('payslips.edit', $payslip->id);
                                $buttons .= '
                                        <a href="' . $editUrl . '" class="btn btn-sm">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        ';
                                $deleteUrl = route('payslips.destroy', $payslip->id);
                                $buttons .= '
                                    <button type="button" class="btn tbl-btn action-btn delete-btn"
                                            data-url="'.$deleteUrl.'"
                                            data-bs-toggle="tooltip" title="Delete">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    ';
                            }
                           return $buttons;
                    })
                    ->rawColumns(['employee','monthly_salary','net_salary','status','actions'])
                    ->make(true);
                }
                 $employees = Employee::where('status', 1)->orderBy('name')->get();

                 // Restore last preview (selection + rows) so a page refresh keeps the state
                 $preview     = session('payslip_preview');
                 $previewData = $preview['data'] ?? [];
                 $month       = $preview['month'] ?? null;
                 $employeeId  = $preview['employee_id'] ?? null;

                 return view('payslip.index', compact('employees', 'previewData', 'month', 'employeeId'));
            }else
            {
                if(Auth::user()->role == 'Employee')
                {
                    if ($request->ajax()) {
                    $query = Payslip::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc');
                        return DataTables::of($query)
                        ->addIndexColumn()
                        ->addColumn('monthly_salary', function ($payslip) {
                             return '₹ ' . number_format($payslip->monthly_salary, 2);
                        })
                        ->filterColumn('monthly_salary', function ($query, $keyword) {
                                $keyword = str_replace([',', '₹', ' '], '', $keyword);
                                $query->whereRaw('monthly_salary LIKE ?', ["%{$keyword}%"]);
                        })
                        ->addColumn('deduction_amount', function ($payslip) {
                             return '₹ ' . number_format($payslip->deduction_amount, 2);
                        })
                        ->filterColumn('deduction_amount', function ($query, $keyword) {
                                $keyword = str_replace([',', '₹', ' '], '', $keyword);
                                $query->whereRaw('deduction_amount LIKE ?', ["%{$keyword}%"]);
                        })
                        ->addColumn('net_salary', function ($payslip) {
                            return '₹ ' . number_format($payslip->net_salary, 2);
                        })
                        ->filterColumn('net_salary', function ($query, $keyword) {
                            $keyword = str_replace([',', '₹', ' '], '', $keyword);
                            $query->whereRaw('net_salary LIKE ?', ["%{$keyword}%"]);
                        })
                        ->addColumn('status', function ($payslip) {
                            $status = '';
                            if ($payslip->status == 'Paid') {
                                $status = '<span class="badge bg-success">Paid</span>';
                            } else {
                                $status = '<span class="badge bg-warning text-dark">Generated</span>';
                            } 
                            return $status;
                        })
                        ->filterColumn('status', function ($query, $keyword) {
                                $query->where('status', 'like', "%{$keyword}%");
                        })
                       
                        ->addColumn('actions', function ($payslip) {
                            $buttons = '';
                            if (auth()->user()->can('payslip-show')) {
                                $showUrl = route('payslips.show', $payslip->id);
                                $buttons .= '
                                        <a href="' . $showUrl . '" class="btn btn-sm ms-2 ">
                                            <i class="fa fa-eye me-2"></i> 
                                        </a>
                                    ';
                            }
                           return $buttons;
                    })
                    ->rawColumns(['monthly_salary','deduction_amount','net_salary','status','actions'])
                    ->make(true);
                }
                    return view('employee.payslip');
                }
                return redirect()->back()->with('error', 'Permission Denied!');
            }
        }else{
             return redirect()->back()->with('error', 'Permission Denied!');
        }
    }

    public function previewMonthlyPayslips(Request $request)
    {
        if (!auth()->user()->can('payslip-create')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        $request->validate([
            'month' => 'required|date_format:Y-m',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $month = $request->month;
        $employeeId = $request->employee_id;

        // Employees that already have a payslip for this month
        $existingEmployeeIds = Payslip::where('month', $month)->pluck('employee_id')->all();

        // Prevent duplicate (per-employee aware)
        if ($employeeId) {
            if (in_array($employeeId, $existingEmployeeIds)) {
                return redirect()->back()->with('error', 'Payslip for this employee already exists for the selected month.');
            }
        } elseif (!empty($existingEmployeeIds) && Employee::where('status', 1)->whereNotIn('id', $existingEmployeeIds)->doesntExist()) {
            return redirect()->back()->with('error', 'Payslips for this month already exist.');
        }

        $startOfMonth = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        $endOfMonth   = Carbon::createFromFormat('Y-m-d', $month . '-01')->endOfMonth()->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | STEP 1: BUILD HOLIDAY DATE LIST (CORRECT FOR ALL MONTHS)
        | Company Rule:
        | - Sunday = Holiday
        | - 1st & 3rd Saturday = Holiday
        |--------------------------------------------------------------------------
        */
        $holidayDates = [];
        $saturdayCount = 0;

        for ($d = $startOfMonth->copy(); $d <= $endOfMonth; $d->addDay()) {

            if ($d->isSunday()) {
                $holidayDates[] = $d->toDateString();
            }

            if ($d->isSaturday()) {
                $saturdayCount++;
                if (in_array($saturdayCount, [1, 3])) {
                    $holidayDates[] = $d->toDateString();
                }
            }
        }

        $totalDays   = $startOfMonth->daysInMonth;
        $holidays    = count($holidayDates);
        $workingDays = $totalDays - $holidays;

        /*
        |--------------------------------------------------------------------------
        | STEP 2: EMPLOYEE LOOP
        |--------------------------------------------------------------------------
        */
        $employeesQuery = Employee::where('status', 1);

        if ($employeeId) {
            $employeesQuery->where('id', $employeeId);
        } else {
            // Skip employees who already have a payslip for this month
            $employeesQuery->whereNotIn('id', $existingEmployeeIds);
        }

        $employees = $employeesQuery->get();
        if ($employees->isEmpty()) {
            return redirect()->back()->with('error', 'No Employees Found!');
        }

        $previewData = [];

        foreach ($employees as $employee) {

            if (!$employee->salary || $workingDays <= 0) {
                continue;
            }

            $monthlySalary = $employee->salary;
            $perDaySalary  = $monthlySalary / $workingDays;
            $perHourSalary = $perDaySalary / 8;

            /*
            |--------------------------------------------------------------------------
            | STEP 3: FETCH APPROVED LEAVES (OVERLAP SAFE)
            |--------------------------------------------------------------------------
            */
            $leaves = Leave::where('user_id', $employee->user_id)
                ->where('status', 'Approve')
                ->whereDate('start_date', '<=', $endOfMonth)
                ->whereDate('end_date', '>=', $startOfMonth)
                ->get();

            $leaveDays  = 0;
            $leaveHours = 0;

            /*
            |--------------------------------------------------------------------------
            | STEP 4: LEAVE CALCULATION (HOLIDAY-AWARE)
            |--------------------------------------------------------------------------
            */
            foreach ($leaves as $leave) {

                $leaveStart = Carbon::parse($leave->start_date)->max($startOfMonth);
                $leaveEnd   = Carbon::parse($leave->end_date)->min($endOfMonth);

                if ($leaveStart->gt($leaveEnd)) {
                    continue;
                }

                // FULL DAY LEAVE
                if ($leave->leave_type == 1) {
                    for ($d = $leaveStart->copy(); $d <= $leaveEnd; $d->addDay()) {
                        if (!in_array($d->toDateString(), $holidayDates)) {
                            $leaveDays++;
                        }
                    }
                }

                // HOURLY LEAVE
                if ($leave->leave_type == 2) {
                    for ($d = $leaveStart->copy(); $d <= $leaveEnd; $d->addDay()) {
                        if (!in_array($d->toDateString(), $holidayDates)) {
                            $leaveHours += $leave->hours;
                        }
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | STEP 5: SALARY CALCULATION
            |--------------------------------------------------------------------------
            */
            $dailyDeduction  = $leaveDays * $perDaySalary;
            $hourlyDeduction = $leaveHours * $perHourSalary;
            $totalDeduction  = $dailyDeduction + $hourlyDeduction;

            $netSalary = max(0, $monthlySalary - $totalDeduction);

            $previewData[] = [
                'user_id'         => $employee->user_id,
                'employee_id'     => $employee->id,
                'name'            => $employee->name,
                'monthly_salary'  => round($monthlySalary, 2),
                'total_days'      => $totalDays,
                'working_days'    => $workingDays,
                'total_hours'     => $workingDays * 8,
                'per_day_salary'  => round($perDaySalary, 2),
                'per_hour_salary' => round($perHourSalary, 2),
                'holidays'        => $holidays,
                'leave_days'      => $leaveDays,
                'leave_hours'     => round($leaveHours, 2),
                'deduction'       => round($totalDeduction, 2),
                'net_salary'      => round($netSalary, 2),
            ];
        }

        // Store the preview (selection + computed rows) in the session, then redirect (PRG).
        // This lets the user refresh the page without re-submitting the form and keeps
        // the selected month/employee and the preview rows intact.
        session([
            'payslip_preview' => [
                'month'       => $month,
                'employee_id' => $employeeId,
                'data'        => $previewData,
            ],
        ]);

        return redirect()->route('payslips.index');
    }


    public function clearPreview()
    {
        session()->forget('payslip_preview');

        return redirect()->route('payslips.index');
    }

    public function storeMonthlyPayslips(Request $request)
    {
        
        $month = $request->month;
        if(!$month){
            return redirect()->back()->with('error', 'Month is required.');
        }
        $startOfMonth = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        $totalDays   = $startOfMonth->daysInMonth;
        
        $createdPayslips = [];

        DB::transaction(function () use ($request, $totalDays, &$createdPayslips) {
            foreach ($request->rows as $row) {
                $employee = Employee::find($row['employee_id']);
                if (!$employee) {
                    continue;
                }

                // Skip if a payslip for this employee/month already exists
                $alreadyExists = Payslip::where('month', $request->month)
                    ->where('employee_id', $row['employee_id'])
                    ->exists();
                if ($alreadyExists) {
                    continue;
                }

                $user_id = $employee->user_id;
                $payslip = Payslip::create([
                    'user_id'          => $user_id,
                    'employee_id'      => $row['employee_id'],
                    'month'            => $request->month,
                    'total_days'       => $totalDays,
                    'working_days'     => $row['working_days'],
                    'holidays'         => $row['holidays'],
                    'leave_days'       => $row['leave_days'],
                    'leave_hours'      => $row['leave_hours'],
                    'monthly_salary'   => $row['monthly_salary'],
                    'per_hour_salary'  => $row['per_hour_salary'] ?? 0,
                    'per_day_salary'   => $row['per_day_salary'] ?? 0,
                    'deduction_amount' => $row['deduction'],
                    'net_salary'       => $row['net_salary'],
                    'status'           => 'Generated',
                    'created_by'       => Auth::user()->id,

                ]);

                $createdPayslips[] = $payslip;
            }
        });

        // Preview consumed – clear the stored selection/rows.
        session()->forget('payslip_preview');

        // Notify each employee by email (after commit so failures don't roll back data).
        // Space the sends ~1s apart to stay within Mailtrap's sandbox rate limit
        // (free plan rejects more than ~1 email/second with a 550 error).
        foreach (array_values($createdPayslips) as $index => $payslip) {
            if ($index > 0) {
                sleep(1);
            }
            $this->sendPayslipEmail($payslip);
        }

        return redirect()->route('payslips.index')->with('success', 'Payslips saved successfully.');
    }

    /**
     * Email a generated payslip to the employee. Failures are logged, never thrown,
     * so a mail issue can't break payslip generation.
     */
    private function sendPayslipEmail(Payslip $payslip): void
    {
        try {
            $payslip->loadMissing('employee.user');

            $email = $payslip->employee->user->email
                ?? $payslip->employee->email
                ?? null;

            if ($email) {
                Mail::to($email)->send(new PayslipGeneratedMail($payslip));
            }
        } catch (\Throwable $e) {
            Log::error('Payslip email failed for payslip ' . $payslip->id . ': ' . $e->getMessage());
        }
    }


    public function generateMonthlyPayslips(Request $request)
    {
       
        $rules = [
           'month' => 'required|date_format:Y-m',
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }
        $month = $request->month;

        $alreadyGenerated = Payslip::where('month', $month)->exists();

        if ($alreadyGenerated) {
            return redirect()->back()
                ->with('error', 'Payslips for this month have already been generated.');
        }

        $startOfMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endOfMonth   = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        $totalDays = $startOfMonth->daysInMonth;
        
        $sundays = 0;
        $date = $startOfMonth->copy();
        while ($date <= $endOfMonth) {
            if ($date->isSunday()) {
                $sundays++;
            }
            $date->addDay();
        }

        
        $saturdays = 2;

        $holidays = $sundays + $saturdays;
        $workingDays = $totalDays - $holidays;

        
       
        DB::beginTransaction();

        try {
            $employees = Employee::where('status', 1)->get();

            foreach ($employees as $employee) {

                $monthlySalary = $employee->salary ?? 0;

                if ($monthlySalary <= 0 || $workingDays <= 0) {
                    continue;
                }

                // Salary breakdown
                $perDaySalary  = $monthlySalary / $workingDays;
                $perHourSalary = $perDaySalary / 8;

                // 🔹 Fetch APPROVED leaves in this month
                $leaves = Leave::where('user_id', $employee->user_id)
                    ->where('status', 'Approve')
                    ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                        $q->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                        ->orWhereBetween('end_date', [$startOfMonth, $endOfMonth]);
                    })
                    ->get();

                $leaveDays = 0;
                $leaveHours = 0;

                foreach ($leaves as $leave) {

                    // Full Day Leave
                    if ($leave->leave_type == 1) {
                        $leaveStart = Carbon::parse($leave->start_date)->max($startOfMonth);
                        $leaveEnd   = Carbon::parse($leave->end_date)->min($endOfMonth);

                        $leaveDays += $leaveStart->diffInDays($leaveEnd) + 1;
                    }

                    // Hourly Leave
                    if ($leave->leave_type == 2) {
                        $leaveStart = Carbon::parse($leave->start_date)->max($startOfMonth);
                        $leaveEnd   = Carbon::parse($leave->end_date)->min($endOfMonth);
                        // Number of days this hourly leave spans
                        $daysCount = $leaveStart->diffInDays($leaveEnd) + 1;
                        // Total hours = hours per day × number of days
                        $leaveHours += ($leave->hours * $daysCount);
                    }
                }

                // 🔹 Deduction calculation
                $dailyDeduction  = $leaveDays * $perDaySalary;
                $hourlyDeduction = $leaveHours * $perHourSalary;
                $totalDeduction  = $dailyDeduction + $hourlyDeduction;

                $netSalary = max(0, $monthlySalary - $totalDeduction);
                
                // 🔹 Save payslip
                Payslip::create([
                    'user_id'         => $employee->user_id,
                    'employee_id'      => $employee->id,
                    'month'            => $month,
                    'total_days'       => $totalDays,
                    'holidays'         => $holidays,
                    'working_days'     => $workingDays,
                    'leave_days'       => $leaveDays,
                    'leave_hours'      => $leaveHours,
                    'monthly_salary'   => $monthlySalary,
                    'per_day_salary'   => round($perDaySalary, 2),
                    'per_hour_salary'  => round($perHourSalary, 2),
                    'deduction_amount' => round($totalDeduction, 2),
                    'net_salary'       => round($netSalary, 2),
                    'status'           => 'Generated',
                    'created_by'       => $employee->created_by ?? null,
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Payslips generated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show(Payslip $payslip)
    {
        if (!auth()->user()->can('payslip-show')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        $payslip->load('employee');

        return view('payslip.show', compact('payslip'));
    }

    public function downloadPdf(Payslip $payslip)
    {
        if (!auth()->user()->can('payslip-download')) {
           return redirect()->back()->with('error', 'Permission Denied!');
        }

        $payslip->load('employee');

        $pdf = Pdf::loadView('payslip.pdf', compact('payslip'))
            ->setPaper('A4', 'portrait');

        return $pdf->download(
            'Payslip-' . $payslip->employee->name . '-' . $payslip->month . '.pdf'
        );
    }

    public function markAsPaid(Payslip $payslip)
    {
        if (!auth()->user()->can('payslip-manage')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        if ($payslip->status === 'Paid') {
            return redirect()->back()->with('error', 'Payslip already marked as Paid.');
        }

        $payslip->update([
            'status'  => 'Paid',
            'paid_at'=> Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Payslip marked as Paid successfully.');
    }
    public function edit(Payslip $payslip)
    {
        if (!auth()->user()->can('payslip-create')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }
        
        return view('payslip.edit', compact('payslip'));
    }
    
    public function update(Request $request, Payslip $payslip)
    {
        if (!auth()->user()->can('payslip-create')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        $request->validate([
            'monthly_salary' => 'required|numeric|min:0',
            'working_days' => 'required|numeric|min:0',
            'leave_days' => 'required|numeric|min:0',
            'leave_hours' => 'required|numeric|min:0',
        ]);

        $perDaySalary = $request->working_days > 0 ? $request->monthly_salary / $request->working_days : 0;
        $perHourSalary = $perDaySalary / 8;
        $deduction = ($request->leave_days * $perDaySalary) + ($request->leave_hours * $perHourSalary);
        $netSalary = max(0, $request->monthly_salary - $deduction);

        $payslip->update([
            'monthly_salary' => $request->monthly_salary,
            'working_days' => $request->working_days,
            'leave_days' => $request->leave_days,
            'leave_hours' => $request->leave_hours,
            'per_day_salary' => round($perDaySalary, 2),
            'per_hour_salary' => round($perHourSalary, 2),
            'deduction_amount' => round($deduction, 2),
            'net_salary' => round($netSalary, 2),
        ]);

        return redirect()->route('payslips.index')->with('success', 'Payslip updated successfully.');
    }

    public function destroy(Payslip $payslip)
    {
        if (!auth()->user()->can('payslip-create')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        $payslip->delete();

        return redirect()->back()->with('success', 'Payslip deleted successfully.');
    }
}

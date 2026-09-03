<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Payslip;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
   
    public function loginWithHR(Request $request, $id)
    {
       
        $user = \App\Models\User::find($id);
        
        if (!$user) {
            abort(404, 'User not found');
        }
        // Verify token from main-site
        $expectedToken = hash_hmac('sha256', $id, env('APP_KEY'));
        if (!hash_equals($expectedToken, $request->query('token'))) {
            abort(403, 'Invalid signature.');
        }
        // Log in user
        \Auth::login($user, true);
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'))->with('success', 'Logged in successfully!');
    }
    public function index(Request $request)
    {
        if (auth()->user()->can('dashboard-manage')) {
            if(Auth::user()->role == 'Admin')
            {
                if ($request->ajax()) {

                    $query = Payslip::with('employee')->where('created_by', '=', Auth::user()->id)->orderBy('created_at', 'desc');
                    if ($request->month) {
                        $query->where('month', $request->month);
                    }

                    if ($request->employee_id) {
                        $query->where('employee_id', $request->employee_id);
                    }

                    if ($request->status) {
                        $query->where('status', $request->status);
                    }

                    return DataTables::of($query)
                        ->addIndexColumn()

                        ->addColumn('employee', fn ($p) => $p->employee->name ?? '-')

                        ->addColumn('monthly_salary', fn ($p) =>
                            '₹ ' . number_format($p->monthly_salary, 2)
                        )

                        ->addColumn('deduction', fn ($p) =>
                            '₹ ' . number_format($p->deduction_amount, 2)
                        )

                        ->addColumn('net_salary', fn ($p) =>
                            '₹ ' . number_format($p->net_salary, 2)
                        )

                        ->addColumn('status', function ($p) {
                            return $p->status === 'Paid'
                                ? '<span class="badge bg-success">Paid</span>'
                                : '<span class="badge bg-warning text-dark">Generated</span>';
                        })

                        ->rawColumns(['status'])
                        ->make(true);
                }

                $employees = Employee::where('status', 1)->get();
                $todayAttendance = Attendance::whereDate('attendance_date', today())
                    ->whereHas('employee', fn ($query) => $query->where('created_by', Auth::id()))
                    ->selectRaw("status, count(*) as total")
                    ->groupBy('status')->pluck('total', 'status');
                return view('dashboard', compact('employees', 'todayAttendance'));
            }
            elseif(Auth::user()->role == 'Employee')
            {
                $employee = Employee::where('user_id', Auth::id())->first();

                if (!$employee) {
                    return redirect()->route('login')->with('error', 'Employee record not found.');
                }

                // Current month
                $currentMonth = now()->format('Y-m');

                $currentPayslip = Payslip::where('employee_id', $employee->id)
                    ->where('month', $currentMonth)
                    ->first();

                // Current month approved leaves count
                $currentMonthLeaves = Leave::where('user_id', Auth::user()->id)
                    ->where('status', 'Approve')
                    ->whereYear('start_date', now()->year)
                    ->whereMonth('start_date', now()->month)
                    ->count();

                $todayAttendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('attendance_date', today())->first();

                // Last 6 months payslips
                $payslips = Payslip::where('employee_id', $employee->id)
                    ->orderBy('month', 'desc')
                    ->limit(6)
                    ->get()
                    ->reverse();

                return view('employee.dashboard', compact(
                    'employee',
                    'currentPayslip',
                    'payslips',
                    'currentMonthLeaves'
                    , 'todayAttendance'
                ));
            }
            else
            {
                return redirect()->route('login')->with('error', 'Permission Denied!');
            }
             
        }else{
            return redirect()->route('login')->with('error', 'Permission Denied!');
        }
    }

    public function payrollChartData(Request $request)
    {
        $query = Payslip::with('employee');

        if ($request->month) {
            $query->where('month', $request->month);
        }

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $data = $query->get();

        $labels = [];
        $monthlySalary = [];
        $deduction = [];
        $netSalary = [];

        foreach ($data as $row) {
            $labels[] = $row->employee->name ?? 'Unknown';
            $monthlySalary[] = round($row->monthly_salary, 2);
            $deduction[] = round($row->deduction_amount, 2);
            $netSalary[] = round($row->net_salary, 2);
        }

        return response()->json([
            'labels' => $labels,
            'monthly_salary' => $monthlySalary,
            'deduction' => $deduction,
            'net_salary' => $netSalary,
        ]);
    }

    public function getLeaves(Request $request)
    {
        try {
            $leaves = Leave::with('employee')
                ->whereHas('employee', function($query) {
                    $query->where('created_by', Auth::user()->id);
                })
                ->whereNotIn('status', ['Reject'])
                ->get()
                ->map(function ($leave) {
                    $color = '#28a745'; // Default green for Approve
                    if ($leave->status === 'Pending') {
                        $color = '#ffc107'; // Warning color for Pending
                    }
                    
                    return [
                        'id' => $leave->id,
                        'title' => ($leave->employee ? $leave->employee->name : '-') ,
                        'start' => $leave->start_date,
                        'end' => date('Y-m-d', strtotime($leave->end_date . ' +1 day')),
                        'backgroundColor' => $color,
                        'borderColor' => $color
                    ];
                });

            return response()->json($leaves);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getLeaveDetails($id)
    {
        $leave = Leave::with('employee')->findOrFail($id);
        
        $totalDays = 0;
        if ($leave->leave_type == 1) {
            $start = \Carbon\Carbon::parse($leave->start_date);
            $end = \Carbon\Carbon::parse($leave->end_date);
            $totalDays = $start->diffInDays($end) + 1;
        }

        return view('leave-details', compact('leave', 'totalDays'))->render();
    }
}

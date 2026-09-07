<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\User;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\LeaveStatusMail;
use Yajra\DataTables\Facades\DataTables;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         if (auth()->user()->can('leave-manage')) {
            if(Auth::user()->role == 'Admin')
            {
                if ($request->ajax()) {
                    $query = Leave::with(['employee'])->orderBy('created_at', 'desc');
                    return DataTables::of($query)
                        ->addIndexColumn()
                        
                        ->addColumn('employee', function ($leave) {
                                return $leave->employee ? $leave->employee->name : '-';
                        })
                        ->filterColumn('employee', function ($query, $keyword) {
                            $query->whereHas('employee', function ($q) use ($keyword) {
                                    $q->where('name', 'like', "%{$keyword}%");
                            });
                        })
                        ->editColumn('created_at', function ($leave) {
                                return $leave->created_at ? with(new \Carbon\Carbon($leave->created_at))->format('d-m-Y') : '';
                        })
                        ->addColumn('status', function ($leave) {
                            $status = '';
                            if ($leave->status == 'Pending') {
                                $status = '<span class="badge bg-warning text-dark">Pending</span>';
                            } elseif ($leave->status == 'Approve') {
                                $status = '<span class="badge bg-success">Approved</span>';
                            } elseif ($leave->status == 'Reject') {
                                $status = '<span class="badge bg-danger">Rejected</span>';
                            }
                            return $status;
                        })
                        ->filterColumn('status', function ($query, $keyword) {
                                $query->where('status', 'like', "%{$keyword}%");
                        })
                        ->addColumn('reason', function ($leave) {
                            return '<div style="max-width: 300; white-space: normal; word-wrap: break-word;">' . 
                                (strlen($leave->reason) > 100 ? substr($leave->reason, 0, 100) . '...' : $leave->reason) . 
                                '</div>';
                        })
                        ->addColumn('total_days', function ($leave) {
                            if (!$leave->start_date || !$leave->end_date) {
                                return 0;
                            }

                            $start = \Carbon\Carbon::parse($leave->start_date);
                            $end   = \Carbon\Carbon::parse($leave->end_date);

                            // Full day leave
                            if ($leave->leave_type == 1) {
                                $days = $start->diffInDays($end) + 1;
                                return $days . ' ' . ($days > 1 ? 'Days' : 'Day');
                            }
                            // hours leave
                            if ($leave->leave_type == 2 && $leave->hours) {
                                return $leave->hours . ' hrs';
                            }

                            return 0;
                        })
                      ->addColumn('actions', function ($leave) {
                        $buttons = '';
                        if (auth()->user()->can('leave-status-update')) {
                            $status = route('leave.Status', $leave->id);
                            $buttons .= '
                                    <a href="#" class="btn tbl-btn action-btn" 
                                    data-ajax-popup="true" data-size="md"
                                    data-title="Manage Leave" data-url="'.$status.'"
                                    data-bs-toggle="tooltip" data-bs-original-title="Leave Action">
                                        <i class="fas fa-caret-right"></i>
                                    </a>
                                ';
                        }
                        if ($leave->status === 'Pending') {
                            if (auth()->user()->can('leave-edit')) {
                                $editUrl = route('leave.edit', $leave->id);
                                $buttons .= '
                                        <a href="#" class="btn tbl-btn action-btn" 
                                        data-ajax-popup="true" data-size="md"
                                        data-title="Edit Leave" data-url="'.$editUrl.'"
                                        data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    ';
                            }
                            if (auth()->user()->can('leave-delete')) {
                                $deleteUrl = route('leave.destroy', $leave->id);
                                $buttons .= '
                                    <button type="button" class="btn tbl-btn action-btn delete-btn"
                                            data-url="'.$deleteUrl.'"
                                            data-bs-toggle="tooltip" title="Delete">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    ';
                            }   
                           
                        }
                        return $buttons;
                    })
                    ->rawColumns(['employee','created_at','status','reason','total_days','actions'])
                    ->make(true);
                }
                return view('user.leave');
            }else
            {
                if(Auth::user()->role == 'Employee')
                {
                    if ($request->ajax()) {
                    $query = Leave::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc');
                    return DataTables::of($query)
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($leave) {
                                return $leave->created_at ? with(new \Carbon\Carbon($leave->created_at))->format('d-m-Y') : '';
                        })
                        ->addColumn('status', function ($leave) {
                            $status = '';
                            if ($leave->status == 'Pending') {
                                $status = '<span class="badge bg-warning text-dark">Pending</span>';
                            } elseif ($leave->status == 'Approve') {
                                $status = '<span class="badge bg-success">Approved</span>';
                            } elseif ($leave->status == 'Reject') {
                                $status = '<span class="badge bg-danger">Rejected</span>';
                            }
                            return $status;
                        })
                        ->filterColumn('status', function ($query, $keyword) {
                            $query->where('status', 'like', "%{$keyword}%");
                        })
                        ->addColumn('reason', function ($leave) {
                            return '<div style="max-width: 300; white-space: normal; word-wrap: break-word;">' . 
                                (strlen($leave->reason) > 100 ? substr($leave->reason, 0, 100) . '...' : $leave->reason) . 
                                '</div>';
                        })
                        ->addColumn('total_days', function ($leave) {
                            if (!$leave->start_date || !$leave->end_date) {
                                return 0;
                            }

                            $start = \Carbon\Carbon::parse($leave->start_date);
                            $end   = \Carbon\Carbon::parse($leave->end_date);

                            // Full day leave
                            if ($leave->leave_type == 1) {
                                $days = $start->diffInDays($end) + 1;
                                return $days . ' ' . ($days > 1 ? 'Days' : 'Day');
                            }
                            // hours leave
                            if ($leave->leave_type == 2 && $leave->hours) {
                                return $leave->hours . ' hrs';
                            }

                            return 0;
                        })
                        ->rawColumns(['created_at','status','reason','total_days'])
                        ->make(true);   
                }
                    return view('leave.index');
                }
                return redirect()->back()->with('error', 'Permission Denied!');
            }
        }else{
             return redirect()->back()->with('error', 'Permission Denied!');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         if (auth()->user()->can('leave-create')) {
            $employees = null ;
            if(Auth::user()->role == 'Admin')
            {
                $employees = Employee::where('status', '1')->where('created_by',Auth::user()->id)->get();
            }
            return view('leave.create', compact('employees'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('leave-create')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        $rules = [
            'user_id'      => 'required|exists:employees,user_id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'leave_type' => 'required|in:1,2',
            'reason'     => 'required|string|max:500',
            'status'     => 'required|in:Pending,Approve,Reject',
        ];

        if ($request->leave_type == 2) {
            $rules['hours'] = 'required|numeric|min:0.5';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }

        if (auth()->user()->role !== 'Admin') {
            $request->merge([
                'user_id' => auth()->user()->id,
                'status' => 'Pending'
            ]);
        }

        Leave::create([
            'user_id'     => $request->user_id,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'leave_type' => $request->leave_type,
            'hours'      => $request->leave_type == 2 ? $request->hours : 0.0,
            'reason'     => $request->reason,
            'status'     => $request->status,
        ]);

        // Create notification for admin when employee applies for leave
        if (auth()->user()->role === 'Employee') {
            $employee = Employee::where('user_id', $request->user_id)->first();
            if ($employee && $employee->created_by) {
                $leaveType = $request->leave_type == 1 ? 'Full Day' : 'Hours';
                $duration = $request->leave_type == 1 ? 
                    (\Carbon\Carbon::parse($request->start_date)->diffInDays(\Carbon\Carbon::parse($request->end_date)) + 1) . ' day(s)' :
                    $request->hours . ' hours';
                
                Notification::create([
                    'user_id' => $employee->created_by,
                    'title' => 'New Leave Application',
                    'message' => auth()->user()->name . ' has applied for ' . $leaveType . ' leave (' . $duration . ') from ' . $request->start_date . ' to ' . $request->end_date,
                    'type' => 'info'
                ]);
            }
        }

        return redirect()->route('leave.index')->with('success', 'Leave applied successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(leave $leave)
    {
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (auth()->user()->can('leave-edit')) {
            $leave = Leave::findOrFail($id);
            $employees = null ;
            if(Auth::user()->role == 'Admin') {
                $employees = Employee::where('status', '1')->where('created_by',Auth::user()->id)->get();
            } 
            return view('leave.edit', compact('leave', 'employees'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('leave-edit')) {
            return redirect()->back()->with('error', 'Permission Denied!');
        }

        $rules = [
            'user_id'      => 'required|exists:employees,user_id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'leave_type' => 'required|in:1,2',
            'reason'     => 'required|string|max:500',
            'status'     => 'required|in:Pending,Approve,Reject',
        ];

        if ($request->leave_type == 2) {
            $rules['hours'] = 'required|numeric|min:0.5';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }

        $leave = Leave::findOrFail($id);
        
        if (auth()->user()->role !== 'Admin') {
            $request->merge([
                'user_id' => $leave->user_id,
                'status' => $leave->status
            ]);
        }

        $leave->update([
            'user_id'     => $request->user_id,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'leave_type' => $request->leave_type,
            'hours'      => $request->leave_type == 2 ? $request->hours : 0.0,
            'reason'     => $request->reason,
            'status'     => $request->status,
        ]);

        return redirect()->route('leave.index')->with('success', 'Leave updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (auth()->user()->can('leave-delete')) {
            $leave = Leave::findOrFail($id);
            $leave->delete();
            return redirect()->route('leave.index')->with('success', 'Leave deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'Permission Denied!');
        }
    }
    
    public function leaveStatus($id)
    {
        $leave = Leave::with('employee')->findOrFail($id);
        return view('leave.manage-status', compact('leave'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'leave_id' => 'required|exists:leaves,id',
            'status'   => 'required|in:Approve,Reject',
        ]);

        $leave = Leave::findOrFail($request->leave_id);
        if (!$leave) {
            return response()->json(['error' => true, 'message' => 'Leave not found.']);
        }
        
        $oldStatus = $leave->status;
        $leave->status = $request->status;
        $leave->save();

        // Create notification for employee
        if ($oldStatus !== $request->status) {
            $title = 'Leave Request ' . ($request->status === 'Approve' ? 'Approved' : 'Rejected');
            $message = 'Your leave request from ' . $leave->start_date . ' to ' . $leave->end_date . ' has been ' . strtolower($request->status) . 'd.';
            
            Notification::create([
                'user_id' => $leave->user_id,
                'title' => $title,
                'message' => $message,
                'type' => $request->status === 'Approve' ? 'success' : 'warning'
            ]);

            // Email the employee about the decision (never break the flow on mail failure).
            try {
                $leave->loadMissing('employee');
                $email = $leave->employee->email ?? null;

                if ($email) {
                    Mail::to($email)->send(new LeaveStatusMail($leave));
                }
            } catch (\Throwable $e) {
                Log::error('Leave status email failed for leave ' . $leave->id . ': ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Leave status updated successfully',
        ]);
    }
    
}

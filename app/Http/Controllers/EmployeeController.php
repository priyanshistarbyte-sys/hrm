<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
          if (auth()->user()->can('employee-manage')) {
            if(Auth::user()->role == 'Admin')
            {
                if ($request->ajax()) {
                    $query = Employee::where('created_by', '=', Auth::user()->id)->orderBy('id', 'desc');
                    return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('password', function ($employee) {
                        return '<span class="password-display" data-password="'.$employee->password.'">
                                    <span class="password-mask">••••••••</span>
                                    <span class="password-text" style="display:none;">'.$employee->password.'</span>
                                </span>
                                <a href="#" class="btn btn-sm ms-2 toggle-password">
                                    <i class="fa fa-eye"></i>
                                </a>';
                    })
                   ->addColumn('bank_details', function ($employee) {
                        
                        if (!empty($employee->bank_details)) {
                            $url = route('employee.bank-details', $employee->id);

                            return '
                                <a href="javascript:void(0)"
                                class="btn tbl-btn action-btn"
                                data-url="'.$url.'"
                                data-ajax-popup="true"
                                data-size="md"
                                data-title="Bank Details"
                                data-bs-toggle="tooltip"
                                data-bs-original-title="View Bank Details">
                                    <i class="fa fa-university"></i>
                                </a>
                            ';
                        }
                    })
                    
                    ->addColumn('status', function ($employee) {
                      $checked = $employee->status == 1 ? 'checked' : '';
                        return '
                            <label class = "custom-switch">
                            <input type  = "checkbox" class = "status-toggle" data-id = "'.$employee->id.'" '.$checked.'>
                            <span  class = "switch-slider"></span>
                            </label>';
                    })
                    ->addColumn('actions', function ($employee) {
                        $buttons = '';
                        if (auth()->user()->can('employee-edit')) {
                            $editUrl = route('employee.edit', $employee->id);
                            $buttons .= '
                                    <a href="#" class="btn tbl-btn action-btn" 
                                    data-ajax-popup="true" data-size="md"
                                    data-title="Edit Employee" data-url="'.$editUrl.'"
                                    data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                ';
                        }
                        if (auth()->user()->can('employee-delete')) {
                            $deleteUrl = route('employee.destroy', $employee->id);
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
                    ->rawColumns(['password','bank_details','status','actions'])
                    ->make(true);
                }
                return view('employee.index');
            }else
            {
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
        if (auth()->user()->can('employee-create')) {
            return view('employee.create');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->can('employee-create')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $user           = new User;
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->password = $request->password;
            $user->role     = 'Employee';
            $user->created_by = Auth::user()->id;
            $user->save();

            $user->assignRole('Employee');

            $employee               = new Employee;
            $employee->user_id      = $user->id;
            $employee->name         = $request->name;
            $employee->email        = $request->email;
            $employee->password     = $request->password;
            $employee->bank_details = $request->bank_details ?? null;  
            $employee->salary       = $request->salary ?? null;  
            $employee->status       = $request->status ? 1 : 0;
            $employee->created_by   = Auth::user()->id;
            $employee->save();

            return redirect()->route('employee.index')->with('success', 'Employee created successfully');
        } else {
            return redirect()->route('employee.index')->with('error', 'Permission Denied !');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        if (auth()->user()->can('employee-edit')) {
            return view('employee.edit', compact('employee'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        if (auth()->user()->can('employee-edit')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,'.$employee->user_id,
            ]);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            // Update user record
            $user           = User::find($employee->user_id);
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->save();

            // Update employee record
            $employee->name         = $request->name;
            $employee->email        = $request->email;
            $employee->bank_details = $request->bank_details ?? null;
            $employee->salary       = $request->salary ?? null;
            $employee->status       = $request->status ? 1 : 0;
            $employee->save();

            return redirect()->route('employee.index')->with('success', 'Employee updated successfully');
        } else {
            return redirect()->route('employee.index')->with('error', 'Permission Denied !');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        if (auth()->user()->can('employee-delete')) {
            // Delete the associated user
            $user = User::find($employee->user_id);
            if ($user) {
                $user->delete();
            }
            // Delete the employee
            $employee->delete();
            
            return redirect()->route('employee.index')->with('success', 'Employee deleted successfully');
        } else {
            return redirect()->route('employee.index')->with('error', 'Permission Denied !');
        }
    }

    public function updateStatus(Request $request)
    {
        $employee = Employee::find($request->id);
        if (!$employee) {
            return response()->json(['error' => true, 'message' => 'Employee not found.']);
        }
        $employee->status = $request->status;
        $employee->save();
        return response()->json(['success' => true, 'message' => 'Employee updated successfully.']);
    }

    public function bankDetails($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee.bank-details', compact('employee'));
    }
}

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

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->user()->can('user-manage')) {
            if(Auth::user()->role == 'Admin')
            {
                if ($request->ajax()) {
                    $query = User::where('created_by', '=', Auth::user()->id)->orderBy('id', 'desc');
                    return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('password', function ($user) {
                        return '<span class="password-display" data-password="'.$user->password.'">
                                    <span class="password-mask">••••••••</span>
                                    <span class="password-text" style="display:none;">'.$user->password.'</span>
                                </span>
                                <a href="#" class="btn btn-sm ms-2 toggle-password">
                                    <i class="fa fa-eye"></i>
                                </a>';
                    })
                    ->editColumn('role', function ($user) {
                        if (isset($user->role)) {
                            $badgeClass = $user->role === 'Employee' ? 'bg-success' : 'bg-danger';
                            return "<span class='badge {$badgeClass} text-light'>{$user->role}</span>";
                        }
                        return '';
                    })
                    ->addColumn('actions', function ($user) {
                        $buttons = '';
                        if (auth()->user()->can('user-reset-password')) {
                            $reset = route('user.changePassword', $user->id);
                            $buttons .= '
                                    <a href="#" class="btn tbl-btn action-btn" 
                                    data-ajax-popup="true" data-size="md"
                                    data-title="New Password" data-url="'.$reset.'"
                                    data-bs-toggle="tooltip" data-bs-original-title="Password Reset">
                                        <i class="fas fa-key"></i>
                                    </a>
                                ';

                        }

                        if (auth()->user()->can('user-edit')) {
                            $editUrl = route('user.edit', $user->id);
                            $buttons .= '
                                    <a href="#" class="btn tbl-btn action-btn" 
                                    data-ajax-popup="true" data-size="md"
                                    data-title="Edit User" data-url="'.$editUrl.'"
                                    data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                ';
                        }
                        if (auth()->user()->can('user-delete')) {
                            $deleteUrl = route('user.destroy', $user->id);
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
                    ->rawColumns(['password','role','actions'])
                    ->make(true);
                }
                return view('user.index');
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
        if (auth()->user()->can('user-create')) {
            $roles = Role::pluck('name', 'name')->all();
            return view('user.create', compact('roles'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         if (auth()->user()->can('user-create')) {

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6',
                'role' => 'required|min:1',
            ]);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = $request->password;
            $user->role = $request->role;
            $user->created_by = Auth::user()->id;
            $user->save();

            $user->assignRole($request->input('role'));

            // Create employee record if role is Employee
            if ($request->role === 'Employee') {
                Employee::create([
                    'user_id' => $user->id,
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $request->password,
                    'created_by' => Auth::user()->id
                ]);
            }

            return redirect()->route('user.index')->with('success', 'User created successfully');
        } else {
            return redirect()->route('user.index')->with('error', 'Permission Denied !');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('user-edit')) {
            $user = User::find($id);
            $roles = Role::pluck('name', 'name')->all();
            return view('user.edit', compact('user', 'roles'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (auth()->user()->can('user-edit')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,'.$id,
                'role' => 'required|min:1',
            ]);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $user = User::find($id);
            $oldRole = $user->role;
            
            $user->name = $request->name;
            $user->email = $request->email;
            if ($request->filled('password')) {
                $user->password = $request->password;
            }
            $user->role = $request->role;
            $user->save();

            $user->syncRoles([$request->role]);

            // Handle employee record based on role changes
            if ($request->role === 'Employee') {
                $employee = Employee::where('user_id', $user->id)->first();
                $employeeData = [
                    'name' => $request->name,
                    'email' => $request->email,
                ];
                
                if ($request->filled('password')) {
                    $employeeData['password'] = $request->password;
                }
                else{
                    $employeeData['password'] = $user->password;
                }
                
                if ($employee) {
                    $employee->update($employeeData);
                } else {
                    Employee::create(array_merge($employeeData, [
                        'user_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]));
                }
            } elseif ($oldRole === 'Employee' && $request->role !== 'Employee') {
                Employee::where('user_id', $user->id)->delete();
            }

            return redirect()->route('user.index')->with('success', 'User updated successfully');
        } else {
            return redirect()->route('user.index')->with('error', 'Permission Denied !');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (auth()->user()->can('user-delete')) {
            $user = User::find($id);
            
            if ($user) {
                // Delete employee record if user role is Employee
                if ($user->role === 'Employee') {
                    Employee::where('user_id', $user->id)->delete();
                }
                
                $user->delete();
                return redirect()->route('user.index')->with('success', 'User deleted successfully');
            }
            
            return redirect()->route('user.index')->with('error', 'User not found');
        } else {
            return redirect()->route('user.index')->with('error', 'Permission Denied !');
        }
    }

    public function changePassword($id)
    {
        $user = User::findOrFail($id);
        return view('user.change-password', compact('user'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);
        // Update new password
        $user->password = $request->new_password;
        $user->save();

        // Update employee password if user role is Employee
        if ($user->role === 'Employee') {
            Employee::where('user_id', $user->id)->update([
                'password' => $request->new_password
            ]);
        }

        return redirect()->back()->with('success', 'Password updated successfully!');
    }
}

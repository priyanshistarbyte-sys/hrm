<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class HolidayController extends Controller
{
    /**
     * Only admins manage holidays.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()->role === 'Admin', 403);
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        if ($request->ajax()) {
            $query = Holiday::orderBy('start_date', 'desc');

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('start_date', fn ($holiday) => Carbon::parse($holiday->start_date)->format('d M Y'))
                ->editColumn('end_date', fn ($holiday) => Carbon::parse($holiday->end_date)->format('d M Y'))
                ->addColumn('days', function ($holiday) {
                    return Carbon::parse($holiday->start_date)->diffInDays(Carbon::parse($holiday->end_date)) + 1;
                })
                ->filterColumn('name', function ($query, $keyword) {
                    $query->where('name', 'like', "%{$keyword}%");
                })
                ->addColumn('actions', function ($holiday) {
                    $editUrl   = route('holiday.edit', $holiday->id);
                    $deleteUrl = route('holiday.destroy', $holiday->id);

                    return '
                        <a href="' . $editUrl . '" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-pen"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-holiday" data-url="' . $deleteUrl . '" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    ';
                })
                  ->addColumn('actions', function ($holiday) {
                        $buttons = '';
                        if (auth()->user()->can('employee-edit')) {
                            $editUrl   = route('holiday.edit', $holiday->id);
                            $buttons .= '
                                   
                                    <a href="' . $editUrl . '" class="btn tbl-btn action-btn" title="Edit"><i class="fas fa-pen"></i></a>
                                ';
                        }
                        if (auth()->user()->can('employee-delete')) {
                            $deleteUrl = route('holiday.destroy', $holiday->id);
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
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('holiday.index');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'name'       => ['required', 'string', 'max:255'],
        ]);

        Holiday::create([
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'name'       => $request->name,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('holiday.index')->with('success', 'Holiday added successfully.');
    }

    public function edit(Holiday $holiday)
    {
        $this->authorizeAdmin();

        return view('holiday.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $this->authorizeAdmin();

        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'name'       => ['required', 'string', 'max:255'],
        ]);

        $holiday->update([
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'name'       => $request->name,
        ]);

        return redirect()->route('holiday.index')->with('success', 'Holiday updated successfully.');
    }

    public function destroy(Holiday $holiday)
    {
        $this->authorizeAdmin();

        $holiday->delete();

        return redirect()->route('holiday.index')->with('success', 'Holiday deleted successfully.');
    }
}

@extends('layouts.main')
@section('page-title', 'Attendance')

@section('content')
<div class="container-fluid">
    @if(auth()->user()->role === 'Employee')
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Today's Attendance</span>
                <span class="badge {{ $today?->clock_out ? 'bg-success' : ($today?->clock_in ? 'bg-warning text-dark' : 'bg-secondary') }}">
                    {{ $today?->clock_out ? 'Completed' : ($today?->clock_in ? 'Working' : 'Not started') }}
                </span>
            </div>
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="mb-1">{{ now()->format('l, d M Y') }}</h5>
                    <div class="text-muted">
                        In: {{ $today?->clock_in?->format('h:i A') ?? '--' }}
                        <span class="mx-2">|</span>
                        Out: {{ $today?->clock_out?->format('h:i A') ?? '--' }}
                    </div>
                </div>
                <div class="d-flex gap-2">
                    @if(!$today?->clock_in)
                        <form method="POST" action="{{ route('attendance.clockIn') }}">
                            @csrf
                            <button class="btn btn-success"><i class="fas fa-play me-1"></i> Clock In</button>
                        </form>
                    @elseif(!$today?->clock_out)
                        <form method="POST" action="{{ route('attendance.clockOut') }}">
                            @csrf
                            <button class="btn btn-danger"><i class="fas fa-stop me-1"></i> Clock Out</button>
                        </form>
                    @else
                        <span class="text-success fw-semibold align-self-center"><i class="fas fa-check-circle me-1"></i> Day complete</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">My Attendance History</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Clock In</th><th>Clock Out</th><th>Counted Time</th><th>Status</th><th>Notes</th></tr></thead>
                    <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                            <td>{{ $attendance->clock_in?->format('h:i A') ?? '--' }}</td>
                            <td>{{ $attendance->clock_out?->format('h:i A') ?? '--' }}</td>
                            <td>{{ $attendance->clock_out ? $attendance->worked_hours . ' hrs' : '--' }}@if($attendance->late_minutes)<small class="d-block text-danger">{{ $attendance->late_minutes }} min late</small>@endif</td>
                            <td><span class="badge bg-{{ $attendance->status === 'Present' ? 'success' : 'secondary' }}">{{ $attendance->status }}</span></td>
                            <td>{{ $attendance->notes ?: '--' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No attendance records yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $attendances->links() }}</div>
            </div>
        </div>
    @else
        <div class="card mb-3">
            <div class="card-header">Attendance Filters</div>
            <div class="card-body">
                <form class="row g-3 align-items-end">
                    <div class="col-md-3"><label class="form-label">Date</label><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Employee</label><select name="employee_id" class="form-select"><option value="">All Employees</option>@foreach($employees as $employee)<option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>{{ $employee->name }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All Statuses</option>@foreach(['Present', 'Absent', 'Half Day', 'On Leave'] as $status)<option @selected(request('status') === $status)>{{ $status }}</option>@endforeach</select></div>
                    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button><a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">Reset</a></div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Employee Attendance</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light"><tr><th>Employee</th><th>Date</th><th>Clock In</th><th>Clock Out</th><th>Counted Time</th><th>Status</th><th>Admin Correction</th></tr></thead>
                    <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->employee->name }}</td><td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                            <td>{{ $attendance->clock_in?->format('h:i A') ?? '--' }}</td><td>{{ $attendance->clock_out?->format('h:i A') ?? '--' }}</td>
                            <td>{{ $attendance->clock_out ? $attendance->worked_hours . ' hrs' : '--' }}@if($attendance->late_minutes)<small class="d-block text-danger">{{ $attendance->late_minutes }} min late</small>@endif</td>
                            <td>{{ $attendance->status }}</td>
                            <td>
                                <form method="POST" action="{{ route('attendance.update', $attendance) }}" class="row g-1">
                                    @csrf @method('PUT')
                                    <div class="col-auto"><input type="datetime-local" name="clock_in" value="{{ $attendance->clock_in?->format('Y-m-d\\TH:i') }}" class="form-control form-control-sm"></div>
                                    <div class="col-auto"><input type="datetime-local" name="clock_out" value="{{ $attendance->clock_out?->format('Y-m-d\\TH:i') }}" class="form-control form-control-sm"></div>
                                    <div class="col-auto"><select name="status" class="form-select form-select-sm">@foreach(['Present', 'Absent', 'Half Day', 'On Leave'] as $status)<option @selected($attendance->status === $status)>{{ $status }}</option>@endforeach</select></div>
                                    <div class="col-auto"><button class="btn btn-sm btn-outline-primary" title="Save correction"><i class="fas fa-save"></i></button></div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No attendance records found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $attendances->links() }}</div>
            </div>
        </div>
    @endif
</div>
@endsection
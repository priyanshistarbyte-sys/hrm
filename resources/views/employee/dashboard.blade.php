@extends('layouts.main')
@section('page-title', '')
@section('content')

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Monthly Salary</h6>
                    <h4>₹ {{ number_format($currentPayslip->monthly_salary ?? 0, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Deduction</h6>
                    <h4 class="text-danger">₹ {{ number_format($currentPayslip->deduction_amount ?? 0, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Net Salary</h6>
                    <h4 class="text-success">₹ {{ number_format($currentPayslip->net_salary ?? 0, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Current Month Leave</h6>
                    <h4 class="text-warning">{{ $currentMonthLeaves }}</h4>
                </div>
            </div>
        </div>


       
    </div>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Today's Attendance</span>
            <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-primary">View history</a>
        </div>
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div><strong>{{ now()->format('l, d M Y') }}</strong><br><span class="text-muted">In: {{ $todayAttendance?->clock_in?->format('h:i A') ?? '--' }} | Out: {{ $todayAttendance?->clock_out?->format('h:i A') ?? '--' }}</span>@if($todayAttendance?->clock_out)<br><span class="text-muted">Counted: {{ $todayAttendance->worked_hours }} hrs</span>@if($todayAttendance->late_minutes)<span class="text-danger"> ({{ $todayAttendance->late_minutes }} min late)</span>@endif @endif</div>
            @if(!$todayAttendance?->clock_in)
                <form method="POST" action="{{ route('attendance.clockIn') }}">@csrf<button class="btn btn-success"><i class="fas fa-play me-1"></i> Clock In</button></form>
            @elseif(!$todayAttendance?->clock_out)
                <form method="POST" action="{{ route('attendance.clockOut') }}">@csrf<button class="btn btn-danger"><i class="fas fa-stop me-1"></i> Clock Out</button></form>
            @else
                <span class="text-success fw-semibold"><i class="fas fa-check-circle me-1"></i> Day complete</span>
            @endif
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header">Salary Trend</div>
        <div class="card-body">
            <div id="employeeSalaryChart"></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">My Payslips</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Salary</th>
                        <th>Deduction</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payslips as $p)
                        <tr>
                            <td>{{ $p->month }}</td>
                            <td>₹ {{ number_format($p->monthly_salary, 2) }}</td>
                            <td>₹ {{ number_format($p->deduction_amount, 2) }}</td>
                            <td>₹ {{ number_format($p->net_salary, 2) }}</td>
                            <td>
                                @if($p->status == 'Paid')
                                 <span class="badge bg-secondary">{{ $p->status }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('payslips.show', $p->id) }}" class="btn btn-sm ms-2">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
@push('scripts')
    <script src="{{ asset('assets/js/apexcharts.js') }}"></script>
    <script>
        const months = @json($payslips->pluck('month'));
        const salary = @json($payslips->pluck('monthly_salary'));
        const deduction = @json($payslips->pluck('deduction_amount'));
        const net = @json($payslips->pluck('net_salary'));

        new ApexCharts(document.querySelector("#employeeSalaryChart"), {
            chart: {
                type: 'bar',
                height: 300
            },
            series: [
                {
                    name: 'Deduction',
                    data: deduction
                },
                {
                    name: 'Net Salary',
                    data: net
                }
            ],
            xaxis: {
                categories: months
            },
            yaxis: {
                labels: {
                    formatter: val => '₹ ' + val.toLocaleString()
                }
            }
        }).render();
    </script>
@endpush

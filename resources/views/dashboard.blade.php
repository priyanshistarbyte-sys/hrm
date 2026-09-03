@extends('layouts.main')
@section('page-title', '')

@section('content')

<div class="container-fluid">

    <div class="row g-3 mb-3">
        @foreach(['Present' => 'success', 'Absent' => 'danger', 'Half Day' => 'warning', 'On Leave' => 'info'] as $status => $color)
            <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted">Today {{ $status }}</div><h3 class="mb-0 text-{{ $color }}">{{ $todayAttendance[$status] ?? 0 }}</h3></div></div></div>
        @endforeach
    </div>

    {{-- FILTER SECTION --}}
    <div class="card mb-3">
        <div class="card-header d-flex align-items-center">
            <h5 class="mb-0">Payroll Filters</h5>
        </div>

        <div class="card-body">
            <form id="payslip_filter">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Month</label>
                        <input type="month" name="month" class="form-control" id="month">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" id="employee_id" class="form-select">
                            <option value="">All Employees</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="Generated">Generated</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" id="filter-btn" class="btn btn-primary">
                        <i class="ti ti-search"></i> Apply
                    </button>
                    <button type="button" id="reset-btn" class="btn btn-outline-danger">
                        <i class="ti ti-refresh"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- CALENDAR + TABLE --}}
    <div class="row g-3">

        {{-- LEAVE CALENDAR --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Employee Leave Calendar</h5>
                </div>
                <div class="card-body">
                    <div id="calendar" style="min-height: 450px;"></div>
                </div>
            </div>
        </div>

        {{-- PAYROLL TABLE --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Payroll Records</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle" id="payroll-table">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Employee</th>
                                    <th>Month</th>
                                    <th>Monthly Salary</th>
                                    <th>Deduction</th>
                                    <th>Net Salary</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- PAYROLL CHART --}}
    <div class="card mt-3">
        <div class="card-header">
            <h5 class="mb-0">Payroll Overview</h5>
        </div>
        <div class="card-body">
            <div id="payrollChart" style="height: 360px;"></div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
<style>
    .card {
    border-radius: 10px;
}

.card-header {
    background: #f8f9fa;
    font-weight: 600;
}

#calendar {
    font-size: 14px;
}
</style>
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/js/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/js/apexcharts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script>
        let payrollChart;

        function loadPayrollChart() {
            $.ajax({
                url: "{{ route('dashboard.payroll.chart') }}",
                data: {
                    month: $('#month').val(),
                    employee_id: $('#employee_id').val(),
                    status: $('#status').val(),
                },
                success: function(res) {

                    let options = {
                        chart: {
                            type: 'bar',
                            height: 350,
                            toolbar: {
                                show: false
                            }
                        },

                        series: [{
                                name: 'Monthly Salary',
                                data: res.monthly_salary
                            },
                            {
                                name: 'Deduction',
                                data: res.deduction
                            },
                            {
                                name: 'Net Salary',
                                data: res.net_salary
                            }
                        ],

                        xaxis: {
                            categories: res.labels
                        },

                        yaxis: {
                            labels: {
                                formatter: function(value) {
                                    return '₹ ' + value.toLocaleString();
                                }
                            }
                        },

                        tooltip: {
                            y: {
                                formatter: function(value) {
                                    return '₹ ' + value.toLocaleString();
                                }
                            }
                        },

                        colors: ['#4CAF50', '#FF5252', '#2196F3'],

                        dataLabels: {
                            enabled: false
                        },

                        legend: {
                            position: 'top'
                        }
                    };

                    if (payrollChart) {
                        payrollChart.destroy();
                    }

                    payrollChart = new ApexCharts(
                        document.querySelector("#payrollChart"),
                        options
                    );

                    payrollChart.render();
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            var table = $('#payroll-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('dashboard') }}',
                    data: function(d) {
                        d.month = $('input[name=month]').val();
                        d.employee_id = $('select[name=employee_id]').val();
                        d.status = $('select[name=status]').val();
                    }
                },

                lengthMenu: [
                    [10, 25, 50, 100, 500, 1000],
                    [10, 25, 50, 100, 500, 1000]
                ],

                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'employee'
                    },
                    {
                        data: 'month'
                    },
                    {
                        data: 'monthly_salary'
                    },
                    {
                        data: 'deduction'
                    },
                    {
                        data: 'net_salary'
                    },
                    {
                        data: 'status'
                    }
                ]
            });

            $('#filter-btn').click(function() {
                table.ajax.reload();
                loadPayrollChart();
            });

            $('#reset-btn').click(function() {
                $('#month').val('');
                $('#employee_id').val('');
                $('#status').val('');
                table.ajax.reload();
                loadPayrollChart();
            });
            
            loadPayrollChart();
            initializeCalendar();
        });

        function initializeCalendar() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek'
                },
                events: '{{ route("dashboard.leaves") }}',
                eventClick: function(info) {
                    showLeaveDetails(info.event.id);
                },
                height: 'auto'
            });
            calendar.render();
        }

        function showLeaveDetails(leaveId) {
            // Use the common modal system
            $('#commonModal .modal-dialog').removeClass().addClass('modal-dialog modal-lg');
            $('#exampleModalLongTitle').text('Leave Details');
            
            $.ajax({
                url: '{{ route("dashboard.leave.details", ":id") }}'.replace(':id', leaveId),
                method: 'GET',
                success: function(response) {
                    $('#commonModal .body').html(response);
                    $('#commonModal').modal('show');
                },
                error: function() {
                    alert('Error loading leave details');
                }
            });
        }
    </script>
@endpush

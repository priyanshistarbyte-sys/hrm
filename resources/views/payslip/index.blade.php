@extends('layouts.main')

@section('page-title', '')

@section('content')
<div class="container-fluid">

    {{-- Generate / Preview --}}
    <div class="card">
        <div class="card-header">
            <h5>Generate Monthly Payslips</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('payslips.preview') }}" method="POST">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Select Month</label>
                        <input type="month" name="month" class="form-control"
                            value="{{ $month ?? '' }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Select Employee <small class="text-muted">(optional)</small></label>
                        <select name="employee_id" class="form-control">
                            <option value="">All Employees</option>
                            @foreach(($employees ?? []) as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ (isset($employeeId) && $employeeId == $employee->id) ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-primary">
                            <i class="fas fa-eye"></i> Preview Payslips
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Preview Table --}}
    @if(isset($previewData) && count($previewData))
    <div class="card mt-3">
        <div class="card-header">
            <h5>Payslip Preview – {{ $month }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('payslips.store') }}" method="POST">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Monthly Salary</th>
                                <th>Working Days</th>
                                <th>Total Hours</th>
                                <th>Per Hour</th>
                                <th>Holidays</th>
                                <th>Leave Days</th>
                                <th>Leave Hours</th>
                                <th>Deduction</th>
                                <th>Net Salary</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($previewData as $i => $row)
                            <tr>
                                <input type="hidden" name="rows[{{ $i }}][employee_id]" value="{{ $row['employee_id'] }}">
                                <input type="hidden" name="rows[{{ $i }}][per_hour_salary]" value="{{ $row['per_hour_salary'] }}">
                                <input type="hidden" name="rows[{{ $i }}][per_day_salary]" value="{{ $row['per_day_salary'] }}">

                                <td>{{ $row['name'] }}</td>

                                <td><input class="form-control salary-input" data-field="monthly_salary" name="rows[{{ $i }}][monthly_salary]" value="{{ $row['monthly_salary'] }}"></td>
                                <td><input class="form-control salary-input" data-field="working_days" name="rows[{{ $i }}][working_days]" value="{{ $row['working_days'] }}"></td>
                                <td><input class="form-control" data-field="total_hours" value="{{ $row['total_hours'] }}" readonly></td>
                                <td><input class="form-control" data-field="per_hour_salary" value="{{ $row['per_hour_salary'] }}" readonly></td>
                                <td><input class="form-control salary-input" name="rows[{{ $i }}][holidays]" value="{{ $row['holidays'] }}"></td>
                                <td><input class="form-control salary-input" data-field="leave_days" name="rows[{{ $i }}][leave_days]" value="{{ $row['leave_days'] }}"></td>
                                <td><input class="form-control salary-input" data-field="leave_hours" name="rows[{{ $i }}][leave_hours]" value="{{ $row['leave_hours'] }}"></td>
                                <td><input class="form-control" name="rows[{{ $i }}][deduction]" value="{{ $row['deduction'] }}" readonly></td>
                                <td><input class="form-control" name="rows[{{ $i }}][net_salary]" value="{{ $row['net_salary'] }}" readonly></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <button class="btn btn-success mt-3">
                    <i class="fas fa-save"></i> Generate Payslips
                </button>
            </form>

            <form action="{{ route('payslips.clearPreview') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success mt-3">
                    <i class="fas fa-times"></i> Clear Preview
                </button>
            </form>
        </div>
    </div>
    @endif
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Payslip List</h3>
        </div>
        <div class="card-body">
                <div class="table-container">
                    <table class="table table-striped table-hover compact" id="payslip-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Employee</th>
                                <th width="10%">Month</th>
                                <th width="10%">Monthly Salary</th>
                                <th width="10%">Net Salary</th>
                                <th width="10%">Status</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/js/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets/js/buttons.print.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#payslip-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("payslips.index") }}',
                },
                dom: '<"d-flex justify-content-between align-items-center"<"d-flex align-items-center gap-2"Bl><f>>rtip',
                lengthMenu: [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Excel',
                        title: 'Payslips',
                        className: 'btn btn-primary btn-sm',
                        exportOptions: {
                            columns: [0,1,2,3,4,5]
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        title: 'Payslips',
                        className: 'btn btn-primary btn-sm',
                        exportOptions: {
                            columns: [0,1,2,3,4,5]
                        }
                    }
                ],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'employee', name: 'employee'},
                    { data: 'month', name: 'month'},
                    { data: 'monthly_salary', name: 'monthly_salary'},
                    { data: 'net_salary', name: 'net_salary'},
                    { data: 'status', name: 'status'},
                    { data: 'actions', name: 'actions'},
                ]
            });
        });
       
    </script>
    <script> 
        document.addEventListener('input', function (e) {

            if (!e.target.classList.contains('salary-input')) return;

            const row = e.target.closest('tr');

            const monthlySalary = parseFloat(row.querySelector('[data-field="monthly_salary"]').value) || 0;
            const workingDays   = parseFloat(row.querySelector('[data-field="working_days"]').value) || 0;
            const leaveDays     = parseFloat(row.querySelector('[data-field="leave_days"]').value) || 0;
            const leaveHours    = parseFloat(row.querySelector('[data-field="leave_hours"]').value) || 0;

            const totalHours = workingDays * 8;
            row.querySelector('[data-field="total_hours"]').value = totalHours;

            if (workingDays <= 0) return;

            const perDaySalary  = monthlySalary / workingDays;
            const perHourSalary = perDaySalary / 8;

            row.querySelector('[data-field="per_hour_salary"]').value = perHourSalary.toFixed(2);

            const deduction =
                (leaveDays * perDaySalary) +
                (leaveHours * perHourSalary);

            row.querySelector('[name*="[deduction]"]').value = deduction.toFixed(2);
            row.querySelector('[name*="[net_salary]"]').value =
                Math.max(0, monthlySalary - deduction).toFixed(2);
        });
    </script>
    <script>
         $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                const deleteUrl = $(this).attr('data-url');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You want to delete this record?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Continue',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = $('<form>', {
                            'method': 'POST',
                            'action': deleteUrl
                        });
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': '_token',
                            'value': '{{ csrf_token() }}'
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': '_method',
                            'value': 'DELETE'
                        }));
                        $('body').append(form);
                        form.submit();
                    }
                });
            });
    </script>
@endpush
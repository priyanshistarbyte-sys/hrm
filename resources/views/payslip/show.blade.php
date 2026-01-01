@extends('layouts.main')

@section('page-title', '')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Payslip - {{ $payslip->month }}</h5>
            <div>
                 @can('payslip-create')
                    @if($payslip->status !== 'Paid')
                        <form action="{{ route('payslips.markPaid', $payslip->id) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-success btn-sm mark-paid-btn"
                                    data-form="this">
                                <i class="fas fa-check-circle"></i> Mark as Paid
                            </button>
                        </form>
                    @endif
                @endcan
                <a href="{{ route('payslips.pdf', $payslip->id) }}"
                    class="btn btn-danger btn-sm me-2">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
                <a href="{{ route('payslips.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>


        <div class="card-body">

            <h6 class="mb-3">Employee Details</h6>
            <table class="table table-striped table-hover compact">
                <tr>
                    <th>Name</th>
                    <td>{{ $payslip->employee->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $payslip->employee->email }}</td>
                </tr>
                <tr>
                    <th>Month</th>
                    <td>{{ $payslip->month }}</td>
                </tr>
            </table>

            <h6 class="mt-4 mb-3">Salary Details</h6>
            <table class="table table-bordered">
                <tr>
                    <th>Total Days</th>
                    <td>{{ $payslip->total_days }}</td>
                </tr>
                <tr>
                    <th>Holidays</th>
                    <td>{{ $payslip->holidays }}</td>
                </tr>
                <tr>
                    <th>Total Working Days</th>
                    <td>{{ $payslip->working_days }}</td>
                </tr>
                <tr>
                    <th>Total Working Hours</th>
                    <td>{{ $payslip->working_days * 8 }} Hours</td>
                </tr>
                <tr>
                    <th>Payable Working Hours</th>
                    <td>
                        {{ ($payslip->working_days * 8) - ($payslip->leave_days * 8) - $payslip->leave_hours }}
                        Hours
                    </td>
                </tr>
                <tr>
                    <th>Leave Days</th>
                    <td>@if($payslip->leave_days > 0){{ $payslip->leave_days }} Day{{ $payslip->leave_days > 1 ? 's' : '' }} ({{ ($payslip->leave_days * 8) }}) Hours @else - @endif</td>
                </tr>
                <tr>
                    <th>Leave Hours</th>
                    <td>@if($payslip->leave_hours > 0){{ $payslip->leave_hours }} Hour{{ $payslip->leave_hours > 1 ? 's' : '' }} @else - @endif</td>
                </tr>
                <tr>
                    <th>Monthly Salary</th>
                    <td>₹ {{ number_format($payslip->monthly_salary, 2) }}</td>
                </tr>
                <tr>
                    <th>Deduction</th>
                    <td class="text-danger">₹ {{ number_format($payslip->deduction_amount, 2) }}</td>
                </tr>
                <tr>
                    <th><strong>Net Salary</strong></th>
                    <td><strong>₹ {{ number_format($payslip->net_salary, 2) }}</strong></td>
                </tr>
            </table>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(document).on('click', '.mark-paid-btn', function(e) {
    e.preventDefault();
    const form = $(this).closest('form');
    
    Swal.fire({
        title: 'Are you sure?',
        text: "Mark this payslip as Paid?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, mark as paid!'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endpush
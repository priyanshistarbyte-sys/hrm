@extends('layouts.main')
@section('page-title', '')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="table-container">
                <table class="table table-striped table-hover compact" id="payslip-table">
                    <thead>
                           <tr>
                                <th width="5%">No</th>
                                <th width="10%">Month</th>
                                <th width="15%">Deduction Amount</th>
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
                    { data: 'month', name: 'month'},
                    { data: 'deduction_amount', name: 'deduction_amount'},
                    { data: 'monthly_salary', name: 'monthly_salary'},
                    { data: 'net_salary', name: 'net_salary'},
                    { data: 'status', name: 'status'},
                    { data: 'actions', name: 'actions'},
                ]
            });
        });
       
    </script>
@endpush
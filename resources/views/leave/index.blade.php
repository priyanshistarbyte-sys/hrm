@extends('layouts.main')

@section('page-title', '')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">All Leave</h5>
            @can('leave-create')
            <a href="#" class="btn btn-sm btn-success btn-icon action-btn"  data-ajax-popup="true" data-size="md" data-title="{{ __('Create Leave') }}" data-url="{{ route('leave.create') }}" data-bs-toggle="tooltip" data-bs-original-title="{{ __('Create') }}">
                <i class="fas fa-plus"></i> Add</a>
            @endcan
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
    </div>
    <div class="card-body">
            <div class="table-container">
                <table class="table table-striped table-hover compact" id="leave-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Applied On</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Total Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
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
            $('#leave-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("leave.index") }}',
                },
                dom: '<"d-flex justify-content-between align-items-center"<"d-flex align-items-center gap-2"Bl><f>>rtip',
                lengthMenu: [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Excel',
                        title: 'Leave',
                        className: 'btn btn-primary btn-sm',
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6]
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        title: 'Leave',
                        className: 'btn btn-primary btn-sm',
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6]
                        }
                    }
                ],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'created_at', name: 'created_at'},
                    { data: 'start_date', name: 'start_date'},
                    { data: 'end_date', name: 'end_date'},
                    { data: 'total_days', name: 'total_days'},
                    { data: 'reason', name: 'reason'},
                    { data: 'status', name: 'status'},
                ]
            });
        });
       
    </script>
@endpush
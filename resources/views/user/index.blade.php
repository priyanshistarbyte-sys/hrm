@extends('layouts.main')

@section('page-title', '')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">All Users</h5>
            @can('user-create')
            <a href="#" class="btn btn-sm btn-success btn-icon action-btn"  data-ajax-popup="true" data-size="md" data-title="{{ __('Create User') }}" data-url="{{ route('user.create') }}" data-bs-toggle="tooltip" data-bs-original-title="{{ __('Create') }}">
                <i class="fas fa-plus"></i>Add</a>
            @endcan
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
    </div>
    <div class="card-body">
            <div class="table-container">
                <table class="table table-striped table-hover compact" id="users-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Actions</th>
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
            $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("user.index") }}',
                },
                dom: '<"d-flex justify-content-between align-items-center"<"d-flex align-items-center gap-2"Bl><f>>rtip',
                lengthMenu: [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Excel',
                        title: 'User',
                        className: 'btn btn-primary btn-sm',
                        exportOptions: {
                            columns: [0,1,2,4]
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        title: 'User',
                        className: 'btn btn-primary btn-sm',
                        exportOptions: {
                            columns: [0,1,2,4]
                        }
                    }
                ],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name'},
                    { data: 'email', name: 'email'},
                    { data: 'password', name: 'password'},
                    { data: 'role', name: 'role'},
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ]
            });
        });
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

        $(document).on('click', '.toggle-password', function(e) {
            e.preventDefault();
            const passwordDisplay = $(this).siblings('.password-display');
            const passwordMask = passwordDisplay.find('.password-mask');
            const passwordText = passwordDisplay.find('.password-text');
            const icon = $(this).find('i');
            
            if (passwordMask.is(':visible')) {
                passwordMask.hide();
                passwordText.show();
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordMask.show();
                passwordText.hide();
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    </script>
@endpush
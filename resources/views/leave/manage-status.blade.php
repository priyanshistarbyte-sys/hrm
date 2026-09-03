<div class="modal-body">
    <div class="row">
        <div class="col-12">
            <table class="table table-striped table-hover compact">
                <tr>
                    <th>Employee</th>
                    <td>{{ $leave->employee->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Applied On</th>
                    <td>{{ $leave->created_at->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Start Date</th>
                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>End Date</th>
                    <td>{{ \Carbon\Carbon::parse($leave->end_date)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Leave Reason</th>
                    <td>{{ $leave->reason }}</td>
                </tr>
               <tr>
                    <th>Status</th>
                    <td>
                        @if($leave->status == 'Pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($leave->status == 'Approve')
                            <span class="badge bg-success">Approved</span>
                        @elseif($leave->status == 'Reject')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-secondary">{{ $leave->status }}</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@if($leave->status == 'Pending')
<div class="modal-footer">
    <button class="btn btn-success"
        onclick="updateLeaveStatus('{{ $leave->id }}', 'Approve')">
        Approved
    </button>

    <button class="btn btn-danger"
        onclick="updateLeaveStatus('{{ $leave->id }}', 'Reject')">
        Reject
    </button>
</div>
@endif


<script>
function updateLeaveStatus(leaveId, status) {
    $.ajax({
        url: "{{ route('leave.updateStatus') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            leave_id: leaveId,
            status: status
        },
        success: function (response) {
            if (response.success) {
                toastr.success('Leave status updated successfully');
                $('.modal').modal('hide');
                $('#leave-table').DataTable().ajax.reload(null, false);
            }else{
                toastr.error(response.message);
            }
        },
        error: function () {
            alert('Something went wrong!');
        }
    });
}
</script>
<div class="modal-body">
    <div class="row">
          <div class="col-12">
            <table class="table table-striped table-hover compact">
                <tr>
                    <th>Employee</th>
                    <td>{{ $leave->employee->name ?? '-' }}</td>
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
                    <th>Duration</th>
                    <td>
                        @if($leave->leave_type == 1)
                            {{ $totalDays }} {{ $totalDays > 1 ? 'Days' : 'Day' }}
                        @else
                            {{ $leave->hours }} Hours
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Leave Reason</th>
                    <td>{{ $leave->reason }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($leave->status === 'Approve')
                            <span class="badge bg-success">Approved</span>
                        @elseif($leave->status === 'Pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                </tr>
            </table>
          </div>
    </div>
</div>

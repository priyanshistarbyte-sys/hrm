<form action="{{ route('leave.update', $leave->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="row">

            {{-- Employee Selection (Admin Only) --}}
            @if(auth()->user()->role === 'Admin')
                <div class="col-md-12 mb-3">
                    <label class="form-label">Employee</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->user_id }}" {{ $leave->user_id == $employee->user_id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" name="user_id" value="{{ $leave->user_id }}">
            @endif

            {{-- Start Date --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', $leave->start_date) }}" min="{{ now()->format('Y-m-d') }}" required>
            </div>

            {{-- End Date --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date', $leave->end_date) }}" min="{{ old('start_date', $leave->start_date) }}" required>
            </div>

            {{-- Leave Type --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Leave Type</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="full_day" {{ $leave->leave_type == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="full_day">Full Day Leave</label>
                </div>
                <input type="hidden" name="leave_type" id="leave_type" value="{{ $leave->leave_type }}">
            </div>

            {{-- Hours field --}}
            <div class="col-md-6 mb-3 {{ $leave->leave_type == 1 ? 'd-none' : '' }}" id="hours_field">
                <label class="form-label">Enter Hours</label>
                <input type="number" name="hours" class="form-control" min="0" step="0.5" value="{{ $leave->hours }}" placeholder="Enter hours">
            </div>
        
            {{-- Reason --}}
            <div class="col-md-12 mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control" rows="3" required>{{ $leave->reason }}</textarea>
            </div>

            {{-- Status (Admin Only) --}}
            @if(auth()->user()->role === 'Admin')
                <div class="col-md-12 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="Pending" {{ $leave->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Approve" {{ $leave->status == 'Approve' ? 'selected' : '' }}>Approved</option>
                        <option value="Reject" {{ $leave->status == 'Reject' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
            @else
                <input type="hidden" name="status" value="{{ $leave->status }}">
            @endif

        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Update</button>
    </div>
</form>

<script>
const fullDayCheckbox = document.getElementById('full_day');
const dayTypeInput = document.getElementById('leave_type');
const hoursField = document.getElementById('hours_field');

fullDayCheckbox.addEventListener('change', function () {
    if (this.checked) {
        dayTypeInput.value = 1;
        hoursField.classList.add('d-none');
    } else {
        dayTypeInput.value = 2;
        hoursField.classList.remove('d-none');
    }
});
</script>
<script>
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');

    startDate.addEventListener('change', function () {
        endDate.min = this.value;

        if (endDate.value && endDate.value < this.value) {
            endDate.value = '';
        }
    });
</script>
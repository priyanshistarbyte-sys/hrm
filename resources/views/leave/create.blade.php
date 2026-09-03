<form action="{{ route('leave.store') }}" method="POST">
    @csrf

    <div class="modal-body">
        <div class="row">

            {{-- Employee Selection (Admin Only) --}}
            @if(auth()->user()->role === 'Admin')
                <div class="col-md-12 mb-3">
                    <label class="form-label">Employee</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->user_id  }}">
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                {{-- Employee Auto Assign (Employee) --}}
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            @endif

            {{-- Start Date --}}
           <div class="col-md-6 mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date"  class="form-control" min="{{ now()->format('Y-m-d') }}" required>
            </div>

            {{-- End Date --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date"  id="end_date" class="form-control" min="{{ now()->format('Y-m-d') }}" required>
            </div>

            {{-- Day Type --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Leave Type</label>

                <div class="form-check">
                    <input class="form-check-input"
                        type="checkbox"
                        id="full_day"
                        checked>

                    <label class="form-check-label" for="full_day">
                        Full Day Leave
                    </label>
                </div>

                {{-- Hidden value actually submitted --}}
                <input type="hidden" name="leave_type" id="leave_type" value="1">
            </div>

            {{-- Hours field (hidden by default) --}}
            <div class="col-md-6 mb-3 d-none" id="hours_field">
                <label class="form-label">Enter Hours</label>
                <input type="number" name="hours" class="form-control" min="0" step="0.5" placeholder="Enter hours">
            </div>
        
            {{-- Reason --}}
            <div class="col-md-12 mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control" rows="3" required></textarea>
            </div>

            {{-- Status (Admin Only) --}}
            @if(auth()->user()->role === 'Admin')
                <div class="col-md-12 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="Pending">Pending</option>
                        <option value="Approve">Approved</option>
                        <option value="Reject">Rejected</option>
                    </select>
                </div>
            @else
                <input type="hidden" name="status" value="Pending">
            @endif

        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Submit</button>
    </div>
</form>

<script>
const fullDayCheckbox = document.getElementById('full_day');
const dayTypeInput = document.getElementById('leave_type');
const hoursField = document.getElementById('hours_field');
const hoursInput = document.getElementById('hours');

fullDayCheckbox.addEventListener('change', function () {
    if (this.checked) {
        // Full Day
        dayTypeInput.value = 1;
        hoursField.classList.add('d-none');
        hoursInput.value = '';
    } else {
        // Hourly
        dayTypeInput.value = 2;
        hoursField.classList.remove('d-none');
    }
});
</script>
<script>
document.getElementById('start_date').addEventListener('change', function () {
    document.getElementById('end_date').min = this.value;

    // Clear end date if it's before the selected start date
    if (document.getElementById('end_date').value < this.value) {
        document.getElementById('end_date').value = '';
    }
});
</script>
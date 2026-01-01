<form action="{{ route('employee.update', $employee->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="row">
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
            </div>
            <div class="mb-3">
                <label for="bank_details" class="form-label">{{ __('Bank Details') }}</label>
                <textarea name="bank_details" class="form-control" rows="3">{{ $employee->bank_details }}</textarea>
            </div>
            <div class="mb-3">
                <label for="salary" class="form-label">{{ __('Salary') }}</label>
                <input type="number" name="salary" class="form-control" step="0.01" value="{{ $employee->salary }}">
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Status') }}</label>
                <div>
                    <input type="checkbox" name="status" value="1" {{ $employee->status ? 'checked' : '' }}>
                    <label>{{ __('Active') }}</label>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Update</button>
    </div>
</form>
<form action="{{ route('employee.store') }}" method="POST">
    @csrf

    <div class="modal-body">
        <div class="row">
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="bank_details" class="form-label">{{ __('Bank Details') }}</label>
                <textarea name="bank_details" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="salary" class="form-label">{{ __('Salary') }}</label>
                <input type="number" name="salary" class="form-control" step="0.01">
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Status') }}</label>
                <div>
                    <input type="checkbox" name="status" value="1" checked>
                    <label>{{ __('Active') }}</label>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Submit</button>
    </div>
</form>
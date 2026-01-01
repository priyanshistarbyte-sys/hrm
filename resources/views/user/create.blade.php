<form action="{{ route('user.store') }}" method="POST">
    @csrf

    <div class="modal-body">
        <div class="row">
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" name="name"  class="form-control" placeholder="{{ __('Enter Name') }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="email" name="email"  class="form-control" placeholder="{{ __('Enter Email') }}" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input type="password" name="password"  class="form-control" placeholder="{{ __('Enter Password') }}" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">{{ __('Role') }}</label>
                <select id="role" name="role" class="form-control">
                    <option value="">Please Select Role</option>
                     @foreach ($roles as $value => $label)
                            <option value="{{ $value }}">
                                {{ $label }}
                            </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            {{ __('Cancel') }}
        </button>
        <button class="btn btn-primary" type="submit">
            {{ __('Submit') }}
        </button>
    </div>
</form>
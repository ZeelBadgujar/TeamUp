
<x-guest-layout>

    <div class="text-center mb-4">
        <h3 class="fw-bold teamup-brand">Reset Password</h3>
        <p class="text-muted">
            Create a new password for your account.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>

            <input id="email"
                   type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $request->email) }}"
                   required
                   autofocus
                   autocomplete="username">

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password</label>

            <input id="password"
                   type="password"
                   name="password"
                   class="form-control"
                   required
                   autocomplete="new-password">

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">
                Confirm New Password
            </label>

            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   class="form-control"
                   required
                   autocomplete="new-password">

            @error('password_confirmation')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Reset Password
        </button>
    </form>

</x-guest-layout>

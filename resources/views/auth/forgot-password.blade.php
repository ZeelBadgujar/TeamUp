
<x-guest-layout>

    <div class="text-center mb-4">
        <h3 class="fw-bold teamup-brand">Forgot Password?</h3>
        <p class="text-muted">
            Enter your email address and we'll send you a password reset link.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>

            <input id="email"
                   type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username">

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Email Password Reset Link
        </button>
    </form>

    <p class="text-center mt-4 mb-0">
        Remember your password?
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
            Log In
        </a>
    </p>

</x-guest-layout>

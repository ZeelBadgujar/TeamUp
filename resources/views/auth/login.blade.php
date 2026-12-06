<x-guest-layout>

    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <span class="teamup-brand">TeamUp</span>
        </h2>
        
        <h6 class="teamup-tagline">
            Student Project &amp; Hackathon Team Finder
        </h6>

    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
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

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>

            <input id="password"
                   type="password"
                   name="password"
                   class="form-control"
                   required
                   autocomplete="current-password">

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input id="remember_me"
                       type="checkbox"
                       class="form-check-input"
                       name="remember">

                <label class="form-check-label" for="remember_me">
                    Remember me
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-decoration-none small">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Log In
        </button>
    </form>

    <p class="text-center mt-4 mb-0">
        Don't have an account?
        <a href="{{ route('register') }}"
           class="fw-bold text-decoration-none">
            Register here
        </a>
    </p>

</x-guest-layout>

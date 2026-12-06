
<x-guest-layout>

    <div class="text-center mb-4">
        <h3 class="fw-bold teamup-brand">Confirm Your Password</h3>
        <p class="text-muted">
            This is a secure area of the application. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>

            <input id="password"
                   type="password"
                   name="password"
                   class="form-control"
                   required
                   autofocus
                   autocomplete="current-password">

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Confirm
        </button>
    </form>

</x-guest-layout>

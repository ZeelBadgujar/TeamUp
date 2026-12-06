
<x-guest-layout>

    <div class="text-center mb-4">
        <h3 class="fw-bold teamup-brand">Verify Your Email</h3>
        <p class="text-muted">
            Thanks for signing up! Please verify your email address by clicking the link we sent you.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <button type="submit" class="btn btn-primary w-100">
            Resend Verification Email
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf

        <button type="submit" class="btn btn-outline-secondary w-100">
            Log Out
        </button>
    </form>

</x-guest-layout>

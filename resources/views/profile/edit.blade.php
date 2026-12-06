
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">My Profile</h2>
        <p class="text-muted">
            View and update your student information.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success">
                    Profile updated successfully!
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', auth()->user()->name) }}"
                           required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email', auth()->user()->email) }}"
                           required>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course"
                           class="form-control"
                           value="{{ old('course', auth()->user()->course) }}">
                    @error('course')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">College</label>
                    <input type="text" name="college"
                           class="form-control"
                           value="{{ old('college', auth()->user()->college) }}">
                    @error('college')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">About Me</label>
                    <textarea name="bio" class="form-control" rows="4"
                              placeholder="Tell others about yourself...">{{ old('bio', auth()->user()->bio) }}</textarea>
                    @error('bio')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="{{ route('dashboard') }}"
                   class="btn btn-outline-secondary ms-2">
                    Back to Dashboard
                </a>

            </form>

        </div>
    </div>

</x-app-layout>
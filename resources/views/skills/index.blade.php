
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">My Skills</h2>
        <p class="text-muted">
            Add your technical and non-technical skills.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Add a New Skill</h5>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('skills.store') }}">
                @csrf

                <div class="row g-2">
                    <div class="col-md-9">
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="e.g. PHP, Laravel, MySQL"
                               value="{{ old('name') }}"
                               required>

                        @error('name')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <button type="submit"
                                class="btn btn-primary w-100">
                            Add Skill
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">My Added Skills</h5>

            @forelse ($skills as $skill)

                <div class="d-flex justify-content-between
                            align-items-center border rounded p-3 mb-2">

                    <span class="fw-semibold">
                        {{ $skill->name }}
                    </span>

                    <form method="POST"
                          action="{{ route('skills.destroy', $skill->id) }}">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-outline-danger btn-sm">
                            Remove
                        </button>

                    </form>

                </div>

            @empty

                <p class="text-muted mb-0">
                    You haven't added any skills yet.
                </p>

            @endforelse

        </div>
    </div>

    <a href="{{ route('dashboard') }}"
       class="btn btn-outline-secondary mt-3">
        Back to Dashboard
    </a>

</x-app-layout>
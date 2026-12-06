
<x-app-layout>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">My Teams</h2>
            <p class="text-muted mb-0">
                Manage and access all projects you are part of.
            </p>
        </div>

        <a href="{{ route('projects.create') }}"
           class="btn btn-primary">
            + Create Project
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Search and Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('projects.my') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="search" class="form-label">
                            Search Team
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Enter project title..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="role" class="form-label">
                            Filter by Role
                        </label>

                        <select name="role" id="role" class="form-select">

                            <option value="all"
                                {{ request('role', 'all') === 'all' ? 'selected' : '' }}>
                                All Teams
                            </option>

                            <option value="leader"
                                {{ request('role') === 'leader' ? 'selected' : '' }}>
                                Leader
                            </option>

                            <option value="member"
                                {{ request('role') === 'member' ? 'selected' : '' }}>
                                Member
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="sort" class="form-label">
                            Sort By
                        </label>

                        <select name="sort" id="sort" class="form-select">

                            <option value="newest"
                                {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                                Newest First
                            </option>

                            <option value="oldest"
                                {{ request('sort') === 'oldest' ? 'selected' : '' }}>
                                Oldest First
                            </option>

                            <option value="title_asc"
                                {{ request('sort') === 'title_asc' ? 'selected' : '' }}>
                                Project Title (A-Z)
                            </option>

                            <option value="title_desc"
                                {{ request('sort') === 'title_desc' ? 'selected' : '' }}>
                                Project Title (Z-A)
                            </option>

                        </select>
                    </div>

                    <div class="col-md-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Search
                        </button>

                        <a href="{{ route('projects.my') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Active Teams --}}
    <h4 class="fw-bold mb-3">Active Teams</h4>

    <div class="row g-4 mb-3">

        @forelse ($activeProjects as $project)

            @include('projects.partials.team-card', ['project' => $project])

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No active teams found.
                </div>
            </div>

        @endforelse

    </div>

    @if ($activeProjects->hasPages())
        <div class="mb-5">
            {{ $activeProjects->links() }}
        </div>
    @endif

    {{-- Previous Teams --}}
    <h4 class="fw-bold mb-3">Previous Teams</h4>

    <div class="row g-4 mb-3">

        @forelse ($previousProjects as $project)

            @include('projects.partials.team-card', ['project' => $project])

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No previous teams found.
                </div>
            </div>

        @endforelse

    </div>

    @if ($previousProjects->hasPages())
        <div class="mb-5">
            {{ $previousProjects->links() }}
        </div>
    @endif

</x-app-layout>

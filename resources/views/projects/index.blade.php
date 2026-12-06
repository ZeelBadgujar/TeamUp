
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">Browse Projects</h2>
        <p class="text-muted">
            Explore projects created by other students.
        </p>
    </div>

    <form method="GET" action="{{ route('projects.index') }}" class="mb-4">

    <div class="row g-3">

    
        <div class="col-md-6">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search projects by title..."
                value="{{ request('search') }}"
            >
        </div>
        <div class="col-md-4">
    <select name="skill" class="form-select">

        <option value="">All Skills</option>

        @foreach ($skills as $skill)
            <option value="{{ $skill->id }}"
                {{ request('skill') == $skill->id ? 'selected' : '' }}>
                {{ $skill->name }}
            </option>
        @endforeach

    </select>
</div>

        <div class="col-md-4">
            <select name="project_type" class="form-select">

                <option value="">All Project Types</option>

                <option value="Academic Project"
                    {{ request('project_type') == 'Academic Project' ? 'selected' : '' }}>
                    Academic Project
                </option>

                <option value="Hackathon"
                    {{ request('project_type') == 'Hackathon' ? 'selected' : '' }}>
                    Hackathon
                </option>

            </select>
        </div>

        <div class="col-md-3">
    <select name="sort" class="form-select">

        <option value="newest"
            {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>
            Newest First
        </option>

        <option value="oldest"
            {{ request('sort') == 'oldest' ? 'selected' : '' }}>
            Oldest First
        </option>

        <option value="title_asc"
            {{ request('sort') == 'title_asc' ? 'selected' : '' }}>
            Title (A–Z)
        </option>

        <option value="title_desc"
            {{ request('sort') == 'title_desc' ? 'selected' : '' }}>
            Title (Z–A)
        </option>

    </select>
</div>

<div class="col-md-2">
    <button type="submit" class="btn btn-primary w-100">
        Apply
    </button>
</div>

    </div>

    @if(request('search') || request('project_type') || request('skill'))
        <a href="{{ route('projects.index') }}"
           class="btn btn-outline-secondary btn-sm mt-2">
            Clear Filters
        </a>
    @endif

</form>

    <div class="row g-4">

        @forelse ($projects as $project)

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <span class="badge bg-primary mb-2">
                            {{ $project->project_type }}
                        </span>

                        <h5 class="fw-bold">
                            <a href="{{ route('projects.show', $project->id) }}"
                            class="text-decoration-none text-dark">
                                {{ $project->title }}
                            </a>
                        </h5>

                        <p class="text-muted">
                            {{ Str::limit($project->description, 120) }}
                        </p>

                        <p class="mb-2">
                            <strong>Created by:</strong>
                            {{ $project->owner->name }}
                        </p>

                        <p class="mb-2">
                            <strong>Team Size:</strong>
                            {{ $project->team_size }}
                        </p>

                        <p class="mb-2">
                            <strong>Required Skills:</strong>
                        </p>

                        @foreach ($project->skills as $skill)
                            <span class="badge bg-secondary">
                                {{ $skill->name }}
                            </span>
                        @endforeach

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No projects are available yet.
                </div>
            </div>

        @endforelse

    </div>

</x-app-layout>

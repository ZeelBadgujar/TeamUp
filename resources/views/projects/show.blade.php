
<x-app-layout>

    <div class="mb-4">
        <a href="{{ route('projects.index') }}"
           class="text-decoration-none">
            &larr; Back to Browse Projects
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-primary">
                    {{ $project->project_type }}
                </span>

                <span class="badge bg-success">
                    {{ ucfirst($project->status) }}
                </span>
            </div>

            <h2 class="fw-bold mb-3">
                {{ $project->title }}
            </h2>

            <hr>

            <h5 class="fw-bold">Project Description</h5>

            <p class="text-muted">
                {{ $project->description }}
            </p>

            <hr>

            <h5 class="fw-bold">Project Information</h5>

            <p>
                <strong>Project Owner:</strong>
                {{ $project->owner->name }}
            </p>

            <p>
                <strong>Project Type:</strong>
                {{ $project->project_type }}
            </p>

            <p>
                <strong>Total Team Size:</strong>
                {{ $project->team_size }}
            </p>

            <hr>

            <h4>Project Team</h4>

            <ul class="list-group mb-3">

                <li class="list-group-item">
                    <strong>{{ $project->owner->name }}</strong>
                    <span class="badge bg-primary">Owner</span>
                </li>

                
            @forelse($acceptedRequests as $joinRequest)

                <li class="list-group-item d-flex justify-content-between align-items-center">

                    <div>
                        <strong>{{ $joinRequest->student->name }}</strong>
                        <span class="badge bg-success">Member</span>
                    </div>

                    @if($project->owner_id === auth()->id())
                        <form method="POST"
                            action="{{ route('requests.removeTeammate', $joinRequest->id) }}"
                            onsubmit="return confirm('Are you sure you want to remove this teammate?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                Remove
                            </button>
                        </form>
                    @endif

                </li>

            @empty


                    <li class="list-group-item text-muted">
                        No students have joined this project yet.
                    </li>

                @endforelse

            </ul>
            <hr>

<h4>Team Capacity</h4>

@php
    $occupiedPositions = $acceptedRequests->count() + 1;
    $availablePositions = max(0, $project->team_size - $occupiedPositions);
    $isTeamFull = $availablePositions <= 0;
@endphp

<p>
    <strong>Total Positions:</strong>
    {{ $project->team_size }}
</p>

<p>
    <strong>Occupied Positions:</strong>
    {{ $occupiedPositions }}
</p>

<p>
    <strong>Available Positions:</strong>
    {{ max(0, $availablePositions) }}
</p>

            <hr>

            <h5 class="fw-bold mb-3">Required Skills</h5>

            @forelse ($project->skills as $skill)
                <span class="badge bg-secondary me-1 mb-2">
                    {{ $skill->name }}
                </span>
            @empty
                <p class="text-muted">
                    No specific skills listed.
                </p>
            @endforelse
        @if (session('error'))
    <div class="alert alert-danger mt-3">
        {{ session('error') }}
    </div>
@endif

@if ($project->owner_id !== auth()->id()
    && $project->status === 'open')

    <hr>

    <h5 class="fw-bold">Interested in this project?</h5>

    @if ($isTeamFull)

        <div class="alert alert-warning mt-3">
            This team is currently full. No more members can join.
        </div>

    @else

        <form method="POST"
              action="{{ route('requests.store', $project->id) }}">

            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Message to Project Owner (Optional)
                </label>

                <textarea name="message"
                          class="form-control"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tell the owner why you want to join...">{{ old('message') }}</textarea>

                @error('message')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Request to Join
            </button>

        </form>

    @endif

@endif
        </div>
    </div>

    <a href="{{ route('projects.index') }}"
       class="btn btn-outline-secondary mt-3">
        Back to Projects
    </a>

</x-app-layout>

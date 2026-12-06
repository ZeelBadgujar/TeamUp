
@php
    $isOwner = (int) $project->owner_id === (int) auth()->id();

    $acceptedRequests = $project->joinRequests
        ->where('status', 'accepted');

    $occupiedPositions = $acceptedRequests->count() + 1;

    $availablePositions = max(
        0,
        $project->team_size - $occupiedPositions
    );
@endphp

<div class="col-md-6 col-lg-4">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-2">
                <span class="badge bg-primary">
                    {{ $project->project_type }}
                </span>

                <span class="badge {{ $isOwner ? 'bg-primary' : 'bg-success' }}">
                    {{ $isOwner ? 'Leader' : 'Member' }}
                </span>
            </div>

            <h5 class="fw-bold">{{ $project->title }}</h5>

            <p class="text-muted">
                {{ Str::limit($project->description, 120) }}
            </p>

            <p>
                <strong>Project Owner:</strong>
                {{ $project->owner->name }}
            </p>

            <div class="mb-3">
                <strong>Status:</strong>

                @if ($project->status === 'open')
                    <span class="badge bg-success">Open</span>
                @else
                    <span class="badge bg-danger">Closed</span>
                @endif
            </div>

            <hr>

            <strong>Team Members:</strong>

            <ul class="list-group mt-2 mb-3">
                <li class="list-group-item">
                    {{ $project->owner->name }}
                    <span class="badge bg-primary">Owner</span>
                </li>

                @forelse ($acceptedRequests as $joinRequest)
                    <li class="list-group-item">
                        {{ $joinRequest->student->name }}

                        @if ($joinRequest->student_id === auth()->id())
                            <span class="badge bg-success">You</span>
                        @else
                            <span class="badge bg-success">Member</span>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item text-muted">
                        No students have joined yet.
                    </li>
                @endforelse
            </ul>

            <p class="mb-1">
                <strong>Occupied Positions:</strong>
                {{ $occupiedPositions }} / {{ $project->team_size }}
            </p>

            <p>
                <strong>Available Positions:</strong>
                {{ $availablePositions }}
            </p>

            <hr>

            <strong>Required Skills:</strong>

            <div class="mt-2 mb-3">
                @forelse ($project->skills as $skill)
                    <span class="badge bg-secondary">
                        {{ $skill->name }}
                    </span>
                @empty
                    <span class="text-muted small">
                        No specific skills listed.
                    </span>
                @endforelse
            </div>

            <a href="{{ route('projects.show', $project->id) }}"
               class="btn btn-primary btn-sm">
                View Details
            </a>

            @if ($isOwner)
                @if ($project->status === 'open')
                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('projects.edit', $project->id) }}"
                           class="btn btn-outline-primary btn-sm">
                            Edit Project
                        </a>

                        <form method="POST"
                              action="{{ route('projects.close', $project->id) }}"
                              onsubmit="return confirm('Are you sure you want to close this project?')">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm">
                                Close Project
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mt-3">
                        <span class="badge bg-secondary">
                            Project Closed
                        </span>
                    </div>
                @endif
            @endif

        </div>
    </div>
</div>

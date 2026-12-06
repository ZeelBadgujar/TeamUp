
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">My Join Requests</h2>
        <p class="text-muted">
            Track the projects you have requested to join.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        @forelse ($requests as $joinRequest)

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <h5 class="fw-bold">
                            {{ $joinRequest->project->title }}
                        </h5>

                        <p class="text-muted">
                            Project Owner:
                            {{ $joinRequest->project->owner->name }}
                        </p>

                        <p>
                            <strong>Your Message:</strong><br>
                            {{ $joinRequest->message ?: 'No message provided.' }}
                        </p>

                        <p class="mb-0">
                            <strong>Request Status:</strong>

                            @if ($joinRequest->status === 'pending')
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            @elseif ($joinRequest->status === 'accepted')
                                <span class="badge bg-success">
                                    Accepted
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Rejected
                                </span>
                            @endif
                        </p>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    You haven't sent any join requests yet.
                </div>
            </div>

        @endforelse

    </div>

</x-app-layout>

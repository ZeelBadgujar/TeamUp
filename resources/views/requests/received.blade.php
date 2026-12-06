
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">Received Join Requests</h2>
        <p class="text-muted">
            Manage students who want to join your projects.
        </p>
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

    @if ($errors->has('team'))
        <div class="alert alert-danger">
            {{ $errors->first('team') }}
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

                        <p class="text-muted mb-2">
                            Student:
                            {{ $joinRequest->student->name }}
                        </p>

                        <p>
                            <strong>Message:</strong><br>
                            {{ $joinRequest->message ?: 'No message provided.' }}
                        </p>

                        <p>
                            <strong>Status:</strong>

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

                        @if ($joinRequest->status === 'pending'
                            && $joinRequest->project->status === 'open')

                            <div class="d-flex gap-2 mt-3">

                                <form method="POST"
                                      action="{{ route('requests.accept', $joinRequest->id) }}">

                                    @csrf

                                    <button type="submit"
                                            class="btn btn-success btn-sm">
                                        Accept
                                    </button>

                                </form>

                                <form method="POST"
                                      action="{{ route('requests.reject', $joinRequest->id) }}"
                                      onsubmit="return confirm('Are you sure you want to reject this request?')">

                                    @csrf

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Reject
                                    </button>

                                </form>

                            </div>

                        @elseif ($joinRequest->status === 'pending')

                            <span class="text-muted small">
                                Project is closed.
                            </span>

                        @endif

                    </div>

                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    You haven't received any join requests yet.
                </div>
            </div>

        @endforelse

    </div>

</x-app-layout>


<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">Notifications</h2>
        <p class="text-muted">Stay updated about your join requests and projects.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Your Notifications</h5>

                @if(auth()->user()->unreadNotifications()->exists())
                    <form method="POST" action="{{ route('notifications.markAllRead') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            Mark All as Read
                        </button>
                    </form>
                @endif
            </div>

            @forelse($notifications as $notification)

                <div class="border rounded p-3 mb-3
                    {{ $notification->read_at ? 'bg-white' : 'bg-primary bg-opacity-10 border-primary' }}">

                    <div class="d-flex justify-content-between align-items-start gap-3">

                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $notification->data['title'] ?? 'Notification' }}
                            </h6>

                            <p class="text-muted mb-2">
                                {{ $notification->data['message'] ?? '' }}
                            </p>

                            <small class="text-muted">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>

                        @if(!$notification->read_at)
                            <span class="badge bg-primary">New</span>
                        @endif

                    </div>

                    @if(!$notification->read_at)
                        <form method="POST"
                            action="{{ route('notifications.read', $notification->id) }}"
                            class="mt-3">
                            @csrf

                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">
                                View Notification
                            </button>
                        </form>
                    @elseif(!empty($notification->data['url']))
                        <a href="{{ $notification->data['url'] }}"
                           class="btn btn-link btn-sm p-0 mt-3 text-decoration-none">
                            View Details
                        </a>
                    @endif

                </div>

            @empty

                <div class="text-center py-5">
                    <h5 class="text-muted">No notifications yet</h5>
                    <p class="text-muted mb-0">
                        You'll see updates about your join requests and projects here.
                    </p>
                </div>

            @endforelse

            <div class="mt-4">
                {{ $notifications->links() }}
            </div>

        </div>
    </div>

</x-app-layout>

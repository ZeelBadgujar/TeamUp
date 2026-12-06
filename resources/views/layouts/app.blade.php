
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TeamUp</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="{{ asset('css/teamup.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                TeamUp
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">

                <span class="text-white">
                    {{ Auth::user()->name }}
                </span>

                <a href="{{ route('notifications.index') }}"
                class="btn btn-light btn-sm position-relative">

                    Notifications

                    @if(Auth::user()->unreadNotifications()->count() > 0)
                        <span class="badge bg-danger ms-1">
                            {{ Auth::user()->unreadNotifications()->count() }}
                        </span>
                    @endif

                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    @isset($header)
        <header class="bg-white shadow-sm py-3">
            <div class="container">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="container py-4">
        {{ $slot }}
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
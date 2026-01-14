<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Add Bootstrap or Tailwind via CDN or Mix if needed -->
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="{{ url('/') }}" class="navbar-brand">My Blog</a>
        <ul class="navbar-nav ml-auto">
            @auth
                <li class="nav-item">
                    <a href="{{ route('notifications.index') }}" class="nav-link">
                        Notifications
                        <span class="badge badge-danger">{{ auth()->user()->unreadNotifications->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">{{ auth()->user()->name }}</a>
                </li>
            @endauth
        </ul>
    </nav>

    <main class="py-4 container">
        @yield('content')
    </main>
</body>
</html>

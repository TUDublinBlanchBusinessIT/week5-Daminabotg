<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'InfyOm Generator')</title>

    <!-- Bootstrap (same style vibe as InfyOm screenshot) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Font Awesome (so the eye/edit/trash icons show) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand navbar-light bg-light border-bottom">
    <a class="navbar-brand" href="{{ route('home') }}">InfyOm Generator</a>

    <ul class="navbar-nav mr-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('members.index') }}">Members</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('courts.index') }}">Courts</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}">Bookings</a></li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="#">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Register</a></li>
    </ul>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<!-- Optional JS (nice for bootstrap components, not strictly required for tables) -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Helpdesk')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="header">
    <h1>📚 Knowledge Base</h1>
    <p>Pusat panduan & solusi mandiri IT Support</p>
</header>
<main class="container">
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
<footer class="footer">
    © {{ date('Y') }} IT Helpdesk — Modul Knowledge Base (Laravel)
</footer>
</body>
</html>
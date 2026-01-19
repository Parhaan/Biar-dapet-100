<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoSegar - Sayuran</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="min-height: 100vh; position: relative; padding-bottom: 50px;">

    <nav class="doodle-navbar mb-5">
        <a href="/sayur/dashboard" class="nav-brand">🥦 Toko<span>Segar</span></a>
        <ul class="nav-menu">
            <li><a href="/sayur/dashboard" class="nav-link">Dashboard</a></li>
            <li><a href="/sayur/listing" class="nav-link">Admin Listing</a></li>
            <li><a href="/sayur/tambah" class="doodle-btn" style="padding: 5px 15px; font-size: 0.9rem;">+ Input Sayur</a></li>
        </ul>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="doodle-alert alert-success mb-4">
                ✨ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <div class="doodle-bg-container">
        <div class="bg-shape shape-circle" style="left: 10%; top: 20%;"></div>
        <div class="bg-shape shape-triangle" style="right: 15%; bottom: 10%;"></div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — DeraNexa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/scss/app.scss'])
    @endif
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 text-center"
      style="background: radial-gradient(ellipse at 30% 40%, rgba(201,169,110,0.06) 0%, transparent 55%), #1A1A1A;">

    <div class="px-3" style="max-width: 480px; width: 100%;">

        <a href="{{ url('/') }}" style="font-family:'Playfair Display',serif;font-size:1.75rem;font-weight:700;color:var(--dn-gold);text-decoration:none;">
            DeraNexa
        </a>

        <div style="font-family:'Playfair Display',serif;font-size:6rem;font-weight:700;color:var(--dn-gold);opacity:0.15;line-height:1;margin: 1.5rem 0 0.5rem;">
            @yield('code')
        </div>

        <h1 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--dn-gold);margin-bottom:0.75rem;">
            @yield('title')
        </h1>

        <p style="color:rgba(232,220,200,0.6);font-size:0.95rem;line-height:1.75;margin-bottom:2rem;">
            @yield('message')
        </p>

        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ url('/') }}" class="btn btn-gold">
                <i class="fas fa-home me-2"></i>Go Home
            </a>
            <button onclick="history.back()" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </button>
        </div>

    </div>

</body>
</html>

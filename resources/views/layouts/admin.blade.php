<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" class="theme-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f0f0f">

    <title>@yield('title', 'Dashboard') — DeraNexa Admin</title>

    {{-- Favicon --}}
    @php
        $settings = \App\Models\GeneralSetting::getInstance();
        $faviconUrl = $settings && $settings->hasFavicon() 
            ? asset('storage/' . $settings->favicon)
            : asset('favicon.ico');
    @endphp
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    {{-- Font Awesome 6 (Local) --}}
    <link rel="stylesheet" href="{{ asset('css/fontawesome.css') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">

    {{-- DataTables Buttons CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

    {{-- DataTables JS --}}
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

    {{-- DataTables Buttons JS --}}
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    
    {{-- JSZip for Excel export --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    
    {{-- PDFMake for PDF export --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.3/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.3/vfs_fonts.min.js"></script>
    
    {{-- DataTables HTML5 export buttons --}}
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    {{-- Vite: Bootstrap + FA + DeraNexa base --}}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    {{-- Global Confirmation Modal Script --}}
    <script src="{{ asset('js/global-confirm-modal.js') }}"></script>
    {{-- Vite: Admin panel styles --}}
    @vite(['resources/scss/admin.scss'])

    {{-- Livewire Styles --}}
    @livewireStyles

    @stack('styles')
    
    
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GJWR91Y5XL"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-GJWR91Y5XL');
</script>



<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TBFTH3SP');</script>
<!-- End Google Tag Manager -->



</head>
<body class="admin-body" id="adminBody">
    
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TBFTH3SP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->





    {{-- Mobile sidebar overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay" role="presentation" aria-hidden="true"></div>

    <div class="admin-wrapper" id="adminWrapper">

        {{-- ── Sidebar ──────────────────────────────────────── --}}
        @include('layouts.admin.sidebar')

        {{-- ── Main column ─────────────────────────────────── --}}
        <div class="admin-main" id="adminMain">

            {{-- Header --}}
            @include('layouts.admin.header')

            {{-- Flash alerts --}}
            @if (session()->hasAny(['success','error','warning','info']) || $errors->any())
                <div class="admin-content-container" id="flashZone" style="padding: 1.75rem 1.75rem 0;">
                    @foreach(['success'=>'success','error'=>'danger','warning'=>'warning','info'=>'info'] as $key=>$type)
                        @if(session($key))
                            <div class="alert alert-{{ $type }} alert-dismissible alert-auto-dismiss fade show mb-2" role="alert">
                                <i class="fas fa-{{ $type==='success'?'check-circle':($type==='danger'?'exclamation-circle':($type==='warning'?'exclamation-triangle':'info-circle')) }} me-2"></i>
                                {{ session($key) }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    @endforeach
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-2" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Please fix the following:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Breadcrumb bar --}}
            @hasSection('breadcrumb')
                <div class="admin-content-container" style="padding: 1.75rem 1.75rem 0;">
                    <div class="admin-breadcrumb-bar">
                        <i class="fas fa-home breadcrumb-icon"></i>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}">Dashboard</a>
                                </li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    </div>
                </div>
            @endif

            {{-- Page content --}}
            <main class="admin-content" id="adminContent" role="main">
                <div class="admin-content-container">
                    @yield('content')
                </div>
            </main>

            {{-- Footer --}}
            <footer class="admin-footer" role="contentinfo">
                <span>&copy; {{ date('Y') }} <strong style="color:var(--dn-gold)">DeraNexa</strong>. All rights reserved.</span>
                <span>Admin Panel <span style="opacity:0.5">v1.0</span></span>
            </footer>

        </div>{{-- /.admin-main --}}
    </div>{{-- /.admin-wrapper --}}

    @stack('scripts')

    {{-- Livewire Scripts --}}
    @livewireScripts

    {{-- Admin JS bundle --}}
    @vite(['resources/js/admin.js'])

</body>
</html>

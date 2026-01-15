<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Dave Portfolio') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta -->
    <meta name="description" content="Krayven Bauzon - Full Stack Developer and Designer. Explore my portfolio showcasing web development projects, skills, and creative solutions.">
    <meta name="keywords" content="Krayven Bauzon, Web Developer, Full Stack Developer, Portfolio, Laravel, PHP, JavaScript, Frontend, Backend, Web Design">
    <meta name="author" content="Krayven Bauzon">

    <!-- Open Graph / Facebook / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Krayven Bauzon - Full Stack Developer Portfolio">
    <meta property="og:description" content="Explore the portfolio of Krayven Bauzon, Full Stack Developer and Designer, showcasing web projects and technical skills.">
    <meta property="og:image" content="{{ asset('img/web-preview.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Krayven Bauzon Portfolio">

    <link rel="icon" href="{{ asset('img/kdb-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Vite bundles Bootstrap, Vendor CSS, main.css, and JS -->
    @vite(['resources/js/app.js'])
</head>

<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="100" tabindex="0">
<header id="header" class="header d-flex align-items-center fixed-top">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm px-lg-5 py-3">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <img 
                    src="{{ asset('img/kdb-logo-v1.png') }}" 
                    alt="KDB Logo" 
                    height="40"
                    class="d-inline-block align-text-middle"
                >
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            @if(request()->is('/'))
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#resume">Career</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>

                <a href="#contact" class="btn btn-primary d-none d-lg-block">
                    Hire Me
                </a>
            </div>
            @endif
        </div>
    </nav>
</header>

<!-- Page Content -->
<main class="pt-3 mt-5">
    @yield('content')
</main>

<footer id="footer" class="footer dark-background">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">KDB</strong> <span>All Rights Reserved</span></p>
      </div>
      <div class="social-links d-flex justify-content-center">
        @if($setting?->fb_url)
            <a href="{{ $setting->fb_url }}" target="_blank" rel="noopener">
                <i class="bi bi-facebook"></i>
            </a>
        @endif

        @if($setting?->linkedin_url)
            <a href="{{ $setting->linkedin_url }}" target="_blank" rel="noopener">
                <i class="bi bi-linkedin"></i>
            </a>
        @endif

        @if($setting?->github_url)
            <a href="{{ $setting->github_url }}" target="_blank" rel="noopener">
                <i class="bi bi-github"></i>
            </a>
        @endif

        @if($setting?->freelance_url && $setting->freelance_url !== '#li')
            <a href="{{ $setting->freelance_url }}" target="_blank" rel="noopener">
                <i class="bi bi-briefcase"></i>
            </a>
        @endif
      </div>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

</body>
</html>

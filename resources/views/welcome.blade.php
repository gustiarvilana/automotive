<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>MotoRace | Suku Cadang Motor Berperforma Tinggi</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />

    <style>
        :root {
            --primary-color: #ec5b13;
            --background-light: #f8f6f6;
            --background-dark: #120b08;
            --racing-dark: #1a0f0b;
            --racing-card: #261814;
        }

        body {
            font-family: 'Public Sans', sans-serif;
            background-color: var(--background-light);
            color: #212529;
            transition: background-color 0.3s, color 0.3s;
        }

        .bg-background-dark {
            background-color: var(--background-dark) !important;
        }

        .bg-racing-dark {
            background-color: var(--racing-dark) !important;
        }

        .text-primary-custom {
            color: var(--primary-color) !important;
        }

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        /* Navigation */
        .glass-nav {
            backdrop-filter: blur(12px);
            background-color: rgba(18, 11, 8, 0.85);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-link {
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #fff !important;
            transition: color 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color) !important;
        }

        /* Buttons */
        .btn-primary-racing {
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.75rem 1.75rem;
            border-radius: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary-racing:hover {
            background-color: #f76b21;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 8px 20px rgba(236, 91, 19, 0.3);
        }

        /* Hero Section */
        .hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background-color: var(--racing-dark);
            padding-top: 80px;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--background-dark) 0%, rgba(18, 11, 8, 0.8) 50%, transparent 100%);
            z-index: 1;
        }

        .hero-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4) contrast(1.1);
            transform: scale(1.05);
            z-index: 0;
        }

        /* Mobile Menu */
        #mobile-menu {
            position: fixed;
            inset: 0;
            z-index: 1050;
            background-color: var(--background-dark);
            display: none;
        }

        #mobile-menu.active {
            display: flex;
            flex-direction: column;
        }

        /* Sliders */
        .slick-track {
            display: flex !important;
        }

        .slick-slide {
            height: inherit !important;
        }

        .product-slider .slick-list,
        .testimonial-slider .slick-list {
            margin: 0 -0.75rem;
        }

        .product-slider .slick-slide,
        .testimonial-slider .slick-slide {
            padding: 1.5rem 0.75rem;
        }

        .slick-dots {
            display: flex !important;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
            list-style: none;
            padding: 0;
        }

        .slick-dots li button {
            font-size: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(236, 91, 19, 0.2);
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .slick-dots li.slick-active button {
            background: var(--primary-color);
            width: 24px;
            border-radius: 6px;
        }

        /* Utilities */
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .z-index-2 {
            z-index: 2;
        }

        .z-index-1 {
            z-index: 1;
        }

        .whatsapp-float {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            background-color: #25D366;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1) rotate(-5deg);
            color: white;
        }

        /* Component Cards */
        .category-card {
            aspect-ratio: 4/5;
            transition: all 0.3s;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(236, 91, 19, 0.2) !important;
        }

        .category-card img {
            transition: transform 0.7s, opacity 0.7s;
        }

        .category-card:hover img {
            transform: scale(1.1);
            opacity: 0.8 !important;
        }

        .product-card {
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(236, 91, 19, 0.1) !important;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .product-title-link:hover {
            color: var(--primary-color) !important;
        }

        .testimonial-card {
            transition: all 0.3s;
            position: relative;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
        }

        .mt-n3 {
            margin-top: -1rem !important;
        }

        .ms-n3 {
            margin-left: -1.5rem !important;
        }
    </style>
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
</head>

<body class="bg-background-light text-dark transition-colors">

    <!-- Sticky Navbar -->
    <nav class="navbar navbar-expand-md fixed-top glass-nav py-3">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <div class="bg-primary-custom p-1 rounded text-white d-flex align-items-center justify-content-center">
                    <span class="material-symbols-outlined fs-3">sports_motorsports</span>
                </div>
                <span class="fs-4 fw-black text-white text-uppercase italic tracking-tighter">
                    {{ $settings['site_name'] ?? 'Moto' }}<span
                        class="text-primary-custom">{{ isset($settings['site_name']) ? '' : 'Race' }}</span>
                </span>
            </a>

            <!-- Mobile Toggle -->
            <button class="btn text-white d-md-none border-0 p-0" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined fs-1">menu</span>
            </button>

            <!-- Desktop Menu -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarContent">
                <ul class="navbar-nav gap-lg-4">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="#categories">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
            </div>

            <!-- Auth Buttons -->
            <div class="d-none d-md-flex align-items-center gap-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary-racing btn-sm px-4">Admin Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary-racing btn-sm px-4">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="btn btn-outline-light btn-sm px-4 fw-bold text-uppercase rounded-3">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="p-4 d-md-none">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary-custom p-1 rounded text-white d-flex align-items-center justify-content-center">
                    <span class="material-symbols-outlined fs-3">sports_motorsports</span>
                </div>
                <span
                    class="fs-4 fw-black text-white text-uppercase italic">{{ $settings['site_name'] ?? 'MotoRace' }}<span
                        class="text-primary-custom">Pro</span></span>
            </div>
            <button onclick="toggleMobileMenu()" class="btn text-white border-0 p-0">
                <span class="material-symbols-outlined fs-1">close</span>
            </button>
        </div>

        <nav class="nav flex-column gap-4 mb-auto">
            <a onclick="toggleMobileMenu()"
                class="fs-2 fw-black text-uppercase italic text-primary-custom text-decoration-none"
                href="#">Home</a>
            <a onclick="toggleMobileMenu()" class="fs-2 fw-black text-uppercase italic text-white text-decoration-none"
                href="#products">Produk</a>
            <a onclick="toggleMobileMenu()" class="fs-2 fw-black text-uppercase italic text-white text-decoration-none"
                href="#categories">Kategori</a>
            <a onclick="toggleMobileMenu()" class="fs-2 fw-black text-uppercase italic text-white text-decoration-none"
                href="#contact">Kontak</a>
        </nav>

        <div class="mt-5 pt-4 border-top border-white border-opacity-10">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary-racing w-100 py-3 mb-3">Admin Panel</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary-racing w-100 py-3">Login</a>
            @endauth
        </div>
    </div>

    <!-- Hero Section -->
    <header class="hero-section text-white">
        <div class="hero-overlay"></div>
        @php
            $heroBg = isset($settings['hero_bg'])
                ? Storage::url($settings['hero_bg'])
                : 'https://lh3.googleusercontent.com/aida-public/AB6AXuCAH0pxC06t7qoVo__KSw_UVIsxXy-bYkKRVUVjAIBY6TdgPG1xVZc2duXFgKSMqhS0GU-UG-bTHyCwthcYRfpf9SpeT3J_4bgurd7FLneE69NV52uMCEwqppNW12dOqrgzH9TMq2lQnVFwPkkoHAAwbG2DsLzIY-XljPJ6h-jOFCfA45-gwHkPv71FzmTdMXxXMWNBGOYk984Htk60fj0VDRAQ5BE-95ehyng5pQxyDKWx9unI_Vnlr81TQ08cPAq4q3v-x2et-tRp';
        @endphp
        <img alt="Racing background" class="hero-img" src="{{ $heroBg }}" />

        <div class="container position-relative z-index-2">
            <div class="col-lg-8">
                <span class="badge bg-primary-custom text-white text-uppercase mb-4 px-3 py-2 fw-black tracking-widest">
                    Teknik Berperforma Tinggi
                </span>
                <h1 class="display-1 fw-black text-uppercase italic lh-1 mb-4 text-white">
                    @php
                        $headline = $settings['hero_headline'] ?? 'Gear Up for The Track';
                        $headlineParts = explode(' ', $headline);
                        $lastWord = array_pop($headlineParts);
                        $firstPart = implode(' ', $headlineParts);
                    @endphp
                    {!! $firstPart !!} <br /><span class="text-primary-custom">{!! $lastWord !!}</span>
                </h1>
                <p class="lead mb-5 text-white text-opacity-75 fs-4 fw-medium max-width-500">
                    {{ $settings['hero_subheadline'] ?? 'Dominasi sirkuit dengan suku cadang motor kelas elit. Dirancang dengan presisi untuk kecepatan maksimum dan kendali tanpa kompromi.' }}
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="{{ $settings['hero_cta_link'] ?? '#products' }}"
                        class="btn btn-primary-racing btn-lg px-5 py-3 d-flex align-items-center justify-content-center gap-2">
                        {{ $settings['hero_cta_text'] ?? 'Belanja Sekarang' }} <span
                            class="material-symbols-outlined">bolt</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4 z-index-2 animate-bounce">
            <span class="material-symbols-outlined text-white text-opacity-50 fs-1">keyboard_double_arrow_down</span>
        </div>
    </header>

    <!-- Features Section -->
    <section class="py-5 bg-primary-custom text-white">
        <div class="container">
            <div class="row row-cols-2 row-cols-lg-4 g-4 text-center">
                <div class="col d-flex flex-column align-items-center gap-2">
                    <span class="material-symbols-outlined feature-icon">local_shipping</span>
                    <span class="fw-black text-uppercase italic small">Pengiriman Cepat</span>
                </div>
                <div class="col d-flex flex-column align-items-center gap-2">
                    <span class="material-symbols-outlined feature-icon">verified</span>
                    <span class="fw-black text-uppercase italic small">Merek Original</span>
                </div>
                <div class="col d-flex flex-column align-items-center gap-2">
                    <span class="material-symbols-outlined feature-icon">support_agent</span>
                    <span class="fw-black text-uppercase italic small">Dukungan</span>
                </div>
                <div class="col d-flex flex-column align-items-center gap-2">
                    <span class="material-symbols-outlined feature-icon">payments</span>
                    <span class="fw-black text-uppercase italic small">Pembayaran Aman</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-5 bg-background-dark position-relative overflow-hidden text-white">
        <div class="container position-relative z-index-1">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-4">
                <div>
                    <h2 class="text-primary-custom fw-black text-uppercase tracking-widest small mb-2 italic">Jelajahi
                        Berdasarkan Jenis</h2>
                    <h3 class="display-4 fw-black text-uppercase italic m-0 tracking-tighter">Kategori</h3>
                </div>
                <div class="d-flex gap-2">
                    <button id="category-prev"
                        class="btn btn-outline-light p-2 rounded-3 border-opacity-10 hover-bg-primary">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button id="category-next"
                        class="btn btn-outline-light p-2 rounded-3 border-opacity-10 hover-bg-primary">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>

            <div class="category-slider overflow-hidden" id="category-container">
                <div class="row flex-nowrap g-3">
                    @for ($i = 0; $i < 5; $i++)
                        <div class="col-md-3">
                            <div class="ratio ratio-4x5 bg-white bg-opacity-10 rounded-4 animate-pulse"></div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section id="products" class="py-5 bg-light overflow-hidden">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-4">
                <div>
                    <h2 class="text-primary-custom fw-black text-uppercase tracking-widest small mb-2 italic">Koleksi
                        Performa</h2>
                    <h3 class="display-4 fw-black text-uppercase italic m-0 tracking-tighter text-dark">Produk Unggulan
                    </h3>
                </div>
                <div class="d-flex gap-2">
                    <button id="product-prev" class="btn btn-outline-dark p-2 rounded-3">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button id="product-next" class="btn btn-outline-dark p-2 rounded-3">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>

            <div class="product-slider overflow-hidden" id="product-container">
                <div class="row flex-nowrap g-3">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="col-md-3">
                            <div class="ratio ratio-1x1 bg-dark bg-opacity-10 rounded-4 mb-3 animate-pulse"></div>
                            <div class="h-25 w-75 bg-dark bg-opacity-10 rounded mb-2 animate-pulse"></div>
                            <div class="h-25 w-50 bg-dark bg-opacity-10 rounded animate-pulse"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="mt-5 text-center">
                <a href="{{ route('products.index') }}"
                    class="btn btn-primary-racing btn-lg px-5 py-3 d-flex align-items-center justify-content-center gap-2 d-inline-flex">
                    Lihat Semua Produk <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonial Slider -->
    <section class="py-5 bg-racing-dark position-relative overflow-hidden text-white">
        <div class="container position-relative z-index-1">
            <div class="text-center mb-5">
                <h2 class="text-primary-custom fw-black text-uppercase tracking-widest small mb-2">Ulasan</h2>
                {{-- <h3 class="display-4 fw-black text-uppercase italic tracking-tighter">Apa Kata Para Profesional</h3> --}}
            </div>

            <div class="testimonial-slider overflow-hidden" id="testimonial-container">
                <div class="row flex-nowrap g-3">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="col-md-4">
                            <div class="bg-white bg-opacity-10 rounded-4 p-5 animate-pulse" style="height: 250px;">
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-background-dark border-top border-white border-opacity-10 pt-5 pb-4 text-white">
        <div class="container">
            <div class="row g-5 mb-5">
                <!-- Brand Info -->
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div
                            class="bg-primary-custom p-1 rounded text-white d-flex align-items-center justify-content-center">
                            <span class="material-symbols-outlined fs-3">sports_motorsports</span>
                        </div>
                        <span
                            class="fs-4 fw-black text-white text-uppercase italic">{{ $settings['site_name'] ?? 'MotoRace' }}<span
                                class="text-primary-custom">Pro</span></span>
                    </div>
                    <p class="text-secondary mb-4">
                        {{ $settings['footer_about'] ?? 'Destinasi utama Anda untuk komponen dan aksesori balap motor berperforma tinggi.' }}
                    </p>
                    <div class="d-flex gap-3">
                        @if (isset($settings['social_facebook']))
                            <a class="btn btn-dark p-2 d-flex align-items-center justify-content-center"
                                href="{{ $settings['social_facebook'] }}">
                                <span class="material-symbols-outlined">public</span>
                            </a>
                        @endif
                        @if (isset($settings['social_youtube']))
                            <a class="btn btn-dark p-2 d-flex align-items-center justify-content-center"
                                href="{{ $settings['social_youtube'] }}">
                                <span class="material-symbols-outlined">video_library</span>
                            </a>
                        @endif
                        @if (isset($settings['social_instagram']))
                            <a class="btn btn-dark p-2 d-flex align-items-center justify-content-center"
                                href="{{ $settings['social_instagram'] }}">
                                <span class="material-symbols-outlined">camera</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-6 col-lg-2">
                    <h5 class="text-white fw-black text-uppercase italic mb-4">Tautan Cepat</h5>
                    <ul class="nav flex-column gap-2">
                        <li class="nav-item"><a
                                class="nav-link p-0 text-secondary hover-primary small fw-bold text-uppercase tracking-widest"
                                href="#products">Produk Kami</a></li>
                        <li class="nav-item"><a
                                class="nav-link p-0 text-secondary hover-primary small fw-bold text-uppercase tracking-widest"
                                href="#categories">Kategori</a></li>
                        <li class="nav-item"><a
                                class="nav-link p-0 text-secondary hover-primary small fw-bold text-uppercase tracking-widest"
                                href="#">Info Garansi</a></li>
                    </ul>
                </div>

                <!-- Top Categories -->
                <div class="col-md-6 col-lg-3">
                    <h5 class="text-white fw-black text-uppercase italic mb-4">Kategori Teratas</h5>
                    <ul class="nav flex-column gap-2">
                        @foreach ($categories as $category)
                            <li class="nav-item"><a
                                    class="nav-link p-0 text-secondary hover-primary small fw-bold text-uppercase tracking-widest"
                                    href="#">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Store Locations -->
                <div class="col-lg-3">
                    <h5 class="text-white fw-black text-uppercase italic mb-4">Lokasi Toko</h5>
                    <div class="space-y-4">
                        @php
                            $locations = isset($settings['site_locations'])
                                ? json_decode($settings['site_locations'], true)
                                : [];
                        @endphp

                        @if (count($locations) > 0)
                            <div class="accordion accordion-flush" id="locationAccordion">
                                @foreach ($locations as $index => $loc)
                                    <div class="bg-transparent border-0 mb-3">
                                        <div class="d-flex align-items-start gap-2 mb-2">
                                            <span
                                                class="material-symbols-outlined text-primary-custom flex-shrink-0">location_on</span>
                                            <div class="flex-grow-1">
                                                <h6 class="text-white fw-bold mb-1 small text-uppercase italic">
                                                    {{ $loc['name'] ?? 'Cabang' }}</h6>
                                                <p class="text-secondary small m-0 lh-sm">{{ $loc['address'] }}</p>
                                                @if (!empty($loc['phone']))
                                                    <p
                                                        class="text-secondary small mt-1 m-0 d-flex align-items-center gap-1">
                                                        <span
                                                            class="material-symbols-outlined fs-6 text-primary-custom">phone_iphone</span>
                                                        {{ $loc['phone'] }}
                                                    </p>
                                                @endif
                                                @if (!empty($loc['map_url']))
                                                    <a href="{{ $loc['map_url'] }}" target="_blank"
                                                        class="text-primary-custom text-decoration-none small fw-black text-uppercase tracking-widest mt-2 d-inline-flex align-items-center gap-1">
                                                        Lihat Peta <span
                                                            class="material-symbols-outlined fs-6">open_in_new</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-secondary mb-3 d-flex align-items-start gap-2">
                                <span class="material-symbols-outlined text-primary-custom">location_on</span>
                                <span>{!! nl2br(e($settings['site_address'] ?? "Jl. Sirkuit Internasional No. 45\nBogor, Jawa Barat, Indonesia")) !!}</span>
                            </p>
                            <p class="text-secondary mb-4 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary-custom">phone_iphone</span>
                                <span>{{ $settings['site_phone'] ?? '+62 812 3456 7890' }}</span>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div
                class="border-top border-white border-opacity-10 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="text-muted small m-0">
                    {{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' ' . ($settings['site_name'] ?? 'MotoRace Pro') . ' Racing Performance. Hak Cipta Dilindungi.' }}
                </p>
                <div class="d-flex gap-4">
                    <a class="text-muted text-decoration-none small fw-bold text-uppercase" href="#">Kebijakan
                        Privasi</a>
                    <a class="text-muted text-decoration-none small fw-bold text-uppercase" href="#">Syarat &
                        Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp CTA -->
    <a class="whatsapp-float group text-decoration-none"
        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['site_phone'] ?? '6281234567890') }}">
        <span class="material-symbols-outlined fs-3">chat</span>
        <span class="fw-bold text-uppercase small ms-2">Chat</span>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script>
        $(document).ready(function() {
            // Load Categories
            $.get("{{ route('welcome') }}", {
                get_categories: 1
            }, function(html) {
                $('#category-container').html(html);
                initSlick('.category-slider', {
                    slidesToShow: 5,
                    autoplaySpeed: 4000,
                    responsive: [{
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 4
                            }
                        },
                        {
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 2
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1
                            }
                        }
                    ]
                });
            });

            $('#category-prev').click(function() {
                $('.category-slider').slick('slickPrev');
            });
            $('#category-next').click(function() {
                $('.category-slider').slick('slickNext');
            });

            // Load Products
            $.get("{{ route('welcome') }}", {
                get_products: 1
            }, function(html) {
                $('#product-container').html(html);
                initSlick('.product-slider', {
                    slidesToShow: 4,
                    autoplaySpeed: 3000,
                    responsive: [{
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 2
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1
                            }
                        }
                    ]
                });
            });

            $('#product-prev').click(function() {
                $('.product-slider').slick('slickPrev');
            });
            $('#product-next').click(function() {
                $('.product-slider').slick('slickNext');
            });

            // Load Testimonials
            $.get("{{ route('welcome') }}", {
                get_testimonials: 1
            }, function(html) {
                $('#testimonial-container').html(html);
                initSlick('.testimonial-slider', {
                    dots: true,
                    slidesToShow: 3,
                    autoplaySpeed: 5000,
                    responsive: [{
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 2
                            }
                        },
                        {
                            breakpoint: 576,
                            settings: {
                                slidesToShow: 1
                            }
                        }
                    ]
                });
            });
        });

        function toggleMobileMenu() {
            const menu = $('#mobile-menu');
            menu.toggleClass('active');
            if (menu.hasClass('active')) {
                $('body').css('overflow', 'hidden');
            } else {
                $('body').css('overflow', 'auto');
            }
        }

        function initSlick(selector, settings) {
            $(selector).slick($.extend({
                dots: false,
                infinite: true,
                speed: 500,
                autoplay: true,
                arrows: false
            }, settings));
        }
    </script>
</body>

</html>

<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings['site_name'] ?? 'MotoRace Pro')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ec5b13",
                        "background-light": "#f8f6f6",
                        "background-dark": "#120b08",
                        "racing-dark": "#1a0f0b",
                        "racing-card": "#261814",
                        "surface-dark": "#1c1411",
                        "border-dark": "#2d1d16",
                    },
                    fontFamily: {
                        "display": ["Public Sans", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .filled-icon { font-variation-settings: 'FILL' 1; }
        .glass-nav { backdrop-filter: blur(12px); background-color: rgba(18, 11, 8, 0.85); }
    </style>
    @yield('styles')
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white transition-colors duration-300 font-display">

<!-- Sticky Navbar -->
<nav class="fixed top-0 w-full z-50 glass-nav border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('welcome') }}" class="flex items-center gap-3">
                    <div class="bg-primary p-1.5 rounded-lg text-white">
                        <span class="material-symbols-outlined text-3xl">sports_motorsports</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter uppercase italic text-white">{{ $settings['site_name'] ?? 'MotoRace' }}<span class="text-primary">{{ isset($settings['site_name']) ? '' : 'Pro' }}</span></span>
                </a>
            </div>
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a class="text-sm font-bold uppercase tracking-wider {{ Route::is('welcome') ? 'text-primary' : 'text-white hover:text-primary transition-colors' }}" href="{{ route('welcome') }}">Home</a>
                <a class="text-sm font-bold uppercase tracking-wider {{ Route::is('products.index') ? 'text-primary' : 'text-white hover:text-primary transition-colors' }}" href="{{ route('products.index') }}">Produk</a>
                <a class="text-sm font-bold uppercase tracking-wider text-white hover:text-primary transition-colors" href="{{ route('welcome') }}#categories">Kategori</a>
                <a class="text-sm font-bold uppercase tracking-wider text-white hover:text-primary transition-colors" href="{{ route('welcome') }}#contact">Kontak</a>
            </div>
            <!-- Action Buttons -->
            <div class="flex items-center gap-4">
                <div class="hidden lg:flex items-center bg-white/5 border border-white/10 rounded-full px-4 py-1.5">
                    <span class="material-symbols-outlined text-slate-400 text-xl">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-sm text-white placeholder-slate-500 w-32" placeholder="Search parts..." type="text"/>
                </div>
                @if (Route::has('login'))
                    <div class="flex gap-2">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="bg-primary hover:bg-primary/80 text-white font-bold py-2 px-6 rounded-lg uppercase tracking-wider text-sm transition-all transform hover:scale-105">Admin Panel</a>
                        @else
                            <a href="{{ route('login') }}" class="bg-primary hover:bg-primary/80 text-white font-bold py-2 px-6 rounded-lg uppercase tracking-wider text-sm transition-all transform hover:scale-105">Login</a>
                        @endauth
                    </div>
                @endif
                <button onclick="toggleMobileMenu()" class="md:hidden text-white hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-3xl">menu</span>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="hidden fixed inset-0 z-[100] bg-[#0f172a] md:hidden">
        <div class="flex flex-col h-full p-8">
            <div class="flex justify-between items-center mb-12">
                <div class="flex items-center gap-3">
                    <div class="bg-primary p-1.5 rounded-lg text-white">
                        <span class="material-symbols-outlined text-3xl">sports_motorsports</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter uppercase italic text-white">{{ $settings['site_name'] ?? 'MotoRace' }}<span class="text-primary">{{ isset($settings['site_name']) ? '' : 'Pro' }}</span></span>
                </div>
                <button onclick="toggleMobileMenu()" class="text-white">
                    <span class="material-symbols-outlined text-4xl">close</span>
                </button>
            </div>
            <nav class="flex flex-col gap-6 text-2xl font-black tracking-tighter uppercase italic">
                <a onclick="toggleMobileMenu()" class="{{ Route::is('welcome') ? 'text-primary' : 'text-white' }}" href="{{ route('welcome') }}">Home</a>
                <a onclick="toggleMobileMenu()" class="{{ Route::is('products.index') ? 'text-primary' : 'text-white' }}" href="{{ route('products.index') }}">Produk</a>
                <a onclick="toggleMobileMenu()" class="text-white" href="{{ route('welcome') }}#categories">Kategori</a>
                <a onclick="toggleMobileMenu()" class="text-white" href="{{ route('welcome') }}#contact">Kontak</a>
            </nav>
            <div class="mt-auto pt-12 border-t border-white/10">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block w-full bg-primary text-white text-center font-black py-4 rounded-xl uppercase italic tracking-wider mb-4">Admin Panel</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full bg-primary text-white text-center font-black py-4 rounded-xl uppercase italic tracking-wider">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="pt-20">
    @yield('content')
</div>

<!-- Footer -->
<footer id="contact" class="bg-background-dark border-t border-white/5 pt-20 pb-10 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Brand Info -->
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-primary p-1.5 rounded-lg text-white">
                        <span class="material-symbols-outlined text-3xl">sports_motorsports</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter uppercase italic text-white">{{ $settings['site_name'] ?? 'MotoRace' }}<span class="text-primary">{{ isset($settings['site_name']) ? '' : 'Pro' }}</span></span>
                </div>
                <p class="text-slate-400 mb-6 font-medium">{{ $settings['footer_about'] ?? 'Your premium destination for high-performance motorcycle racing components and accessories.' }}</p>
                <div class="flex gap-4">
                    @if(isset($settings['social_facebook']))
                    <a class="w-10 h-10 rounded-lg bg-white/5 hover:bg-primary transition-colors flex items-center justify-center text-white" href="{{ $settings['social_facebook'] }}">
                        <span class="material-symbols-outlined">public</span>
                    </a>
                    @endif
                    @if(isset($settings['social_youtube']))
                    <a class="w-10 h-10 rounded-lg bg-white/5 hover:bg-primary transition-colors flex items-center justify-center text-white" href="{{ $settings['social_youtube'] }}">
                        <span class="material-symbols-outlined">video_library</span>
                    </a>
                    @endif
                    @if(isset($settings['social_instagram']))
                    <a class="w-10 h-10 rounded-lg bg-white/5 hover:bg-primary transition-colors flex items-center justify-center text-white" href="{{ $settings['social_instagram'] }}">
                        <span class="material-symbols-outlined">camera</span>
                    </a>
                    @endif
                </div>
            </div>
            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-black uppercase italic mb-6 tracking-wider">Quick Links</h4>
                <ul class="space-y-4">
                    <li><a class="text-slate-400 hover:text-primary transition-colors font-bold uppercase text-xs tracking-widest" href="{{ route('products.index') }}">Our Products</a></li>
                    <li><a class="text-slate-400 hover:text-primary transition-colors font-bold uppercase text-xs tracking-widest" href="{{ route('welcome') }}#categories">Categories</a></li>
                    <li><a class="text-slate-400 hover:text-primary transition-colors font-bold uppercase text-xs tracking-widest" href="#">Warranty Info</a></li>
                </ul>
            </div>
            <!-- Empty column or more info -->
            <div></div>
            <!-- Contact & Location -->
            <div>
                <h4 class="text-white font-black uppercase italic mb-6 tracking-wider">Store Location</h4>
                <p class="text-slate-400 mb-4 font-medium flex items-start gap-2">
                    <span class="material-symbols-outlined text-primary">location_on</span>
                    {!! nl2br(e($settings['site_address'] ?? "Jl. Sirkuit Internasional No. 45\nBogor, West Java, Indonesia")) !!}
                </p>
                <p class="text-slate-400 mb-6 font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">phone_iphone</span>
                    {{ $settings['site_phone'] ?? '+62 812 3456 7890' }}
                </p>
            </div>
        </div>
        <div class="border-t border-white/5 pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-slate-500 text-sm font-medium">{{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' ' . ($settings['site_name'] ?? 'MotoRace Pro') . ' Racing Performance. All Rights Reserved.' }}</p>
            <div class="flex gap-8">
                <a class="text-slate-500 hover:text-white text-xs font-bold uppercase" href="#">Privacy Policy</a>
                <a class="text-slate-500 hover:text-white text-xs font-bold uppercase" href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    function toggleMobileMenu() {
        $('#mobile-menu').toggleClass('hidden');
        if (!$('#mobile-menu').hasClass('hidden')) {
            $('body').css('overflow', 'hidden');
        } else {
            $('body').css('overflow', 'auto');
        }
    }
</script>
@yield('scripts')
</body>
</html>

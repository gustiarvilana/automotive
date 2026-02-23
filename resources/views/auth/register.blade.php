<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>MotoRace Pro | Join the Race</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#53d22d",
                        "racing-red": "#E10600",
                        "background-light": "#f6f8f6",
                        "background-dark": "#0a0d0a",
                        "neutral-dark": "#1a2418",
                        "neutral-muted": "#a2c398",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .glass-panel {
            background: rgba(26, 36, 24, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(83, 210, 45, 0.1);
        }
        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, rgba(83, 210, 45, 0.15) 0px, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(225, 6, 0, 0.1) 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-background-dark text-white font-display selection:bg-primary/30 min-h-screen flex flex-col">
<!-- Background Layer -->
<div class="fixed inset-0 z-0">
    <div class="absolute inset-0 bg-black/60 z-10"></div>
    <div class="absolute inset-0 bg-mesh z-20"></div>
    <img alt="Sleek black motorcycle on a dark racing track" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAC-gUuT7rLSjtXyHQv-BDM9qSIz-rxX63QqNavaup_kMnoLQeoeCTSHj4NGl84p6WcYw2v8hvech_kIz6dIqoBaXh4_RcGzdsU7jaxdj9_zKBjirlhQSD2e8Gokn82vjJo2jihidb7lou_xJEULfbu5R84q-zkC9HNa4-I2D_gw5yKrs1Xays3Hx2pdCt2OTeqDh0lOqYXuiNtMdYgR47uKNHWynjGnjgAGCM5c-kYzEgLqxTAWEQHZH0FQhFsUoJvzdKzXJvIjuXX"/>
</div>
<!-- Main Content -->
<main class="relative z-30 flex-1 flex flex-col items-center justify-center p-6">
    <!-- Register Card -->
    <div class="w-full max-w-[480px] glass-panel rounded-xl p-8 md:p-12 shadow-2xl border border-white/5 my-12">
        <!-- Logo Section -->
        <div class="flex flex-col items-center gap-4 mb-10">
            <div class="bg-primary p-3 rounded-full shadow-[0_0_20px_rgba(83,210,45,0.4)]">
                <span class="material-symbols-outlined text-background-dark text-4xl font-bold">person_add</span>
            </div>
            <div class="text-center">
                <h1 class="text-3xl font-extrabold tracking-tighter uppercase italic">
                    MotoRace <span class="text-primary">Pro</span>
                </h1>
                <p class="text-neutral-muted text-sm font-medium mt-1 tracking-wider uppercase">
                    Register New Account
                </p>
            </div>
        </div>
        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf
            <!-- Name Input -->
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-neutral-muted ml-1">Full Name</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-muted group-focus-within:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </div>
                    <input name="name" value="{{ old('name') }}" required autofocus class="w-full bg-background-dark/50 border-white/10 border-2 rounded-full py-4 pl-12 pr-4 text-white placeholder:text-neutral-muted/50 focus:ring-0 focus:border-primary transition-all outline-none @error('name') border-racing-red @enderror" placeholder="John Doe" type="text"/>
                </div>
                @error('name')
                    <p class="text-racing-red text-xs font-bold mt-1 ml-4">{{ $message }}</p>
                @enderror
            </div>
            <!-- Email Input -->
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-neutral-muted ml-1">Email Address</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-muted group-focus-within:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]">mail</span>
                    </div>
                    <input name="email" value="{{ old('email') }}" required class="w-full bg-background-dark/50 border-white/10 border-2 rounded-full py-4 pl-12 pr-4 text-white placeholder:text-neutral-muted/50 focus:ring-0 focus:border-primary transition-all outline-none @error('email') border-racing-red @enderror" placeholder="john@example.com" type="email"/>
                </div>
                @error('email')
                    <p class="text-racing-red text-xs font-bold mt-1 ml-4">{{ $message }}</p>
                @enderror
            </div>
            <!-- Password Input -->
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-neutral-muted ml-1">Password</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-muted group-focus-within:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </div>
                    <input name="password" required class="w-full bg-background-dark/50 border-white/10 border-2 rounded-full py-4 pl-12 pr-4 text-white placeholder:text-neutral-muted/50 focus:ring-0 focus:border-primary transition-all outline-none @error('password') border-racing-red @enderror" placeholder="••••••••" type="password"/>
                </div>
                @error('password')
                    <p class="text-racing-red text-xs font-bold mt-1 ml-4">{{ $message }}</p>
                @enderror
            </div>
            <!-- Confirm Password Input -->
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-neutral-muted ml-1">Confirm Password</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-neutral-muted group-focus-within:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]">lock_reset</span>
                    </div>
                    <input name="password_confirmation" required class="w-full bg-background-dark/50 border-white/10 border-2 rounded-full py-4 pl-12 pr-4 text-white placeholder:text-neutral-muted/50 focus:ring-0 focus:border-primary transition-all outline-none" placeholder="••••••••" type="password"/>
                </div>
            </div>
            <!-- Register Button -->
            <button class="w-full bg-racing-red hover:bg-[#ff0700] text-white font-extrabold py-4 rounded-full shadow-lg shadow-racing-red/20 hover:shadow-racing-red/40 transition-all transform active:scale-[0.98] uppercase tracking-[0.1em] mt-4" type="submit">
                Start Racing
            </button>
        </form>
        <!-- Login Link -->
        <div class="mt-6 text-center">
            <p class="text-neutral-muted text-xs">
                Already have an account? <a href="{{ route('login') }}" class="text-primary font-bold uppercase tracking-widest hover:underline">Login instead</a>
            </p>
        </div>
        <!-- Bottom Divider -->
        <div class="mt-10 pt-6 border-t border-white/5 text-center">
            <p class="text-neutral-muted text-xs">
                Performance restricted to authorized personnel.
            </p>
        </div>
    </div>
    <!-- Footer Navigation -->
    <footer class="mt-8 flex items-center gap-6 mb-12">
        <a class="flex items-center gap-2 text-white/60 hover:text-primary transition-colors font-bold text-sm uppercase tracking-widest" href="{{ url('/') }}">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Store
        </a>
        <span class="h-1 w-1 rounded-full bg-white/20"></span>
        <a class="text-white/60 hover:text-white transition-colors font-bold text-sm uppercase tracking-widest" href="#">
            Support
        </a>
    </footer>
</main>
<!-- Aesthetic Decorative Elements -->
<div class="fixed bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary/50 to-transparent z-40"></div>
<div class="fixed top-12 left-12 z-40 hidden lg:block opacity-20">
    <span class="text-6xl font-black italic tracking-tighter select-none">PIT LANE ONLY</span>
</div>
<div class="fixed bottom-12 right-12 z-40 hidden lg:block opacity-20 text-right">
    <span class="text-6xl font-black italic tracking-tighter select-none">REV LIMITER: 18K</span>
</div>
</body>
</html>

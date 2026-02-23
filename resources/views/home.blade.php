<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>MotoRace Pro | Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ec5b13",
                        "racing-dark": "#1a0f0b",
                        "racing-card": "#261814",
                        "background-dark": "#120b08",
                    },
                    fontFamily: {
                        "display": ["Public Sans"]
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-background-dark text-white font-display">
    <nav class="bg-racing-dark border-b border-white/10 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-primary p-1 rounded text-white">
                    <span class="material-symbols-outlined text-xl">speed</span>
                </div>
                <span class="text-xl font-black uppercase italic">MotoRace<span class="text-primary">Pro</span></span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-slate-400">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold uppercase tracking-widest text-primary hover:text-white transition-colors">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-black uppercase italic tracking-tighter">Command <span class="text-primary">Center</span></h1>
                <p class="text-slate-400">Welcome back, racer. Your system is primed for performance.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-racing-card p-6 rounded-xl border border-white/5">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-primary text-3xl">shopping_cart</span>
                        <span class="text-xs font-bold text-slate-500 uppercase">Total Orders</span>
                    </div>
                    <div class="text-4xl font-black italic">12</div>
                </div>
                <div class="bg-racing-card p-6 rounded-xl border border-white/5">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-primary text-3xl">favorite</span>
                        <span class="text-xs font-bold text-slate-500 uppercase">Wishlist</span>
                    </div>
                    <div class="text-4xl font-black italic">5</div>
                </div>
                <div class="bg-racing-card p-6 rounded-xl border border-white/5">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-primary text-3xl">account_circle</span>
                        <span class="text-xs font-bold text-slate-500 uppercase">Profile Status</span>
                    </div>
                    <div class="text-sm font-bold text-[#53d22d] uppercase">Verified Member</div>
                </div>
            </div>

            <div class="bg-racing-card rounded-xl border border-white/5 overflow-hidden">
                <div class="p-6 border-b border-white/5">
                    <h2 class="text-xl font-bold uppercase italic tracking-tight">Recent Activity</h2>
                </div>
                <div class="p-6">
                    @if (session('status'))
                        <div class="bg-[#53d22d]/10 border border-[#53d22d]/20 text-[#53d22d] px-4 py-2 rounded mb-4 text-sm font-bold">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded bg-primary/20 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined">login</span>
                                </div>
                                <div>
                                    <p class="font-bold text-sm">Successful Session Ignite</p>
                                    <p class="text-xs text-slate-500">Just now</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold uppercase py-1 px-2 bg-[#53d22d]/10 text-[#53d22d] rounded">Success</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="mt-12 py-8 border-t border-white/5 text-center">
        <p class="text-slate-500 text-xs font-medium">© 2024 MotoRace Pro Dashboard. Keep Pushing the Limit.</p>
    </footer>
</body>
</html>

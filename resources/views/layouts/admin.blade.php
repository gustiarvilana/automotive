<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MotoRace Pro') }} - Admin Panel</title>
    
    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#E10600",
                        "primary-dark": "#b30500",
                        "background-light": "#f3f4f6",
                        "sidebar-bg": "#ffffff",
                        "card-bg": "#ffffff",
                        "text-main": "#1e293b",
                        "text-muted": "#64748b"
                    },
                    fontFamily: {
                        "display": ["Public Sans", "sans-serif"],
                        "sans": ["Public Sans", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "2xl": "1rem" },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Public Sans', sans-serif; }
        .sidebar-active {
            background-color: #FEF2F2;
            color: #E10600;
            border-right: 3px solid #E10600;
        }::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-background-light text-text-main antialiased h-screen overflow-hidden flex">
    
    <!-- Sidebar -->
    <aside class="w-64 h-full bg-sidebar-bg border-r border-slate-200 flex flex-col flex-shrink-0 z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <div class="bg-primary p-1.5 rounded-lg text-white">
                    <span class="material-symbols-outlined text-2xl">sports_motorsports</span>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter uppercase italic text-slate-900 block leading-none">Moto<span class="text-primary">Race</span></span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Admin Panel</span>
                </div>
            </div>
        </div>
        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
            <a class="flex items-center gap-3 px-3 py-3 text-sm font-semibold rounded-lg transition-colors group {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined {{ request()->routeIs('admin.dashboard') ? '' : 'text-slate-400 group-hover:text-primary' }}">dashboard</span>
                Dashboard
            </a>
            
            <div class="px-3 pt-4 pb-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Content Management</p>
            </div>
            
            <a class="flex items-center gap-3 px-3 py-3 text-sm font-semibold rounded-lg transition-colors group {{ request()->routeIs('admin.products.*') ? 'sidebar-active' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}" href="{{ route('admin.products.index') }}">
                <span class="material-symbols-outlined {{ request()->routeIs('admin.products.*') ? '' : 'text-slate-400 group-hover:text-primary' }}">inventory_2</span>
                Products
            </a>
            
            <a class="flex items-center gap-3 px-3 py-3 text-sm font-semibold rounded-lg transition-colors group {{ request()->routeIs('admin.categories.*') ? 'sidebar-active' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}" href="{{ route('admin.categories.index') }}">
                <span class="material-symbols-outlined {{ request()->routeIs('admin.categories.*') ? '' : 'text-slate-400 group-hover:text-primary' }}">category</span>
                Categories
            </a>

            <a class="flex items-center gap-3 px-3 py-3 text-sm font-semibold rounded-lg transition-colors group {{ request()->routeIs('admin.testimonials.*') ? 'sidebar-active' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}" href="{{ route('admin.testimonials.index') }}">
                <span class="material-symbols-outlined {{ request()->routeIs('admin.testimonials.*') ? '' : 'text-slate-400 group-hover:text-primary' }}">reviews</span>
                Testimonials
            </a>
            
            <div class="px-3 pt-4 pb-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">System</p>
            </div>
            
            <a class="flex items-center gap-3 px-3 py-3 text-sm font-semibold rounded-lg transition-colors group {{ request()->routeIs('admin.settings.*') ? 'sidebar-active' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}" href="{{ route('admin.settings.index') }}">
                <span class="material-symbols-outlined {{ request()->routeIs('admin.settings.*') ? '' : 'text-slate-400 group-hover:text-primary' }}">settings</span>
                Settings
            </a>
            
            <a class="flex items-center gap-3 px-3 py-3 text-sm font-semibold rounded-lg transition-colors group {{ request()->routeIs('admin.users.*') ? 'sidebar-active' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}" href="{{ route('admin.users.index') }}">
                <span class="material-symbols-outlined {{ request()->routeIs('admin.users.*') ? '' : 'text-slate-400 group-hover:text-primary' }}">group</span>
                Users
            </a>
        </nav>
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden">
                    <img alt="Admin" class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=E10600&color=fff"/>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-primary">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 h-full overflow-y-auto bg-slate-50 relative">
        @yield('content')
    </main>

    <!-- Generic Modal -->
    <div id="adminModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">
                                Modal Title
                            </h3>
                            <div class="mt-2" id="modalContent">
                                <!-- Dynamic Content -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" id="modalSave" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">
                        Save
                    </button>
                    <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>

@extends('layouts.admin')

@section('content')
<header class="bg-white border-b border-slate-200 sticky top-0 z-10 px-8 py-5 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
        <p class="text-sm text-slate-500">Overview of your system performance.</p>
    </div>
</header>

<div class="p-8 max-w-7xl mx-auto space-y-8">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                <span class="material-symbols-outlined text-2xl">inventory_2</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Total Products</p>
                <h3 class="text-2xl font-bold text-slate-900">{{ $stats['products'] }}</h3>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                <span class="material-symbols-outlined text-2xl">category</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Categories</p>
                <h3 class="text-2xl font-bold text-slate-900">{{ $stats['categories'] }}</h3>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                <span class="material-symbols-outlined text-2xl">group</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Users</p>
                <h3 class="text-2xl font-bold text-slate-900">{{ $stats['users'] }}</h3>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                <span class="material-symbols-outlined text-2xl">reviews</span>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Testimonials</p>
                <h3 class="text-2xl font-bold text-slate-900">{{ $stats['testimonials'] }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Products -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Recent Products</h3>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-primary font-bold hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($recentProducts as $product)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">
                            <span class="material-symbols-outlined">image</span>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900 truncate">{{ $product->name }}</p>
                        <p class="text-xs text-slate-500">{{ $product->category->name ?? 'Uncategorized' }}</p>
                    </div>
                    <span class="text-sm font-bold text-slate-700">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">New Users</h3>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-primary font-bold hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($recentUsers as $user)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=E10600&color=fff" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900 truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $user->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

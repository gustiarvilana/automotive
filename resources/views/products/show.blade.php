@extends('layouts.app')

@section('title', $product->name . ' | ' . ($settings['site_name'] ?? 'MotoRace Pro'))

@section('content')
<main class="max-w-7xl mx-auto px-4 md:px-10 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Left Column: Product Media -->
        <div class="lg:col-span-7 space-y-8">
            <!-- Main Image -->
            <div class="relative aspect-square rounded-3xl overflow-hidden bg-racing-card group border border-white/5 shadow-2xl">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ $product->image ? Storage::url($product->image) : 'https://via.placeholder.com/800' }}" alt="{{ $product->name }}">
                <div class="absolute top-6 left-6 flex flex-col gap-3">
                    <span class="bg-primary text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-xl flex items-center gap-2 shadow-2xl italic">
                        <span class="material-symbols-outlined text-sm">verified</span> Verified Product
                    </span>
                    <span class="bg-black/60 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-xl flex items-center gap-2 italic">
                        <span class="material-symbols-outlined text-sm">workspace_premium</span> Racing Grade
                    </span>
                </div>
            </div>

            <!-- Technical Specs Table (Simulated for Now) -->
            <div class="bg-racing-card p-8 rounded-3xl border border-white/5 shadow-xl">
                <div class="flex items-center gap-3 mb-8">
                    <span class="material-symbols-outlined text-primary text-3xl">engineering</span>
                    <h3 class="text-xl font-black uppercase tracking-tight text-white italic">Technical Specifications</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-4">
                    <div class="flex justify-between py-4 border-b border-white/5">
                        <span class="text-slate-500 font-bold uppercase text-[10px] tracking-widest">Brand</span>
                        <span class="font-black text-sm text-white italic tracking-tighter uppercase">Genuine Parts</span>
                    </div>
                    <div class="flex justify-between py-4 border-b border-white/5">
                        <span class="text-slate-500 font-bold uppercase text-[10px] tracking-widest">Category</span>
                        <span class="font-black text-sm text-white italic tracking-tighter uppercase">{{ $product->category->name ?? 'General' }}</span>
                    </div>
                    <div class="flex justify-between py-4 border-b border-white/5">
                        <span class="text-slate-500 font-bold uppercase text-[10px] tracking-widest">Model SKU</span>
                        <span class="font-black text-sm text-white italic tracking-tighter uppercase">{{ $product->sku }}</span>
                    </div>
                    <div class="flex justify-between py-4 border-b border-white/5">
                        <span class="text-slate-500 font-bold uppercase text-[10px] tracking-widest">Status</span>
                        <span class="font-black text-sm text-green-500 italic tracking-tighter uppercase">In Stock</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Conversion Sidebar -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 space-y-8">
                <!-- Main Product Info -->
                <div class="bg-racing-card p-10 rounded-[2.5rem] border border-white/5 shadow-2xl relative overflow-hidden">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="bg-primary/10 text-primary text-[10px] font-black px-3 py-1 rounded-lg border border-primary/20 uppercase tracking-widest">Performance</span>
                            <span class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] italic">#{{ $product->sku }}</span>
                        </div>
                        
                        <h2 class="text-5xl font-black italic tracking-tighter leading-[0.85] uppercase text-white mb-8">
                            {{ $product->name }}
                        </h2>

                        <div class="flex items-center gap-4 mb-10">
                            <div class="flex text-[#FFC107]">
                                @for($i = 0; $i < 5; $i++)
                                    <span class="material-symbols-outlined {{ $i < floor($product->rating) ? 'filled-icon' : '' }} text-lg">star</span>
                                @endfor
                            </div>
                            <span class="text-sm font-black text-white italic tracking-widest">{{ number_format($product->rating, 1) }} RATING</span>
                        </div>

                        <div class="mb-12">
                            <p class="text-sm font-black text-slate-500 uppercase tracking-widest mb-2 italic">Special Price</p>
                            <p class="text-6xl font-black text-primary tracking-tighter italic">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>

                        <!-- Add to Cart & Buy -->
                        <div class="space-y-4">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['site_phone'] ?? '6281234567890') }}?text=Halo, saya tertarik dengan produk {{ $product->name }}" target="_blank" class="w-full py-6 rounded-2xl bg-primary text-white font-black text-xl uppercase italic tracking-widest shadow-2xl shadow-primary/40 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 group">
                                <span class="material-symbols-outlined group-hover:animate-bounce">chat</span>
                                Order via WhatsApp
                            </a>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center gap-3 p-4 rounded-2xl bg-white/5 border border-white/5">
                                    <span class="material-symbols-outlined text-primary text-2xl">verified_user</span>
                                    <div>
                                        <p class="text-[10px] font-black uppercase text-primary leading-none mb-1">Warranty</p>
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">1 Year Official</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-4 rounded-2xl bg-white/5 border border-white/5">
                                    <span class="material-symbols-outlined text-primary text-2xl">local_shipping</span>
                                    <div>
                                        <p class="text-[10px] font-black uppercase text-primary leading-none mb-1">Shipping</p>
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">Nationwide</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="bg-racing-card p-10 rounded-[2.5rem] border border-white/5 shadow-xl">
                    <h4 class="text-sm font-black uppercase tracking-[0.2em] text-white mb-6 italic border-b border-white/5 pb-4">Product Overview</h4>
                    <p class="text-slate-400 text-sm leading-relaxed font-medium">
                        Elevate your racing performance with our premium {{ $product->name }}. Precision engineered for maximum speed and uncompromising control on the track.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

<div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($products as $product)
    <div class="group relative flex flex-col rounded-2xl bg-racing-card border border-white/5 transition-all hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/20 hover:border-primary/30 overflow-hidden">
        @if($product->created_at->diffInDays() < 7)
        <div class="absolute top-4 left-4 z-10">
            <span class="bg-primary text-white text-[10px] font-black uppercase tracking-tighter px-3 py-1 rounded-lg shadow-lg">New Arrival</span>
        </div>
        @endif
        
        <a href="{{ route('products.show', $product->slug) }}" class="relative aspect-square overflow-hidden bg-black/20 block">
            <img class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ $product->image ? Storage::url($product->image) : 'https://via.placeholder.com/400' }}" alt="{{ $product->name }}">
            <div class="absolute inset-0 bg-gradient-to-t from-racing-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                <span class="bg-primary text-white px-6 py-2.5 rounded-xl font-black uppercase tracking-widest text-xs shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform italic">View Details</span>
            </div>
        </a>

        <div class="flex flex-col p-6">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] italic">{{ $product->category->name ?? 'General' }}</span>
                <div class="flex items-center gap-1 text-primary">
                    <span class="material-symbols-outlined text-sm filled-icon">star</span>
                    <span class="text-xs font-black text-white">{{ number_format($product->rating, 1) }}</span>
                </div>
            </div>
            <h3 class="mb-5 text-lg font-black leading-tight text-white group-hover:text-primary transition-colors uppercase italic tracking-tighter">{{ $product->name }}</h3>
            
            <div class="mt-auto flex items-center justify-between">
                <span class="text-2xl font-black text-primary italic tracking-tighter">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['site_phone'] ?? '6281234567890') }}?text=Halo, saya tertarik dengan produk {{ $product->name }}" target="_blank" class="rounded-xl bg-white/5 p-3 text-slate-400 hover:bg-primary hover:text-white transition-all shadow-lg border border-white/5">
                    <span class="material-symbols-outlined text-lg">chat</span>
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <div class="bg-white/5 rounded-3xl p-12 border border-white/5 inline-block">
            <span class="material-symbols-outlined text-6xl text-slate-700 mb-4 block">inventory_2</span>
            <p class="text-slate-600 font-bold uppercase tracking-widest italic">No parts found matching your selection.</p>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-20">
    {{ $products->appends(request()->query())->links('vendor.pagination.tailwind') }}
</div>

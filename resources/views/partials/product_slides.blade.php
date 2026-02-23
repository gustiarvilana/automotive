@foreach($featuredProducts as $product)
<div class="px-3">
    <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm product-card bg-white dark:bg-racing-card">
        <a href="{{ route('products.show', $product->slug) }}" class="position-relative d-block ratio ratio-1x1 overflow-hidden bg-light">
            <img alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover transition-all" src="{{ $product->image ? Storage::url($product->image) : 'https://via.placeholder.com/400' }}"/>
            @if($product->created_at->diffInDays() < 7)
            <div class="position-absolute top-0 start-0 m-3">
                <span class="badge bg-primary-custom text-white fw-black text-uppercase small">Produk Baru</span>
            </div>
            @endif
        </a>
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h5 class="card-title fw-bold text-uppercase italic mb-0">
                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark dark:text-white transition-all product-title-link">{{ $product->name }}</a>
                </h5>
                <div class="d-flex align-items-center text-warning">
                    <span class="material-symbols-outlined fs-6 filled-icon">star</span>
                    <span class="small fw-bold ms-1 text-dark dark:text-white">{{ number_format($product->rating, 1) }}</span>
                </div>
            </div>
            <p class="text-primary-custom fs-4 fw-black mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-light w-100 py-2 fw-bold small text-uppercase rounded-3">Detail</a>
                </div>
                <div class="col-6">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['site_phone'] ?? '6281234567890') }}?text=Halo, saya tertarik dengan produk {{ $product->name }}" class="btn btn-success w-100 py-2 fw-bold small text-uppercase rounded-3 d-flex align-items-center justify-content-center gap-1" style="background-color: #25D366; border-color: #25D366;">
                        <span class="material-symbols-outlined fs-6">chat</span> WA
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

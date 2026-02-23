@foreach($categories as $category)
<div class="px-3">
    <div class="position-relative overflow-hidden rounded-4 border border-white border-opacity-10 bg-racing-card shadow-lg transition-all category-card">
        <img src="{{ $category->image ? Storage::url($category->image) : 'https://via.placeholder.com/400x500' }}" alt="{{ $category->name }}" class="w-100 h-100 object-fit-cover opacity-50 transition-all hover-opacity-100">
        <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(transparent, rgba(18, 11, 8, 0.9));">
            <h4 class="text-white fw-black text-uppercase italic tracking-tighter fs-3 mb-1">{{ $category->name }}</h4>
            <p class="text-secondary small fw-bold text-uppercase tracking-widest mb-0">{{ $category->products_count ?? $category->products()->count() }} Produk</p>
            <a href="{{ route('products.index', ['categories[]' => $category->id]) }}" class="mt-3 btn btn-link p-0 text-primary-custom fw-black text-uppercase tracking-widest small text-decoration-none italic d-flex align-items-center gap-1">
                Lihat Koleksi <span class="material-symbols-outlined fs-6">arrow_forward</span>
            </a>
        </div>
    </div>
</div>
@endforeach

@extends('layouts.app')

@section('title', 'All Products | ' . ($settings['site_name'] ?? 'MotoRace Pro'))

@section('content')
<main class="mx-auto flex w-full max-w-7xl grow flex-col px-4 py-12 md:px-8 lg:flex-row lg:gap-8">
    <!-- Sidebar / Filters -->
    <aside class="w-full lg:w-64 flex-shrink-0 space-y-8">
        <div class="lg:sticky lg:top-24">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-black uppercase tracking-tight text-slate-900 italic">Filters</h3>
                <button type="button" onclick="clearFilters()" class="text-xs font-bold text-primary hover:underline uppercase tracking-widest">Clear All</button>
            </div>

            <!-- Search -->
            <div class="py-6 border-t border-slate-200">
                <h4 class="mb-4 text-xs font-black uppercase tracking-widest text-slate-400">Search</h4>
                <div class="relative">
                    <input type="text" id="search-input" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-4 pr-10 text-sm text-slate-900 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Search products...">
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                </div>
            </div>

            <!-- Category Section -->
            <div class="border-t border-slate-200 py-6">
                <h4 class="mb-4 text-xs font-black uppercase tracking-widest text-slate-400">Category</h4>
                <div id="category-filter-list" class="space-y-3 max-h-[280px] overflow-hidden transition-all duration-500 relative">
                    @foreach($categories as $category)
                    <label class="flex items-center justify-between group cursor-pointer">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="category-filter h-5 w-5 rounded border-slate-300 bg-slate-50 text-primary focus:ring-primary transition-all">
                            <span class="text-sm font-bold text-slate-600 group-hover:text-primary transition-colors tracking-tight uppercase">{{ $category->name }}</span>
                        </div>
                        <span class="text-[10px] font-black bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full group-hover:bg-primary/10 group-hover:text-primary transition-all">{{ $category->products_count }}</span>
                    </label>
                    @endforeach
                    <div id="category-gradient" class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
                </div>
                @if($categories->count() > 6)
                <button type="button" id="toggle-categories" class="mt-4 text-[10px] font-black uppercase tracking-widest text-primary hover:underline flex items-center gap-1">
                    Show More <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
                @endif
            </div>

            <!-- Price Range -->
            <div class="border-t border-slate-200 py-6">
                <h4 class="mb-4 text-xs font-black uppercase tracking-widest text-slate-400">Batas Harga</h4>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-2">
                        <div class="relative">
                            <input type="text" id="min-price" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all text-center" placeholder="Rp MIN">
                        </div>
                        <div class="relative">
                            <input type="text" id="max-price" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all text-center" placeholder="Rp MAX">
                        </div>
                    </div>
                    <button type="button" onclick="fetchProducts()" class="w-full bg-primary hover:bg-primary/80 text-white font-black py-3 rounded-xl uppercase italic tracking-wider text-sm transition-all shadow-lg shadow-primary/20">
                        PAKAI
                    </button>
                    <div class="flex items-center justify-between font-mono text-[10px] font-black text-slate-400 px-1">
                        <span id="min-display">Rp 0</span>
                        <span>—</span>
                        <span id="max-display">Rp 50.000.000</span>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Product Area -->
    <div class="flex-1">
        <!-- Toolbar -->
        <div class="mb-12 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 italic">
                    <a href="{{ route('welcome') }}" class="hover:text-primary transition-colors">Home</a>
                    <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                    <span class="text-primary">All Products</span>
                </div>
                <h1 class="text-4xl font-black uppercase tracking-tighter text-slate-900 italic">Racing <span class="text-primary">Catalog</span></h1>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Sort:</span>
                    <select id="sort-select" class="rounded-xl border-slate-200 bg-slate-50 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-primary/50 focus:border-primary py-2.5 px-4 pr-10 transition-all uppercase tracking-tighter">
                        <option value="top_rated">Top Rated</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="newest">Newest Arrival</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Product Grid Container -->
        <div id="product-list">
            @include('products.partials.list')
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    let filterTimeout;

    function formatNumber(num) {
        return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
    }

    function fetchProducts() {
        const categories = $('.category-filter:checked').map(function() { return $(this).val(); }).get();
        const minPrice = $('#min-price').val().replace(/[^0-9]/g, '');
        const maxPrice = $('#max-price').val().replace(/[^0-9]/g, '') || 50000000;
        const sort = $('#sort-select').val();
        const search = $('#search-input').val();

        $('#product-list').addClass('opacity-50 pointer-events-none transition-opacity duration-300');

        $.ajax({
            url: "{{ route('products.index') }}",
            data: {
                categories: categories,
                min_price: minPrice,
                max_price: maxPrice,
                sort: sort,
                search: search
            },
            success: function(response) {
                $('#product-list').html(response).removeClass('opacity-50 pointer-events-none');
                $('#min-display').text('Rp ' + formatNumber(minPrice || 0));
                $('#max-display').text('Rp ' + formatNumber(maxPrice));
            }
        });
    }

    function clearFilters() {
        $('.category-filter').prop('checked', false);
        $('#min-price').val('');
        $('#max-price').val('');
        $('#min-display').text('Rp 0');
        $('#max-display').text('Rp 50.000.000');
        $('#search-input').val('');
        $('#sort-select').val('top_rated');
        fetchProducts();
    }

    $(document).ready(function() {
        // Toggle Categories
        let categoriesExpanded = false;
        $('#toggle-categories').on('click', function() {
            categoriesExpanded = !categoriesExpanded;
            if (categoriesExpanded) {
                $('#category-filter-list').css('max-height', 'none');
                $('#category-gradient').addClass('hidden');
                $(this).html('Show Less <span class="material-symbols-outlined text-sm">expand_less</span>');
            } else {
                $('#category-filter-list').css('max-height', '280px');
                $('#category-gradient').removeClass('hidden');
                $(this).html('Show More <span class="material-symbols-outlined text-sm">expand_more</span>');
            }
        });

        $('.category-filter, #sort-select').on('change', fetchProducts);
        
        $('#min-price, #max-price').on('input', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            $(this).val(formatNumber(val));
        });

        $('#search-input').on('keyup', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(fetchProducts, 500);
        });

        // Pagination AJAX
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            
            $.ajax({
                url: url,
                data: {
                    categories: $('.category-filter:checked').map(function() { return $(this).val(); }).get(),
                    max_price: $('#price-range').val(),
                    sort: $('#sort-select').val(),
                    search: $('#search-input').val()
                },
                success: function(response) {
                    $('#product-list').html(response);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });
    });
</script>
@endsection

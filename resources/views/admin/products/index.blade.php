@extends('layouts.admin')

@section('content')
<header class="bg-white border-b border-slate-200 sticky top-0 z-10 px-8 py-5 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Products</h1>
        <p class="text-sm text-slate-500">Manage your product inventory.</p>
    </div>
    <button onclick="openModal('Add New Product', '{{ route('admin.products.create') }}')" class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white bg-primary rounded-lg hover:bg-primary-dark shadow-lg shadow-primary/30 transition-colors">
        <span class="material-symbols-outlined text-lg">add</span>
        Add New Product
    </button>
</header>

<div class="p-8 max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                        <th class="px-6 py-4">Product Details</th>
                        <th class="px-6 py-4">Price (IDR)</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-content" class="divide-y divide-slate-100">
                    @include('admin.products.partials.table')
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fetchPage(url) {
        $('#table-content').addClass('opacity-50 pointer-events-none');
        $.get(url, function(data) {
            $('#table-content').html(data);
            $('#table-content').removeClass('opacity-50 pointer-events-none');
        });
    }

    function reloadTable() {
        fetchPage("{{ route('admin.products.index') }}");
    }

    // Override generic deleteItem refresh
    window.refreshTable = reloadTable;
</script>
@endpush

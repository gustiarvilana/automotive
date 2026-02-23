@foreach($products as $product)
<tr class="hover:bg-slate-50 transition-colors">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg overflow-hidden border border-slate-100 bg-slate-50">
                <img src="{{ $product->image ? Storage::url($product->image) : 'https://via.placeholder.com/40' }}" class="w-full h-full object-cover">
            </div>
            <div>
                <p class="font-bold text-slate-900 text-sm">{{ $product->name }}</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $product->sku }}</p>
            </div>
        </div>
    </td>
    <td class="px-6 py-4">
        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 uppercase tracking-tighter">
            {{ $product->category->name ?? 'Uncategorized' }}
        </span>
    </td>
    <td class="px-6 py-4 font-bold text-slate-900 text-sm">
        Rp {{ number_format($product->price, 0, ',', '.') }}
    </td>
    <td class="px-6 py-4">
        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $product->status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
            {{ $product->status ? 'Active' : 'Inactive' }}
        </span>
    </td>
    <td class="px-6 py-4 text-right">
        <div class="flex justify-end gap-2">
            <button onclick="editProduct({{ $product->id }})" class="p-2 text-slate-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-xl">edit_note</span>
            </button>
            <button onclick="deleteProduct({{ $product->id }})" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined text-xl">delete</span>
            </button>
        </div>
    </td>
</tr>
@endforeach

@if($products->hasPages())
<tr id="pagination-row">
    <td colspan="5" class="px-6 py-4 border-t border-slate-100">
        <div class="flex justify-center">
            {!! $products->links('vendor.pagination.tailwind_ajax') !!}
        </div>
    </td>
</tr>
@endif

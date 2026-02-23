@foreach($categories as $category)
<tr class="hover:bg-slate-50 transition-colors text-sm">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg overflow-hidden border border-slate-100 bg-slate-50">
                <img src="{{ $category->image ? Storage::url($category->image) : 'https://via.placeholder.com/40x40?text=No+Img' }}" class="w-full h-full object-cover">
            </div>
            <div>
                <p class="font-bold text-slate-900 leading-none">{{ $category->name }}</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">{{ $category->slug }}</p>
            </div>
        </div>
    </td>
    <td class="px-6 py-4">
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-primary/10 text-primary">
            {{ $category->products()->count() }} Products
        </span>
    </td>
    <td class="px-6 py-4 text-right">
        <div class="flex justify-end gap-2">
            <button onclick="openModal('Edit Category', '{{ route('admin.categories.edit', $category->id) }}')" class="p-2 text-slate-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-xl">edit_note</span>
            </button>
            <button onclick="deleteItem('{{ route('admin.categories.destroy', $category->id) }}')" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined text-xl">delete</span>
            </button>
        </div>
    </td>
</tr>
@endforeach

@if($categories->hasPages())
<tr id="pagination-row">
    <td colspan="3" class="px-6 py-4 border-t border-slate-100">
        <div class="flex justify-center">
            {!! $categories->links('vendor.pagination.tailwind_ajax') !!}
        </div>
    </td>
</tr>
@endif

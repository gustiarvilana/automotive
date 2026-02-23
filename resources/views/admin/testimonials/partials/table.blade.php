@foreach($testimonials as $testimonial)
<tr class="hover:bg-slate-50 transition-colors text-sm">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full overflow-hidden border border-slate-100 bg-slate-50">
                <img src="{{ $testimonial->image ? Storage::url($testimonial->image) : 'https://ui-avatars.com/api/?name='.urlencode($testimonial->name).'&background=E10600&color=fff' }}" class="w-full h-full object-cover">
            </div>
            <div>
                <p class="font-bold text-slate-900 leading-none">{{ $testimonial->name }}</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">{{ $testimonial->role }}</p>
            </div>
        </div>
    </td>
    <td class="px-6 py-4">
        <p class="text-slate-600 line-clamp-2 max-w-xs text-xs italic">"{{ $testimonial->message }}"</p>
    </td>
    <td class="px-6 py-4">
        <div class="flex items-center text-amber-400 gap-0.5">
            @for($i=0; $i<5; $i++)
                <span class="material-symbols-outlined text-[14px] {{ $i < $testimonial->rating ? 'filled-icon' : '' }}">star</span>
            @endfor
        </div>
    </td>
    <td class="px-6 py-4 text-right">
        <div class="flex justify-end gap-2">
            <button onclick="openModal('Edit Testimonial', '{{ route('admin.testimonials.edit', $testimonial->id) }}')" class="p-2 text-slate-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-xl">edit_note</span>
            </button>
            <button onclick="deleteItem('{{ route('admin.testimonials.destroy', $testimonial->id) }}')" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined text-xl">delete</span>
            </button>
        </div>
    </td>
</tr>
@endforeach

@if($testimonials->hasPages())
<tr id="pagination-row">
    <td colspan="4" class="px-6 py-4 border-t border-slate-100">
        <div class="flex justify-center">
            {!! $testimonials->links('vendor.pagination.tailwind_ajax') !!}
        </div>
    </td>
</tr>
@endif

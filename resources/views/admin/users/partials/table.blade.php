@foreach($users as $user)
<tr class="hover:bg-slate-50 transition-colors text-sm">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full overflow-hidden border border-slate-100 bg-slate-50">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=E10600&color=fff" class="w-full h-full object-cover">
            </div>
            <div>
                <p class="font-bold text-slate-900 leading-none">{{ $user->name }}</p>
                <p class="text-[10px] text-slate-400 font-bold mt-1">{{ $user->email }}</p>
            </div>
        </div>
    </td>
    <td class="px-6 py-4">
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 text-slate-600">
            {{ $user->created_at->format('M d, Y') }}
        </span>
    </td>
    <td class="px-6 py-4 text-right">
        <div class="flex justify-end gap-2">
            <button onclick="openModal('Edit User', '{{ route('admin.users.edit', $user->id) }}')" class="p-2 text-slate-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-xl">manage_accounts</span>
            </button>
            @if($user->id !== auth()->id())
            <button onclick="deleteItem('{{ route('admin.users.destroy', $user->id) }}')" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined text-xl">person_remove</span>
            </button>
            @endif
        </div>
    </td>
</tr>
@endforeach

@if($users->hasPages())
<tr id="pagination-row">
    <td colspan="3" class="px-6 py-4 border-t border-slate-100">
        <div class="flex justify-center">
            {!! $users->links('vendor.pagination.tailwind_ajax') !!}
        </div>
    </td>
</tr>
@endif

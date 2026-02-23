<form action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
    @csrf
    @if(isset($user))
        @method('PUT')
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Name</label>
            <input type="text" name="name" value="{{ $user->name ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ $user->email ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
            <input type="password" name="password" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" {{ isset($user) ? '' : 'required' }}>
            @if(isset($user))
                <p class="text-xs text-slate-400 mt-1">Leave blank to keep current password.</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" {{ isset($user) ? '' : 'required' }}>
        </div>
    </div>
</form>

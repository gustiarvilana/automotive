<form action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($category))
        @method('PUT')
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Category Name</label>
            <input type="text" name="name" value="{{ $category->name ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Image</label>
            @if(isset($category) && $category->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($category->image) }}" class="h-20 w-20 object-cover rounded-lg border border-slate-200">
                </div>
            @endif
            <input type="file" name="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
        </div>
    </div>
</form>

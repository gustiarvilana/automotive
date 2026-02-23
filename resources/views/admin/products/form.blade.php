<form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product))
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="col-span-2">
            <label class="block text-sm font-bold text-slate-700 mb-2">Product Name</label>
            <input type="text" name="name" value="{{ $product->name ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">SKU</label>
            <input type="text" name="sku" value="{{ $product->sku ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Price</label>
            <input type="number" name="price" value="{{ $product->price ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Category</label>
            <select name="category_id" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (isset($product) && $product->category_id == $category->id) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Rating (0-5)</label>
            <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ $product->rating ?? '5.0' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
        </div>
        
        <div class="col-span-2">
            <label class="block text-sm font-bold text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">{{ $product->description ?? '' }}</textarea>
        </div>

        <div class="col-span-2">
            <div class="flex items-center gap-2">
                <input type="checkbox" name="status" value="1" id="status" class="rounded border-slate-300 text-primary focus:ring-primary" {{ (!isset($product) || $product->status) ? 'checked' : '' }}>
                <label for="status" class="text-sm font-bold text-slate-700">Active (Visible)</label>
            </div>
        </div>

        <div class="col-span-2">
            <label class="block text-sm font-bold text-slate-700 mb-2">Image</label>
            @if(isset($product) && $product->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($product->image) }}" class="h-20 w-20 object-cover rounded-lg border border-slate-200">
                </div>
            @endif
            <input type="file" name="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
        </div>
    </div>
</form>

<form action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial->id) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($testimonial))
        @method('PUT')
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Name</label>
            <input type="text" name="name" value="{{ $testimonial->name ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Role / Title</label>
            <input type="text" name="role" value="{{ $testimonial->role ?? '' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Message</label>
            <textarea name="message" rows="3" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>{{ $testimonial->message ?? '' }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Rating (1-5)</label>
            <input type="number" min="1" max="5" name="rating" value="{{ $testimonial->rating ?? '5' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Photo</label>
            @if(isset($testimonial) && $testimonial->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($testimonial->image) }}" class="h-20 w-20 object-cover rounded-full border border-slate-200">
                </div>
            @endif
            <input type="file" name="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
        </div>
    </div>
</form>

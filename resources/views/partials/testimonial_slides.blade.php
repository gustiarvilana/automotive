@foreach($testimonials as $index => $testimonial)
<div class="px-3 py-4">
    <div class="card h-100 border-0 rounded-4 p-4 p-md-5 position-relative shadow-sm transition-all testimonial-card {{ $index === 1 ? 'border-2 border-primary-custom bg-light shadow-lg' : 'bg-racing-card text-white' }}" style="{{ $index === 1 ? 'background-color: rgba(236, 91, 19, 0.05) !important; border: 2px solid var(--primary-color) !important;' : '' }}">
        <span class="material-symbols-outlined text-primary-custom display-1 position-absolute top-0 start-0 opacity-25 mt-n3 ms-n3" style="font-size: 5rem;">format_quote</span>
        
        <div class="d-flex align-items-center text-warning mb-4 position-relative z-index-1">
            @for($i = 0; $i < 5; $i++)
                <span class="material-symbols-outlined {{ $i < floor($testimonial->rating) ? 'filled-icon' : '' }}">star</span>
            @endfor
        </div>
        
        <p class="fs-5 italic mb-5 leading-relaxed position-relative z-index-1 {{ $index === 1 ? 'text-dark fw-medium' : 'text-secondary opacity-75' }}">
            "{{ $testimonial->message }}"
        </p>
        
        <div class="d-flex align-items-center gap-3 mt-auto position-relative z-index-1">
            <div class="rounded-circle overflow-hidden border border-primary-custom border-opacity-25 bg-secondary d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                <img src="{{ $testimonial->image ? Storage::url($testimonial->image) : 'https://ui-avatars.com/api/?name='.urlencode($testimonial->name).'&background=ec5b13&color=fff' }}" alt="{{ $testimonial->name }}" class="w-100 h-100 object-fit-cover">
            </div>
            <div>
                <h5 class="fw-black text-uppercase italic m-0 tracking-tighter {{ $index === 1 ? 'text-dark' : 'text-white' }} small">{{ $testimonial->name }}</h5>
                <p class="{{ $index === 1 ? 'text-primary-custom' : 'text-secondary' }} text-uppercase fw-black tracking-widest mb-0" style="font-size: 10px;">{{ $testimonial->role }}</p>
            </div>
        </div>
    </div>
</div>
@endforeach

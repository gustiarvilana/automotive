@extends('layouts.admin')

@section('content')
<header class="bg-white border-b border-slate-200 sticky top-0 z-10 px-8 py-5 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-primary transition-colors">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <span class="text-slate-900 text-sm font-semibold">General Settings</span>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.dashboard') }}" class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-sm hover:brightness-110 transition-all flex items-center gap-2 shadow-sm shadow-primary/20">
            <span class="material-symbols-outlined text-sm">admin_panel_settings</span>
            Admin Panel
        </a>
    </div>
</header>

<div class="flex-1 overflow-y-auto p-8 bg-slate-50">
    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">General Settings</h2>
            <p class="text-slate-500 mt-1">Configure your store's identity, hero section, and search visibility.</p>
        </div>

        <div class="grid grid-cols-1 gap-8">
            
            <!-- Hero Section Settings -->
            <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">web_asset</span>
                            <h3 class="font-bold text-lg">Hero Section</h3>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2 space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Main Headline</label>
                                <input type="text" name="hero_headline" value="{{ $settings['hero_headline'] ?? 'Gear Up for The Track' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary font-bold text-lg text-slate-800">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Sub-Headline</label>
                                <textarea name="hero_subheadline" rows="3" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary text-slate-600">{{ $settings['hero_subheadline'] ?? 'Dominate the circuit with elite-grade motorcycle parts.' }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Button Text</label>
                                    <input type="text" name="hero_cta_text" value="{{ $settings['hero_cta_text'] ?? 'Shop Now' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Button Link</label>
                                    <input type="text" name="hero_cta_link" value="{{ $settings['hero_cta_link'] ?? '#products' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary text-slate-500">
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Background Image</label>
                            <div class="relative rounded-xl overflow-hidden aspect-video group cursor-pointer border-2 border-dashed border-slate-300 hover:border-primary transition-colors">
                                @if(isset($settings['hero_bg']))
                                    <img src="{{ Storage::url($settings['hero_bg']) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <span class="material-symbols-outlined text-4xl">image</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="material-symbols-outlined text-white text-3xl mb-2">cloud_upload</span>
                                    <span class="text-white text-xs font-bold uppercase tracking-wider">Change Image</span>
                                </div>
                                <input type="file" name="hero_bg" class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                        </div>
                    </div>
                    <div class="p-6 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:brightness-110 transition-all flex items-center gap-2 shadow-sm shadow-primary/20">
                            <span class="material-symbols-outlined text-sm">save</span>
                            Save Hero Changes
                        </button>
                    </div>
                </form>
            </section>

            <!-- Store Profile Card -->
            <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">storefront</span>
                            <h3 class="font-bold text-lg">Store Profile</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Store Name</label>
                                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'MotoRace Pro' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Support Email</label>
                                <input type="email" name="site_email" value="{{ $settings['site_email'] ?? 'contact@motorace.pro' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Phone Number</label>
                                <input type="text" name="site_phone" value="{{ $settings['site_phone'] ?? '+62 812 3456 7890' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Address</label>
                                <input type="text" name="site_address" value="{{ $settings['site_address'] ?? 'Jakarta, Indonesia' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                    </div>
                    <div class="p-6 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:brightness-110 transition-all flex items-center gap-2 shadow-sm shadow-primary/20">
                            <span class="material-symbols-outlined text-sm">save</span>
                            Save Store Profile
                        </button>
                    </div>
                </form>
            </section>

            <!-- Store Locations Card -->
            <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <form action="{{ route('admin.settings.store') }}" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">location_on</span>
                            <h3 class="font-bold text-lg">Store Locations (Branches)</h3>
                        </div>
                        <button type="button" onclick="addLocation()" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg font-bold text-sm hover:bg-slate-200 transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">add</span>
                            Add Location
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="locations-container" class="space-y-6">
                            @php
                                $locations = isset($settings['site_locations']) ? json_decode($settings['site_locations'], true) : [];
                            @endphp
                            @forelse($locations as $index => $loc)
                                <div class="location-row bg-slate-50 rounded-xl p-6 relative border border-slate-200">
                                    <button type="button" onclick="this.closest('.location-row').remove()" class="absolute top-4 right-4 text-slate-400 hover:text-red-500 transition-colors">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Branch Name</label>
                                            <input type="text" name="site_locations[{{ $index }}][name]" value="{{ $loc['name'] ?? '' }}" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="Main Store / Branch Bogor">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Phone</label>
                                            <input type="text" name="site_locations[{{ $index }}][phone]" value="{{ $loc['phone'] ?? '' }}" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="+62 812...">
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Address</label>
                                            <textarea name="site_locations[{{ $index }}][address]" rows="2" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="Full address...">{{ $loc['address'] ?? '' }}</textarea>
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Google Maps URL (Optional)</label>
                                            <input type="text" name="site_locations[{{ $index }}][map_url]" value="{{ $loc['map_url'] ?? '' }}" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="https://maps.google.com/...">
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-10 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                                    <span class="material-symbols-outlined text-slate-300 text-5xl mb-2">location_off</span>
                                    <p class="text-slate-400 font-medium">No locations added yet. Click "Add Location" to start.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="p-6 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:brightness-110 transition-all flex items-center gap-2 shadow-sm shadow-primary/20">
                            <span class="material-symbols-outlined text-sm">save</span>
                            Save All Locations
                        </button>
                    </div>
                </form>
            </section>

            <!-- Social Links Card -->
            <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <form action="{{ route('admin.settings.store') }}" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">share</span>
                            <h3 class="font-bold text-lg">Social Media Links</h3>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">social_leaderboard</span> Facebook URL
                            </label>
                            <input type="text" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="facebook.com/motoracepro">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">camera</span> Instagram URL
                            </label>
                            <input type="text" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="instagram.com/motoracepro">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">alternate_email</span> X / Twitter URL
                            </label>
                            <input type="text" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="twitter.com/motoracepro">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">smart_display</span> YouTube Channel
                            </label>
                            <input type="text" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" class="w-full bg-slate-50 border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="youtube.com/c/motoracepro">
                        </div>
                    </div>
                    <div class="p-6 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:brightness-110 transition-all flex items-center gap-2 shadow-sm shadow-primary/20">
                            <span class="material-symbols-outlined text-sm">save</span>
                            Save Social Links
                        </button>
                    </div>
                </form>
            </section>

            <!-- Footer Settings Card -->
            <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <form action="{{ route('admin.settings.store') }}" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">vertical_align_bottom</span>
                            <h3 class="font-bold text-lg">Footer Settings</h3>
                        </div>
                    </div>
                    <div class="p-6 space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">About Us Text (Footer)</label>
                            <textarea name="footer_about" rows="3" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary text-slate-600">{{ $settings['footer_about'] ?? 'Your premium destination for high-performance motorcycle racing components and accessories.' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Copyright Text</label>
                            <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' MotoRace Pro Racing Performance. All Rights Reserved.' }}" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary text-slate-800">
                        </div>
                    </div>
                    <div class="p-6 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:brightness-110 transition-all flex items-center gap-2 shadow-sm shadow-primary/20">
                            <span class="material-symbols-outlined text-sm">save</span>
                            Save Footer Settings
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function() {
        $('form').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const btn = form.find('button[type="submit"]');
            const originalBtnHtml = btn.html();
            
            // Add loading state
            btn.html('<span class="material-symbols-outlined text-sm animate-spin">sync</span> Saving...').prop('disabled', true);
            
            const formData = new FormData(this);
            
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Settings updated successfully.',
                        confirmButtonColor: '#E10600',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    
                    // Specific Handling for image updates if needed
                    if (response.path) {
                        form.find('img').attr('src', response.path);
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: message,
                        confirmButtonColor: '#E10600'
                    });
                },
                complete: function() {
                    btn.html(originalBtnHtml).prop('disabled', false);
                }
            });
        });
    });

    function addLocation() {
        const container = document.getElementById('locations-container');
        const index = container.querySelectorAll('.location-row').length;
        const emptyState = container.querySelector('.text-center.py-10');
        
        if (emptyState) {
            container.innerHTML = '';
        }

        const template = `
            <div class="location-row bg-slate-50 rounded-xl p-6 relative border border-slate-200 animate-in fade-in slide-in-from-top-4">
                <button type="button" onclick="this.closest('.location-row').remove()" class="absolute top-4 right-4 text-slate-400 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined">delete</span>
                </button>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Branch Name</label>
                        <input type="text" name="site_locations[${index}][name]" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="Main Store / Branch Bogor">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Phone</label>
                        <input type="text" name="site_locations[${index}][phone]" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="+62 812...">
                    </div>
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Address</label>
                        <textarea name="site_locations[${index}][address]" rows="2" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="Full address..."></textarea>
                    </div>
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Google Maps URL (Optional)</label>
                        <input type="text" name="site_locations[${index}][map_url]" class="w-full bg-white border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary" placeholder="https://maps.google.com/...">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
    }
</script>
@endpush
@endsection

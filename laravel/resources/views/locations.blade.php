@extends('layouts.app')

@section('title', 'Find Us')

@section('content')

    @php
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    @endphp

    @if($isAdmin && $errors->any() && in_array(old('_modal'), ['create-location', 'edit-location', 'manage-types']))
        <div class="hidden" data-auto-open-modal="modal-{{ old('_modal') }}" data-auto-action="{{ old('_action') }}"></div>
    @elseif($isAdmin && $errors->has('location_type_delete'))
        <div class="hidden" data-auto-open-modal="modal-manage-types"></div>
    @endif

    <section class="py-12 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-caramel/25 text-cocoa text-xs font-bold tracking-wide mb-4">
                    <span>Official Partner Locations</span>
                </div>
                <h1 class="font-heading text-4xl sm:text-6xl text-cocoa tracking-tight leading-tight">
                    Catch Us Around.
                </h1>
                <p class="text-cocoa/85 text-base sm:text-lg mt-4 leading-relaxed font-normal">
                    We've made our way into the places you love. Explore our selected locations and find your next bite along the way.
                </p>
            </div>

            @if($isAdmin)
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <button type="button" data-open-modal="modal-manage-types" class="btn-pill-secondary px-5 py-3 text-sm font-bold border-2 border-caramel/40">
                        Manage Types
                    </button>
                    <button type="button" data-open-modal="modal-create-location" class="btn-pill-primary px-6 py-3 text-sm font-bold">
                        + Add Location
                    </button>
                </div>
            @endif
        </div>

        <form action="/location" method="GET" class="mt-8 flex flex-wrap items-center gap-3 max-w-xl">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search location name..."
                class="flex-1 min-w-[200px] px-5 py-3 rounded-full bg-[#F8E2BE] border-2 border-caramel/30 text-cocoa text-sm focus:outline-none focus:border-gorilla"
            >
            <button type="submit" class="btn-pill-primary px-6 py-3 text-sm font-bold">
                Search
            </button>
            @if(request('search'))
                <a href="/location" class="btn-pill-secondary px-5 py-3 text-sm border-2 border-caramel/30">
                    Reset
                </a>
            @endif
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mt-10">
            @forelse($locations as $location)
                <article class="bg-[#F8E2BE] border-2 border-caramel/30 rounded-3xl p-6 sm:p-7 flex flex-col justify-between hover:border-burnt/50 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-cocoa text-amber">
                                {{ $location->locationType->name ?? '-' }}
                            </span>
                        </div>

                        <h2 class="font-heading text-2xl text-cocoa tracking-tight mb-2">
                            {{ $location->name }}
                        </h2>

                        <p class="text-cocoa/80 text-sm leading-relaxed mb-6">
                            {{ $location->address }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        @if($location->google_maps_link)
                            <div class="pt-4 border-t border-caramel/25">
                                <a href="{{ $location->google_maps_link }}" target="_blank" rel="noopener noreferrer" class="btn-pill-primary w-full text-center py-3 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                                    <span>Open in Google Maps</span>
                                </a>
                            </div>
                        @endif

                        @if($isAdmin)
                            <div class="grid grid-cols-2 gap-2 pt-2">
                                <button
                                    type="button"
                                    data-edit-trigger="modal-edit-location"
                                    data-action="/locations/{{ $location->id }}"
                                    data-field-name="{{ $location->name }}"
                                    data-field-location-type-id="{{ $location->location_type_id }}"
                                    data-field-address="{{ $location->address }}"
                                    data-field-google-maps-link="{{ $location->google_maps_link }}"
                                    class="btn-pill-secondary py-2 text-xs border border-caramel/40"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    data-delete-trigger="modal-delete-location"
                                    data-action="/locations/{{ $location->id }}"
                                    data-label="{{ $location->name }}"
                                    class="rounded-full bg-red text-white font-semibold py-2 text-xs hover:opacity-90 transition"
                                >
                                    Delete
                                </button>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-[#F8E2BE] border-2 border-caramel/30 rounded-3xl p-12 text-center">
                    <h3 class="font-heading text-2xl text-cocoa">Belum ada lokasi partner</h3>
                    <p class="text-cocoa/80 text-sm mt-2">Lokasi yang dicari tidak ditemukan atau belum ditambahkan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $locations->links('pagination.truebite') }}
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
        <div class="bg-cocoa text-cream rounded-3xl lg:rounded-4xl p-8 sm:p-12 border-2 border-caramel/40 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <span class="text-amber text-xs font-bold uppercase tracking-widest">LET'S GROW TOGETHER</span>
                <h3 class="font-heading text-2xl sm:text-3xl text-cream tracking-tight">
                    Good Things Are Better Shared.
                </h3>
                <p class="text-cream/80 text-sm">
                    We believe good bites belong in more places. Whether you own a padel club, gym, minimarket, café, or manage a distribution business, we'd love to bring True Bite closer to your community. Let's create something good together.
                </p>
                <p class="text-cream/90 text-sm font-bold">
                    Interested in partnering with us? Let's talk!
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ config('services.truebite.whatsapp') ?: 'https://wa.me/628113777353' }}?text={{ urlencode('Halo TrueBite, saya tertarik menjadi partner!') }}" target="_blank" rel="noopener noreferrer" class="btn-pill-primary px-8 py-4 text-sm font-bold inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Become Our Partner</span>
                </a>
            </div>
        </div>
    </section>

    @if($isAdmin)
        {{-- Modal Create Location --}}
        <div id="modal-create-location" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-lg w-full p-6 sm:p-8 my-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-2xl text-cocoa">Add Location</h2>
                    <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                </div>

                <form action="/locations" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="create-location">

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Location Name *</label>
                        <input type="text" name="name" value="{{ old('_modal') === 'create-location' ? old('name') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                        @if(old('_modal') === 'create-location') @error('name') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Location Type *</label>
                        <select name="location_type_id" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            <option value="">-- Choose Type --</option>
                            @foreach($locationTypes as $type)
                                <option value="{{ $type->id }}" {{ old('_modal') === 'create-location' && old('location_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @if(old('_modal') === 'create-location') @error('location_type_id') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Address *</label>
                        <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">{{ old('_modal') === 'create-location' ? old('address') : '' }}</textarea>
                        @if(old('_modal') === 'create-location') @error('address') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Google Maps Link</label>
                        <input type="url" name="google_maps_link" value="{{ old('_modal') === 'create-location' ? old('google_maps_link') : '' }}" placeholder="https://www.google.com/maps/..." class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                        @if(old('_modal') === 'create-location') @error('google_maps_link') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                        <button type="submit" class="btn-pill-primary px-6 py-2.5 text-sm">Save Location</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Location --}}
        <div id="modal-edit-location" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-lg w-full p-6 sm:p-8 my-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-2xl text-cocoa">Edit Location</h2>
                    <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                </div>

                <form action="" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit-location">
                    <input type="hidden" name="_action" value="{{ old('_modal') === 'edit-location' ? old('_action') : '' }}">

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Location Name *</label>
                        <input type="text" name="name" value="{{ old('_modal') === 'edit-location' ? old('name') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                        @if(old('_modal') === 'edit-location') @error('name') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Location Type *</label>
                        <select name="location_type_id" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            <option value="">-- Choose Type --</option>
                            @foreach($locationTypes as $type)
                                <option value="{{ $type->id }}" {{ old('_modal') === 'edit-location' && old('location_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @if(old('_modal') === 'edit-location') @error('location_type_id') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Address *</label>
                        <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">{{ old('_modal') === 'edit-location' ? old('address') : '' }}</textarea>
                        @if(old('_modal') === 'edit-location') @error('address') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Google Maps Link</label>
                        <input type="url" name="google_maps_link" value="{{ old('_modal') === 'edit-location' ? old('google_maps_link') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                        @if(old('_modal') === 'edit-location') @error('google_maps_link') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                        <button type="submit" class="btn-pill-primary px-6 py-2.5 text-sm">Update Location</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Delete Location --}}
        <div id="modal-delete-location" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-md w-full p-6 sm:p-8">
                <h2 class="font-heading text-2xl text-cocoa mb-2">Delete Location</h2>
                <p class="text-cocoa/80 text-sm mb-6">
                    Yakin ingin menghapus lokasi <strong data-delete-label>ini</strong>?
                </p>
                <form action="" method="POST" class="flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                    <button type="submit" class="rounded-full bg-red text-white font-semibold px-6 py-2.5 text-sm hover:opacity-90 transition">Delete</button>
                </form>
            </div>
        </div>

        {{-- Modal Manage Location Types (ORM CRUD without Seeder) --}}
        <div id="modal-manage-types" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-lg w-full overflow-hidden">
                <div class="modal-scroll max-h-[88vh] overflow-y-auto p-6 sm:p-7">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-heading text-2xl text-cocoa">Manage Location Types</h2>
                        <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                    </div>

                @error('location_type_delete')
                    <p class="text-red text-xs font-bold mb-4">{{ $message }}</p>
                @enderror

                <form action="/location-types" method="POST" class="flex gap-2 mb-6">
                    @csrf
                    <input type="hidden" name="_modal" value="manage-types">
                    <input type="text" name="name" value="{{ old('_modal') === 'manage-types' ? old('name') : '' }}" placeholder="New type (e.g. Padel Court)" class="flex-1 px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                    <button type="submit" class="btn-pill-primary px-5 py-2.5 text-sm">Add</button>
                </form>
                @if(old('_modal') === 'manage-types')
                    @error('name') <p class="text-red text-xs font-bold -mt-4 mb-4">{{ $message }}</p> @enderror
                @endif

                <div class="space-y-3">
                    @forelse($locationTypes as $type)
                        <div class="flex items-center gap-2 bg-cream p-2.5 rounded-2xl border border-caramel/25">
                            <form action="/location-types/{{ $type->id }}" method="POST" class="flex-1 flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="_modal" value="manage-types">
                                <input type="text" name="name" value="{{ $type->name }}" class="flex-1 px-3 py-1.5 rounded-xl bg-cream border border-caramel/25 text-sm text-cocoa">
                                <button type="submit" class="btn-pill-secondary px-3.5 py-1.5 text-xs border border-caramel/30">Save</button>
                            </form>
                            <form action="/location-types/{{ $type->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-red text-white font-semibold px-3.5 py-1.5 text-xs hover:opacity-90 transition">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-cocoa/70 text-center py-4">Belum ada tipe lokasi. Tambahkan tipe baru di atas.</p>
                    @endforelse
                </div>

                    <div class="flex justify-end pt-6">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

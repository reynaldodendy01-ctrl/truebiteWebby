@extends('layouts.app')

@section('title', 'The Bites')

@section('content')

    @php
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    @endphp

    @if($isAdmin && $errors->any() && in_array(old('_modal'), ['create-product', 'edit-product']))
        <div class="hidden" data-auto-open-modal="modal-{{ old('_modal') }}" data-auto-action="{{ old('_action') }}"></div>
    @endif

    <section class="py-12 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div class="max-w-3xl">
                <h1 class="font-heading text-4xl sm:text-6xl text-cocoa tracking-tight leading-tight">
                    Your Daily Cravings
                </h1>
                <p class="text-cocoa/85 text-base sm:text-lg mt-4 leading-relaxed font-normal">
                    Discover our crispy brownies, where irresistible taste meets the goodness of protein.
                </p>
            </div>

            @if($isAdmin)
                <div class="shrink-0">
                    <button type="button" data-open-modal="modal-create-product" class="btn-pill-primary px-6 py-3 text-sm font-bold">
                        + Add Product
                    </button>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 mt-12">
            @forelse($products as $product)
                <article class="bg-[#F8E2BE] border-2 border-caramel/30 rounded-3xl p-6 sm:p-7 flex flex-col justify-between hover:border-burnt/50 transition">
                    <div>
                        @if($product->image_path)
                            @php
                                $productImageSrc = str_starts_with($product->image_path, 'products/')
                                    ? asset('storage/' . $product->image_path)
                                    : asset($product->image_path);
                            @endphp
                            <div class="w-full aspect-square rounded-2xl overflow-hidden mb-5 shadow-sm border border-caramel/25">
                                <a href="{{ $product->shopee_url ?: '/menu/' . $product->slug }}" @if($product->shopee_url) target="_blank" rel="noopener noreferrer" @endif class="block w-full h-full">
                                    <img src="{{ $productImageSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-300" draggable="false">
                                </a>
                            </div>
                        @else
                            <a href="{{ $product->shopee_url ?: '/menu/' . $product->slug }}" @if($product->shopee_url) target="_blank" rel="noopener noreferrer" @endif>
                                <div class="w-full h-56 rounded-2xl bg-cocoa flex flex-col items-center justify-center text-center p-5 mb-5 border border-caramel/30 hover:opacity-90 transition">
                                    <span class="font-heading text-2xl text-cream tracking-tight">{{ $product->name }}</span>
                                    <span class="text-xs font-bold text-amber mt-1 tracking-wider uppercase">Crispy Brownies</span>
                                    <div class="mt-3">
                                        <span class="px-3.5 py-1 rounded-full bg-caramel/60 text-[11px] text-cream font-bold">
                                            {{ $product->protein_grams }}g Protein
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endif

                        <h2 class="font-heading text-2xl text-cocoa tracking-tight mb-3">
                            {{ $product->name }}
                        </h2>

                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-cocoa text-amber">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gorilla text-white">
                                {{ $product->protein_grams }}g Protein
                            </span>
                            @if($product->calories)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-caramel/30 text-cocoa">
                                    {{ $product->calories }} kcal
                                </span>
                            @endif
                        </div>

                        <p class="text-cocoa/80 text-sm leading-relaxed mb-6 font-normal">
                            {{ $product->description }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <a href="/menu/{{ $product->slug }}" class="w-full text-center btn-pill-primary py-3 text-sm block">
                            More Details
                        </a>

                        @if($isAdmin)
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button
                                    type="button"
                                    data-edit-trigger="modal-edit-product"
                                    data-action="/products/{{ $product->id }}"
                                    data-field-name="{{ $product->name }}"
                                    data-field-slug="{{ $product->slug }}"
                                    data-field-price="{{ $product->price }}"
                                    data-field-protein-grams="{{ $product->protein_grams }}"
                                    data-field-calories="{{ $product->calories }}"
                                    data-field-flavor-name="{{ $product->flavor_name }}"
                                    data-field-dietary-label="{{ $product->dietary_label }}"
                                    data-field-shopee-url="{{ $product->shopee_url }}"
                                    data-field-description="{{ $product->description }}"
                                    class="btn-pill-secondary py-2 text-xs border border-caramel/40"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    data-delete-trigger="modal-delete-product"
                                    data-action="/products/{{ $product->id }}"
                                    data-label="{{ $product->name }}"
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
                    <h3 class="font-heading text-2xl text-cocoa">Belum ada produk</h3>
                    <p class="text-cocoa/80 text-sm mt-2">Daftar snack protein The Bites akan segera diperbarui.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
        <div class="bg-cocoa text-cream rounded-3xl lg:rounded-4xl p-8 sm:p-12 border-2 border-caramel/40 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-amber text-xs font-bold uppercase tracking-widest">Pemesanan Komunitas &amp; Event</span>
                <h3 class="font-heading text-2xl sm:text-3xl text-cream tracking-tight">
                    Your Next Favourite Bite Awaits.
                </h3>
                <p class="text-cream/80 text-sm max-w-xl">
                    A little indulgence, a little more goodness. Make room for a snack that brings together irresistible taste and the goodness of protein.
                </p>
            </div>
            <div>
                <a href="https://s.shopee.co.id/BV46KyWYa" target="_blank" rel="noopener noreferrer" class="btn-pill-primary px-8 py-4 text-sm font-bold inline-flex items-center gap-2 whitespace-nowrap">
                    <span>Get Your TrueBite</span>
                </a>
            </div>
        </div>
    </section>

    @if($isAdmin)
        {{-- Modal Create Product --}}
        <div id="modal-create-product" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-xl w-full p-6 sm:p-8 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-2xl text-cocoa">Add Product</h2>
                    <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                </div>

                <form action="/products" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="create-product">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Name *</label>
                            <input type="text" name="name" value="{{ old('_modal') === 'create-product' ? old('name') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('name') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Slug *</label>
                            <input type="text" name="slug" value="{{ old('_modal') === 'create-product' ? old('slug') : '' }}" placeholder="truebite-crispy-brownies-matcha" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('slug') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Price (Rp) *</label>
                            <input type="number" name="price" min="0" value="{{ old('_modal') === 'create-product' ? old('price') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('price') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Protein (g) *</label>
                            <input type="number" name="protein_grams" min="0" value="{{ old('_modal') === 'create-product' ? old('protein_grams') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('protein_grams') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Calories (kcal) *</label>
                            <input type="number" name="calories" min="0" value="{{ old('_modal') === 'create-product' ? old('calories') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('calories') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Flavor Name</label>
                            <input type="text" name="flavor_name" value="{{ old('_modal') === 'create-product' ? old('flavor_name') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('flavor_name') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Dietary Label</label>
                            <input type="text" name="dietary_label" value="{{ old('_modal') === 'create-product' ? old('dietary_label') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('dietary_label') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Product Image</label>
                            <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl bg-cream border border-caramel/30 text-xs text-cocoa">
                            @if(old('_modal') === 'create-product') @error('image') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Shopee URL</label>
                            <input type="url" name="shopee_url" value="{{ old('_modal') === 'create-product' ? old('shopee_url') : '' }}" placeholder="https://shopee.co.id/..." class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'create-product') @error('shopee_url') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Description *</label>
                        <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">{{ old('_modal') === 'create-product' ? old('description') : '' }}</textarea>
                        @if(old('_modal') === 'create-product') @error('description') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                        <button type="submit" class="btn-pill-primary px-6 py-2.5 text-sm">Save Product</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Product --}}
        <div id="modal-edit-product" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-xl w-full p-6 sm:p-8 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-2xl text-cocoa">Edit Product</h2>
                    <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                </div>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit-product">
                    <input type="hidden" name="_action" value="{{ old('_modal') === 'edit-product' ? old('_action') : '' }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Name *</label>
                            <input type="text" name="name" value="{{ old('_modal') === 'edit-product' ? old('name') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('name') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Slug *</label>
                            <input type="text" name="slug" value="{{ old('_modal') === 'edit-product' ? old('slug') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('slug') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Price (Rp) *</label>
                            <input type="number" name="price" min="0" value="{{ old('_modal') === 'edit-product' ? old('price') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('price') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Protein (g) *</label>
                            <input type="number" name="protein_grams" min="0" value="{{ old('_modal') === 'edit-product' ? old('protein_grams') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('protein_grams') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Calories (kcal) *</label>
                            <input type="number" name="calories" min="0" value="{{ old('_modal') === 'edit-product' ? old('calories') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('calories') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Flavor Name</label>
                            <input type="text" name="flavor_name" value="{{ old('_modal') === 'edit-product' ? old('flavor_name') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('flavor_name') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Dietary Label</label>
                            <input type="text" name="dietary_label" value="{{ old('_modal') === 'edit-product' ? old('dietary_label') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('dietary_label') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">New Image (optional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl bg-cream border border-caramel/30 text-xs text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('image') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-cocoa mb-1">Shopee URL</label>
                            <input type="url" name="shopee_url" value="{{ old('_modal') === 'edit-product' ? old('shopee_url') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                            @if(old('_modal') === 'edit-product') @error('shopee_url') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Description *</label>
                        <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">{{ old('_modal') === 'edit-product' ? old('description') : '' }}</textarea>
                        @if(old('_modal') === 'edit-product') @error('description') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                        <button type="submit" class="btn-pill-primary px-6 py-2.5 text-sm">Update Product</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Delete Product --}}
        <div id="modal-delete-product" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-md w-full p-6 sm:p-8">
                <h2 class="font-heading text-2xl text-cocoa mb-2">Delete Product</h2>
                <p class="text-cocoa/80 text-sm mb-6">
                    Yakin ingin menghapus <strong data-delete-label>produk ini</strong>? Data dan gambar yang diupload akan ikut terhapus.
                </p>
                <form action="" method="POST" class="flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                    <button type="submit" class="rounded-full bg-red text-white font-semibold px-6 py-2.5 text-sm hover:opacity-90 transition">Delete</button>
                </form>
            </div>
        </div>
    @endif

@endsection

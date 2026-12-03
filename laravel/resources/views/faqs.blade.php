@extends('layouts.app')

@section('title', 'Frequently Asked Questions')

@section('content')

    @php
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    @endphp

    @if($isAdmin && $errors->any() && in_array(old('_modal'), ['create-faq', 'edit-faq']))
        <div class="hidden" data-auto-open-modal="modal-{{ old('_modal') }}" data-auto-action="{{ old('_action') }}"></div>
    @endif

    <section class="py-12 sm:py-16 lg:py-20 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-caramel/25 text-cocoa text-xs font-bold tracking-wide mb-4">
                <span>Frequently Asked Questions</span>
            </div>
            <h1 class="font-heading text-4xl sm:text-6xl text-cocoa tracking-tight leading-tight">
                Curious About True Bite?
            </h1>
            <p class="text-cocoa/85 text-base sm:text-lg mt-4 leading-relaxed font-normal">
                We've got you covered. From what's inside every bite to where you can find us, here are a few things you might want to know.
            </p>

            @if($isAdmin)
                <div class="mt-6">
                    <button type="button" data-open-modal="modal-create-faq" class="btn-pill-primary px-6 py-3 text-sm font-bold">
                        + Add FAQ
                    </button>
                </div>
            @endif
        </div>

        <div class="mt-12 space-y-5">
            @forelse($faqs as $faq)
                <article class="bg-[#F8E2BE] border-2 border-caramel/30 rounded-2xl sm:rounded-3xl p-6 sm:p-8 hover:border-burnt/50 transition">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex-1">
                            <h2 class="font-heading text-xl sm:text-2xl text-cocoa tracking-tight mb-3 flex items-start gap-3">
                                <span class="text-gorilla font-extrabold text-2xl leading-none select-none">Q.</span>
                                <span>{{ $faq->question }}</span>
                            </h2>
                            <div class="pl-0 sm:pl-8 text-cocoa/85 text-base leading-relaxed font-normal">
                                <p>{{ $faq->answer }}</p>
                            </div>
                        </div>

                        @if($isAdmin)
                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    data-edit-trigger="modal-edit-faq"
                                    data-action="/faqs/{{ $faq->id }}"
                                    data-field-question="{{ $faq->question }}"
                                    data-field-answer="{{ $faq->answer }}"
                                    class="btn-pill-secondary px-4 py-2 text-xs border border-caramel/40"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    data-delete-trigger="modal-delete-faq"
                                    data-action="/faqs/{{ $faq->id }}"
                                    data-label="{{ $faq->question }}"
                                    class="rounded-full bg-red text-white font-semibold px-4 py-2 text-xs hover:opacity-90 transition"
                                >
                                    Delete
                                </button>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="bg-[#F8E2BE] border-2 border-caramel/30 rounded-3xl p-12 text-center">
                    <h3 class="font-heading text-2xl text-cocoa">Belum ada pertanyaan</h3>
                    <p class="text-cocoa/80 text-sm mt-2">Daftar FAQ akan segera diperbarui.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
        <div class="bg-cocoa text-cream rounded-3xl lg:rounded-4xl p-8 sm:p-12 border-2 border-caramel/40 flex flex-col md:flex-row md:items-center justify-between gap-6 text-left">
            <div class="space-y-2">
                <h3 class="font-heading text-2xl sm:text-3xl text-cream tracking-tight">
                    Still Curious?
                </h3>
                <p class="text-cream/80 text-sm max-w-lg">
                    Didn't find what you're looking for? We're just one message away.
                </p>
            </div>
            <div>
                <a href="{{ config('services.truebite.whatsapp') ?: 'https://wa.me/628113777353' }}?text={{ urlencode('Halo TrueBite, saya mau tanya seputar produk!') }}" target="_blank" rel="noopener noreferrer" class="btn-pill-primary px-8 py-4 text-sm font-bold inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Contact Us</span>
                </a>
            </div>
        </div>
    </section>

    @if($isAdmin)
        {{-- Modal Create FAQ --}}
        <div id="modal-create-faq" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-lg w-full p-6 sm:p-8 my-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-2xl text-cocoa">Add FAQ</h2>
                    <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                </div>

                <form action="/faqs" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="create-faq">

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Question *</label>
                        <input type="text" name="question" value="{{ old('_modal') === 'create-faq' ? old('question') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                        @if(old('_modal') === 'create-faq') @error('question') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Answer *</label>
                        <textarea name="answer" rows="4" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">{{ old('_modal') === 'create-faq' ? old('answer') : '' }}</textarea>
                        @if(old('_modal') === 'create-faq') @error('answer') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                        <button type="submit" class="btn-pill-primary px-6 py-2.5 text-sm">Save FAQ</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit FAQ --}}
        <div id="modal-edit-faq" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-lg w-full p-6 sm:p-8 my-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading text-2xl text-cocoa">Edit FAQ</h2>
                    <button type="button" data-close-modal class="text-cocoa/70 hover:text-cocoa text-xl font-bold px-2">&times;</button>
                </div>

                <form action="" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit-faq">
                    <input type="hidden" name="_action" value="{{ old('_modal') === 'edit-faq' ? old('_action') : '' }}">

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Question *</label>
                        <input type="text" name="question" value="{{ old('_modal') === 'edit-faq' ? old('question') : '' }}" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">
                        @if(old('_modal') === 'edit-faq') @error('question') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-cocoa mb-1">Answer *</label>
                        <textarea name="answer" rows="4" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-caramel/30 text-sm text-cocoa">{{ old('_modal') === 'edit-faq' ? old('answer') : '' }}</textarea>
                        @if(old('_modal') === 'edit-faq') @error('answer') <p class="text-red text-xs font-bold mt-1">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-close-modal class="btn-pill-secondary px-5 py-2.5 text-sm border border-caramel/30">Cancel</button>
                        <button type="submit" class="btn-pill-primary px-6 py-2.5 text-sm">Update FAQ</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Delete FAQ --}}
        <div id="modal-delete-faq" class="modal-backdrop hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[#F8E2BE] border-2 border-caramel/40 rounded-3xl max-w-md w-full p-6 sm:p-8">
                <h2 class="font-heading text-2xl text-cocoa mb-2">Delete FAQ</h2>
                <p class="text-cocoa/80 text-sm mb-6">
                    Yakin ingin menghapus FAQ <strong data-delete-label>ini</strong>?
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

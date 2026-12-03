@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="py-16 sm:py-24 max-w-md mx-auto px-4 sm:px-6">
        <div class="bg-[#F8E2BE] border-2 border-caramel/30 rounded-3xl p-8 sm:p-10 shadow-sm">
            <div class="text-center mb-8">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-caramel/20 text-cocoa text-xs font-bold tracking-wide mb-3">
                    Account Access
                </span>
                <h1 class="font-heading text-3xl text-cocoa tracking-tight">Sign In</h1>
                <p class="text-cocoa/75 text-sm mt-2">Masuk untuk mengelola konten TrueBite.</p>
            </div>

            <form action="/login" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wide text-cocoa mb-2">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 rounded-2xl bg-cream border-2 border-caramel/30 text-cocoa text-sm focus:outline-none focus:border-gorilla"
                        placeholder="admin@truebite.com"
                    >
                    @error('email')
                        <p class="text-red text-xs font-bold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wide text-cocoa mb-2">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 rounded-2xl bg-cream border-2 border-caramel/30 text-cocoa text-sm focus:outline-none focus:border-gorilla"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="text-red text-xs font-bold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-pill-primary py-3.5 text-sm font-bold">
                    Login
                </button>
            </form>
        </div>
    </section>
@endsection

@extends('layouts.auth')

@section('title', 'Security Update')

@section('content')
    <main class="flex-grow flex items-center justify-center p-6 lg:p-12 relative animate-in fade-in duration-700">
        <!-- Subtle Pattern Background -->
        <div class="absolute inset-0 z-0 opacity-[0.03] pointer-events-none"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%233b82f6\" fill-opacity=\"1\" fill-rule=\"evenodd\"%3E%3Ccircle cx=\"3\" cy=\"3\" r=\"3\"/%3E%3C/g%3E%3C/svg%3E')">
        </div>

        <div class="max-w-[480px] w-full z-10">
            <!-- Stylized Brand Identity -->
            <div class="text-center mb-12">
                <a href="{{ url('/') }}" class="inline-flex flex-col items-center group">
                    <div class="flex items-baseline tracking-tighter">
                        <span
                            class="text-5xl font-black text-brand-deep group-hover:text-brand-vibrant transition-colors duration-500">OBB</span>
                        <span
                            class="text-5xl font-light text-brand-vibrant group-hover:text-brand-deep transition-colors duration-500">Tech</span>
                    </div>
                    <div
                        class="h-1.5 w-16 bg-gradient-to-r from-brand-vibrant to-brand-accent rounded-full mt-2 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-center">
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em] mt-4 opacity-70">Your security
                        is our priority</p>
                </a>
            </div>

            <!-- Reset Card -->
            <div
                class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(30,41,59,0.08)] border border-slate-100 p-8 sm:p-10">
                <div class="mb-10 text-center sm:text-left">
                    <h2 class="text-2xl font-bold text-brand-deep font-heading">Security Update</h2>
                    <p class="text-slate-500 mt-1 font-medium italic">Define your new credentials securely.</p>
                </div>

                @if (Session::has('error'))
                    <div
                        class="mb-8 p-5 bg-red-50 border border-red-100 rounded-2xl text-red-600 font-bold flex flex-col items-center text-center space-y-4">
                        <i data-lucide="alert-circle" class="w-8 h-8"></i>
                        <p>{{ Session::get('error') }}</p>
                        <a href="{{ route('auth.password.request') }}"
                            class="w-full py-4 bg-red-600 text-white rounded-xl shadow-lg hover:bg-red-700 transition-all">Request
                            New Link</a>
                    </div>
                @else
                    @include('common.message')

                    <form method="POST" action="{{ route('auth.password.update') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <!-- New Password -->
                        <div class="space-y-2">
                            <label for="password"
                                class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">New Password</label>
                            <div class="relative group" x-data="{ show: false }">
                                <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center text-slate-300 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                        <i data-lucide="lock" class="w-5 h-5"></i>
                                    </div>
                                </div>
                                <input :type="show ? 'text' : 'password'" id="password" name="password" required
                                    class="w-full pl-12 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                    placeholder="••••••••">
                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-brand-vibrant transition-colors duration-300 focus:outline-none z-20">
                                    <i x-show="!show" data-lucide="eye" class="w-5 h-5"></i>
                                    <i x-cloak x-show="show" data-lucide="eye-off" class="w-5 h-5"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-red-500 font-medium mt-1 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="space-y-2">
                            <label for="password_confirmation"
                                class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Confirm
                                Password</label>
                            <div class="relative group" x-data="{ show: false }">
                                <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                    <div
                                        class="w-10 h-10 flex items-center justify-center text-slate-300 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                                    </div>
                                </div>
                                <input :type="show ? 'text' : 'password'" id="password_confirmation"
                                    name="password_confirmation" required
                                    class="w-full pl-12 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                    placeholder="••••••••">
                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-brand-vibrant transition-colors duration-300 focus:outline-none z-20">
                                    <i x-show="!show" data-lucide="eye" class="w-5 h-5"></i>
                                    <i x-cloak x-show="show" data-lucide="eye-off" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full py-3.5 bg-brand-vibrant text-white rounded-2xl font-bold text-lg shadow-xl shadow-brand-vibrant/20 hover:bg-primary-700 transition-all transform hover:-translate-y-1 active:scale-[0.98]">
                            Update & Sign In
                        </button>

                        <div class="text-center">
                            <a href="{{ route('auth.login') }}"
                                class="text-sm font-bold text-slate-400 hover:text-brand-vibrant transition-colors">
                                Return to Sign In
                            </a>
                        </div>
                    </form>
                @endif
            </div>

            <!-- Footer -->
            <div class="mt-10 text-center">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">&copy; 2026 OBBTECH.NET
                    INFRASTRUCTURE</p>
            </div>
        </div>
    </main>
    @push('scripts')
        <style>
            .py-4.5 {
                padding-top: 1.125rem;
                padding-bottom: 1.125rem;
            }

            .font-heading {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    @endpush
@endsection

@extends('layouts.auth')

@section('title', 'Start Verifying')

@section('content')
    <main class="flex-grow flex items-center justify-center p-6 lg:p-12 relative overflow-hidden">
        <!-- Subtle Pattern Background -->
        <div class="absolute inset-0 z-0 opacity-[0.03] pointer-events-none"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%233b82f6\" fill-opacity=\"1\" fill-rule=\"evenodd\"%3E%3Ccircle cx=\"3\" cy=\"3\" r=\"3\"/%3E%3C/g%3E%3C/svg%3E')">
        </div>

        <div class="max-w-[720px] w-full z-10">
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
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em] mt-4 opacity-70">Empowering
                        your digital journey</p>
                </a>
            </div>

            <!-- Register Card -->
            <div
                class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(30,41,59,0.08)] border border-slate-100 overflow-hidden">
                <div class="p-8 sm:p-12">
                    <div class="mb-10">
                        <h2 class="text-2xl font-bold text-brand-deep font-heading">Join the Network</h2>
                        <p class="text-slate-500 mt-1 font-medium italic">Create your professional account in seconds.
                        </p>
                    </div>

                    @if (session('error') || session('success'))
                        <div class="mb-8 transform animate-in fade-in duration-500">
                            @include('common.message')
                        </div>
                    @endif

                    <form method="POST" action="{{ route('auth.register') }}" class="space-y-6">
                        @csrf

                        <div class="grid sm:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div class="space-y-2">
                                <label for="name"
                                    class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Full
                                    Name</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                        <div
                                            class="w-10 h-10 flex items-center justify-center text-slate-300 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <i data-lucide="user" class="w-5 h-5"></i>
                                        </div>
                                    </div>
                                    <input type="text" id="name" name="name" required
                                        class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                        placeholder="Full Name" value="{{ old('name') }}">
                                </div>
                                @error('name')
                                    <p class="text-xs text-red-500 font-medium mt-1 ml-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div class="space-y-2">
                                <label for="phone_number"
                                    class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Phone
                                    Number</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                        <div
                                            class="w-10 h-10 flex items-center justify-center text-slate-300 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <i data-lucide="phone" class="w-5 h-5"></i>
                                        </div>
                                    </div>
                                    <input type="tel" id="phone_number" name="phone_number" required maxlength="11"
                                        class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                        placeholder="08012345678" value="{{ old('phone_number') }}">
                                </div>
                                @error('phone_number')
                                    <p class="text-xs text-red-500 font-medium mt-1 ml-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-6">
                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="email"
                                    class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Email
                                    Address</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                        <div
                                            class="w-10 h-10 flex items-center justify-center text-slate-300 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <i data-lucide="mail" class="w-5 h-5"></i>
                                        </div>
                                    </div>
                                    <input type="email" id="email" name="email" required
                                        class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                        placeholder="Email Address" value="{{ old('email') }}">
                                </div>
                                @error('email')
                                    <p class="text-xs text-red-500 font-medium mt-1 ml-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Referral -->
                            <div class="space-y-2">
                                <label for="referral_code"
                                    class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Referral
                                    (Optional)</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                        <div
                                            class="w-10 h-10 flex items-center justify-center text-slate-300 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <i data-lucide="ticket" class="w-5 h-5"></i>
                                        </div>
                                    </div>
                                    <input type="text" id="referral_code" name="referral_code" maxlength="6"
                                        class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                        placeholder="Code" value="{{ old('referral_code') }}">
                                </div>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-6">
                            <!-- Password -->
                            <div class="space-y-2">
                                <label for="password"
                                    class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Password</label>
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

                            <!-- Confirm -->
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
                        </div>

                        <!-- Terms -->
                        <div class="py-4 ml-1">
                            <label class="flex items-start cursor-pointer group">
                                <div class="relative flex items-center pt-0.5">
                                    <input type="checkbox" name="terms" id="terms" value="1"
                                        {{ old('terms') ? 'checked' : '' }} class="sr-only peer">
                                    <div
                                        class="w-6 h-6 border-2 border-slate-200 rounded-lg peer-checked:bg-brand-vibrant peer-checked:border-brand-vibrant transition-all duration-500 group-hover:border-brand-vibrant shadow-sm">
                                    </div>
                                    <i data-lucide="check"
                                        class="absolute inset-0 w-4 h-4 m-auto text-white opacity-0 peer-checked:opacity-100 transition-all duration-300 transform scale-50 peer-checked:scale-110"></i>
                                </div>
                                <span
                                    class="ml-4 text-sm font-bold text-slate-500 group-hover:text-brand-deep transition-colors">
                                    I agree to the OBBTech <a href="#"
                                        class="text-brand-vibrant hover:underline decoration-skip">Terms of Service</a>
                                </span>
                            </label>
                            @error('terms')
                                <p class="text-xs text-red-500 font-medium mt-1 ml-10">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-3.5 bg-brand-vibrant text-white rounded-2xl font-bold text-lg shadow-xl shadow-brand-vibrant/20 hover:bg-primary-700 hover:shadow-brand-vibrant/30 flex items-center justify-center space-x-2 transform transition-all duration-300 hover:-translate-y-1 active:scale-[0.98]">
                            <span>Create Professional Account</span>
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </button>

                        <div class="pt-2 text-center">
                            <p class="text-sm font-semibold text-slate-400">
                                Already part of OBBTech?
                                <a href="{{ route('auth.login') }}"
                                    class="text-brand-vibrant hover:text-primary-700 transition-colors ml-1 decoration-skip">Sign
                                    In Instead</a>
                            </p>
                        </div>
                    </form>
                </div>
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

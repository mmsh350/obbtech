@extends('layouts.dashboard')

@section('title', 'Site Settings')

@section('content')
    <div class="space-y-8">
        <!-- Header Section -->
        <div class="relative overflow-hidden rounded-[2.5rem] bg-indigo-950 p-8 shadow-2xl shadow-indigo-200">
            <!-- Decorative Bloom -->
            <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-5">
                    <div
                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-xl shrink-0">
                        <i data-lucide="settings" class="h-8 w-8 text-emerald-400"></i>
                    </div>
                    <div>
                        <h1 class="font-heading text-3xl font-black tracking-tight text-white">System Configuration</h1>
                        <p class="mt-1 font-medium text-indigo-200/60">Manage your site's global permissions and support
                            links</p>
                    </div>
                </div>
            </div>
        </div>

        @include('common.message')

        <div class="mx-auto max-w-4xl">
            <form action="{{ route('admin.site-settings.update') }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Accessibility & Access Controls -->
                <div class="rounded-[2.5rem] border border-slate-200/60 bg-white p-8 shadow-sm">
                    <div class="mb-8 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </div>
                        <h2 class="font-heading text-xl font-bold text-slate-800">Access Controls</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Enable Home Page -->
                        <div
                            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-4 rounded-2xl transition-all hover:bg-slate-50 border border-transparent hover:border-slate-100">
                            <div class="space-y-1">
                                <label for="home_enabled" class="text-sm font-bold text-slate-700">Landing Page
                                    Visibility</label>
                                <p class="text-xs text-slate-500">Toggle the public welcome page visibility</p>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" name="home_enabled" id="home_enabled" value="1"
                                    class="peer sr-only"
                                    {{ old('home_enabled', $settings->home_enabled ?? false) ? 'checked' : '' }}>
                                <div
                                    class="peer h-7 w-14 rounded-full bg-slate-200 after:absolute after:left-[4px] after:top-[4px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-emerald-500 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none focus:ring-4 focus:ring-emerald-300">
                                </div>
                            </label>
                        </div>

                        <!-- Enable Login Page -->
                        <div
                            class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 p-4 rounded-2xl transition-all hover:bg-slate-50 border border-transparent hover:border-slate-100">
                            <div class="space-y-1 flex-1">
                                <label for="login_enabled" class="text-sm font-bold text-slate-700">Login
                                    Authentication</label>
                                <p class="text-xs text-slate-500">Allows users to access the login screen</p>
                                <div class="mt-2 rounded-lg bg-amber-50 p-3 border border-amber-100/50">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Admin Bypass
                                        URL</p>
                                    <code
                                        class="mt-1 block text-[11px] font-mono text-amber-600 break-all bg-white/50 p-1 rounded">{{ url('auth/login?admin=1') }}</code>
                                </div>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center pt-1">
                                <input type="checkbox" name="login_enabled" id="login_enabled" value="1"
                                    class="peer sr-only"
                                    {{ old('login_enabled', $settings->login_enabled ?? false) ? 'checked' : '' }}>
                                <div
                                    class="peer h-7 w-14 rounded-full bg-slate-200 after:absolute after:left-[4px] after:top-[4px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-emerald-500 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none focus:ring-4 focus:ring-emerald-300">
                                </div>
                            </label>
                        </div>

                        <!-- Enable Register Page -->
                        <div
                            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-4 rounded-2xl transition-all hover:bg-slate-50 border border-transparent hover:border-slate-100">
                            <div class="space-y-1">
                                <label for="register_enabled" class="text-sm font-bold text-slate-700">Account
                                    Registration</label>
                                <p class="text-xs text-slate-500">Enable or disable new user registration</p>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" name="register_enabled" id="register_enabled" value="1"
                                    class="peer sr-only"
                                    {{ old('register_enabled', $settings->register_enabled ?? false) ? 'checked' : '' }}>
                                <div
                                    class="peer h-7 w-14 rounded-full bg-slate-200 after:absolute after:left-[4px] after:top-[4px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-emerald-500 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none focus:ring-4 focus:ring-emerald-300">
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Communication Settings -->
                <div class="rounded-[2.5rem] border border-slate-200/60 bg-white p-8 shadow-sm">
                    <div class="mb-8 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i data-lucide="message-circle" class="h-5 w-5"></i>
                        </div>
                        <h2 class="font-heading text-xl font-bold text-slate-800">Support Channels</h2>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="whatsapp_url" class="mb-3 block text-sm font-bold text-slate-700">WhatsApp Support
                                URL</label>
                            <div class="group relative">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                    <i data-lucide="link-2" class="h-5 w-5"></i>
                                </div>
                                <input type="url" id="whatsapp_url" name="whatsapp_url"
                                    class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-4 pl-12 pr-4 text-sm font-medium outline-none transition-all focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                                    value="{{ old('whatsapp_url', $settings->whatsapp_url ?? '') }}"
                                    placeholder="https://wa.me/234XXXXXXXXXX">
                            </div>
                            <p class="mt-3 text-[11px] font-medium leading-relaxed text-slate-500">
                                This link will be used across the platform whenever a user initiates a support request via
                                WhatsApp.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="group relative flex w-full sm:w-auto items-center justify-center gap-3 overflow-hidden rounded-2xl bg-indigo-600 px-10 py-4 text-sm font-bold text-white shadow-xl shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-indigo-300 active:scale-95">
                        <i data-lucide="save"
                            class="h-5 w-5 text-indigo-300 transition-transform group-hover:rotate-12"></i>
                        Update Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

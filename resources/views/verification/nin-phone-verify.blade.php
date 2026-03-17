@extends('layouts.dashboard')

@section('title', 'NIN Phone Verification')

@section('content')
    <div class="space-y-8">
        <!-- Header Section -->
        <div class="relative overflow-hidden rounded-[2rem] bg-brand-deep p-8 shadow-2xl shadow-brand-vibrant/10">
            <!-- Decorative Bloom -->
            <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-brand-vibrant/10 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-brand-accent/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-5">
                    <div
                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-xl shrink-0">
                        <i data-lucide="phone-forwarded" class="h-8 w-8 text-brand-vibrant"></i>
                    </div>
                    <div>
                        <h1 class="font-heading text-3xl font-black tracking-tight text-white">NIN Phone Search</h1>
                        <p class="mt-1 font-medium text-white/60">Identify individuals using their registered mobile
                            phone numbers</p>
                    </div>
                </div>
            </div>
        </div>

        @include('common.message')

        <div class="grid grid-cols-1 border-0 gap-8 lg:grid-cols-12">
            <!-- Search Section -->
            <div class="lg:col-span-4">
                <div class="sticky top-8 rounded-[2rem] border border-slate-200/60 bg-white p-8 shadow-sm">
                    <div class="mb-8 flex items-center justify-between">
                        <h2 class="font-heading text-xl font-bold text-brand-deep">Verification</h2>
                        <span
                            class="inline-flex items-center rounded-full bg-brand-vibrant/5 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-vibrant">Secure
                            API</span>
                    </div>

                    <div class="alert alert-danger alert-dismissible text-center py-3 mb-6 rounded-2xl border-0 bg-rose-50 text-rose-600 text-xs font-bold"
                        id="errorMsg" style="display:none;" role="alert">
                        <span id="message">Processing your request.</span>
                    </div>

                    <form id="verifyForm" name="verifyForm" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="phone"
                                class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">Phone
                                Number</label>
                            <div class="group relative">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-brand-vibrant transition-colors">
                                    <i data-lucide="smartphone" class="h-4 w-4"></i>
                                </div>
                                <input type="text" id="phone" name="nin" maxlength="11" required
                                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-medium text-brand-deep"
                                    placeholder="09000000000">
                            </div>
                        </div>

                        <button type="submit" id="verifyNIN"
                            class="group relative flex w-full items-center justify-center gap-3 overflow-hidden rounded-2xl bg-brand-vibrant py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-brand-vibrant/20 transition-all hover:bg-brand-deep active:scale-[0.98]">
                            <i data-lucide="zap"
                                class="h-5 w-5 fill-current transition-transform group-hover:scale-110"></i>
                            Fetch Identity (₦ {{ $ServiceFee->amount }})
                        </button>
                    </form>

                    <div class="mt-8 rounded-2xl bg-brand-vibrant/5 p-4 border border-brand-vibrant/10">
                        <div class="flex gap-3">
                            <i data-lucide="info" class="h-5 w-5 text-brand-vibrant shrink-0"></i>
                            <p class="text-[11px] font-medium leading-relaxed text-slate-600">
                                <span class="font-bold uppercase tracking-wider text-brand-deep">Note:</span> Fees apply per request. Ensure
                                the phone number is the one registered with NIMC.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Section -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Data Display -->
                <div
                    class="rounded-[2rem] border border-slate-200/60 bg-white shadow-sm overflow-hidden min-h-[400px] flex flex-col">
                    <div class="border-b border-slate-100 bg-slate-50/50 p-8 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-heading text-xl font-bold text-slate-800">Identity Details</h2>
                            <p class="mt-1 text-sm text-slate-500">Record associated with the queried phone number</p>
                        </div>
                    </div>

                    <div class="flex-1 p-4 sm:p-8">
                        <div class="alert alert-danger alert-dismissible text-center py-3 mb-6 rounded-2xl border-0 bg-rose-50 text-rose-600 text-xs font-bold"
                            id="errorMsg2" style="display:none;" role="alert">
                            <span id="message2">Processing your request.</span>
                        </div>

                        <div class="validation-info" id="validation-info">
                            <div class="flex h-full flex-col items-center justify-center py-16 text-center">
                                <div class="relative mb-6">
                                    <div class="absolute inset-0 animate-pulse rounded-full bg-slate-50 blur-3xl"></div>
                                    <div
                                        class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-white shadow-xl shadow-slate-100 text-slate-200">
                                        <i data-lucide="smartphone" class="h-10 w-10"></i>
                                    </div>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">Ready for search</h3>
                                <p class="mt-1 text-sm text-slate-400 max-w-[250px]">Please enter a phone number to fetch
                                    identity records.</p>
                            </div>
                        </div>

                        <!-- Download Options -->
                        <div class="mt-8 d-none" id="download">
                            <div class="grid border-0 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                <button id="regularSlip"
                                    class="group flex items-center justify-center gap-2 rounded-2xl bg-slate-900 px-4 py-4 text-[11px] font-bold text-white transition-all hover:bg-slate-800 active:scale-95 shadow-lg">
                                    <i data-lucide="file-text" class="h-4 w-4 text-slate-500 group-hover:text-white"></i>
                                    Regular (₦{{ $regular_nin_fee->amount }})
                                </button>
                                <button id="standardSlip"
                                    class="group flex items-center justify-center gap-2 rounded-2xl bg-brand-vibrant px-4 py-4 text-[11px] font-bold text-white transition-all hover:bg-brand-deep active:scale-95 shadow-lg shadow-brand-vibrant/20">
                                    <i data-lucide="award" class="h-4 w-4 text-brand-vibrant/40 group-hover:text-white"></i>
                                    Standard (₦{{ $standard_nin_fee->amount }})
                                </button>
                                <button id="premiumSlip"
                                    class="group flex items-center justify-center gap-2 rounded-2xl bg-brand-accent px-4 py-4 text-[11px] font-bold text-white transition-all hover:bg-emerald-700 active:scale-95 shadow-lg shadow-brand-accent/20">
                                    <i data-lucide="star" class="h-4 w-4 text-white/40 group-hover:text-white"></i>
                                    Premium (₦{{ $premium_nin_fee->amount }})
                                </button>
                                <button id="basicSlip"
                                    class="group flex items-center justify-center gap-2 rounded-2xl bg-amber-500 px-4 py-4 text-[11px] font-bold text-white transition-all hover:bg-amber-600 active:scale-95 shadow-lg shadow-amber-100">
                                    <i data-lucide="credit-card" class="h-4 w-4 text-amber-200 group-hover:text-white"></i>
                                    Basic (₦{{ $basic_nin_fee->amount }})
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- History Table -->
                <div class="rounded-[2rem] border border-slate-200/60 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 p-8 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-heading text-xl font-bold text-slate-800">Phone Search History</h2>
                            <p class="mt-1 text-sm text-slate-500">Your recent phone-to-NIN lookups</p>
                        </div>
                    </div>

                    <div class="p-0">
                        @if (!$latestVerifications->isEmpty())
                            @php
                                $currentPage = $latestVerifications->currentPage();
                                $perPage = $latestVerifications->perPage();
                                $serialNumber = ($currentPage - 1) * $perPage + 1;
                            @endphp
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr
                                            class="bg-brand-vibrant/5 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">
                                            <th class="px-8 py-5">#</th>
                                            <th class="px-6 py-5">Identity</th>
                                            <th class="px-8 py-5 text-right">Download</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($latestVerifications as $data)
                                            <tr class="group transition-colors hover:bg-slate-50/50">
                                                <td class="px-8 py-6">
                                                    <span
                                                        class="text-xs font-bold text-slate-400">{{ $serialNumber++ }}</span>
                                                </td>
                                                <td class="px-6 py-6">
                                                    <div class="flex items-center gap-4">

                                                        <div>
                                                            <div class="flex items-center gap-3 mb-1">
                                                                <p
                                                                    class="text-sm font-black text-brand-deep tracking-tight">
                                                                    {{ $data->idno }}</p>
                                                                <span
                                                                    class="inline-flex items-center rounded-full bg-brand-accent/10 px-2 py-0.5 text-[8px] font-black uppercase tracking-wider text-brand-accent border border-brand-accent/20">Verified</span>
                                                            </div>
                                                            <p
                                                                class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                                                {{ $data->trackingId }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-6 text-right">
                                                    <div class="dropdown inline-block">
                                                        <button
                                                            class="flex items-center gap-2 rounded-xl bg-brand-vibrant px-4 py-2.5 text-[10px] font-bold text-white shadow-lg shadow-brand-vibrant/20 transition-all hover:bg-brand-deep active:scale-95"
                                                            type="button" id="dropdownMenuButton{{ $data->id }}"
                                                            data-toggle="dropdown">
                                                            Get Slip <i data-lucide="chevron-down" class="h-3 w-3"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right animate-fade-in border-0 rounded-2xl shadow-2xl p-2 mt-2"
                                                            aria-labelledby="dropdownMenuButton{{ $data->id }}">
                                                            <a class="dropdown-item dropdown-option group flex items-center gap-3 rounded-xl px-4 py-3 text-xs font-bold text-slate-600 hover:bg-brand-vibrant/5 hover:text-brand-vibrant"
                                                                href="#" data-id="{{ $data->idno }}"
                                                                data-value="Regular">
                                                                <i data-lucide="file-text"
                                                                    class="h-4 w-4 text-slate-400 group-hover:text-brand-vibrant"></i>
                                                                Regular
                                                            </a>
                                                            <a class="dropdown-item dropdown-option group flex items-center gap-3 rounded-xl px-4 py-3 text-xs font-bold text-slate-600 hover:bg-brand-vibrant/5 hover:text-brand-vibrant"
                                                                href="#" data-id="{{ $data->idno }}"
                                                                data-value="Standard">
                                                                <i data-lucide="award"
                                                                    class="h-4 w-4 text-slate-400 group-hover:text-brand-vibrant"></i>
                                                                Standard
                                                            </a>
                                                            <a class="dropdown-item dropdown-option group flex items-center gap-3 rounded-xl px-4 py-3 text-xs font-bold text-slate-600 hover:bg-brand-vibrant/5 hover:text-brand-vibrant"
                                                                href="#" data-id="{{ $data->idno }}"
                                                                data-value="Premium">
                                                                <i data-lucide="star"
                                                                    class="h-4 w-4 text-slate-400 group-hover:text-brand-vibrant"></i>
                                                                Premium
                                                            </a>
                                                            <a class="dropdown-item dropdown-option group flex items-center gap-3 rounded-xl px-4 py-3 text-xs font-bold text-slate-600 hover:bg-brand-vibrant/5 hover:text-brand-vibrant"
                                                                href="#" data-id="{{ $data->idno }}"
                                                                data-value="Basic">
                                                                <i data-lucide="credit-card"
                                                                    class="h-4 w-4 text-slate-400 group-hover:text-brand-vibrant"></i>
                                                                Basic
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Pagination -->
                            <div class="p-8 border-t border-slate-100">
                                {{ $latestVerifications->links('vendor.pagination.bootstrap-4') }}
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-20 text-center">
                                <div
                                    class="bg-slate-50 h-20 w-20 rounded-3xl flex items-center justify-center mb-4 text-slate-200">
                                    <i data-lucide="history" class="h-10 w-10"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-800">History Empty</h3>
                                <p class="text-[11px] text-slate-400">Previous lookups will be stored here.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Popup Alert as Barrier -->
    <div id="overlay" style="display: none;"
        class="fixed inset-0 z-[100] flex justify-center items-start bg-slate-900/20 backdrop-blur-sm p-4 pt-24 sm:pt-32">
        <div class="w-full max-w-2xl opacity-0 transition-all duration-500 ease-out translate-y-[-1rem]"
            id="overlay-content">
            <div
                class="relative overflow-hidden rounded-[2rem] bg-brand-deep p-5 shadow-2xl shadow-brand-vibrant/20 backdrop-blur-xl border border-white/10">
                <!-- Decorative element -->
                <div class="absolute -right-12 -top-12 h-24 w-24 rounded-full bg-brand-accent/10 blur-2xl"></div>

                <div class="flex flex-col items-center gap-5 sm:flex-row sm:justify-between px-2">
                    <div class="flex items-center gap-4 text-left">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-500/20 text-rose-400">
                            <i data-lucide="alert-circle" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="font-heading text-base font-bold text-white tracking-tight">Pop-ups Restricted</h3>
                            <p class="text-xs font-medium text-white/60 leading-relaxed">Required to view and download
                                your slips.</p>
                        </div>
                    </div>
                    <button onclick="enablePopups()"
                        class="flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-white px-6 py-3 text-xs font-black text-brand-deep shadow-xl transition-all hover:bg-slate-50 active:scale-95">
                        <i data-lucide="unlock" class="h-4 w-4"></i>
                        Enable Pop-ups
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/nin-phone.js') }}"></script>
    <script>
        function checkPopupStatus() {
            if (localStorage.getItem('popupsAllowed') === 'true') {
                document.getElementById('overlay').style.display = 'none';
                return true;
            }
            return false;
        }

        function testPopups() {
            try {
                const testPopup = window.open('', '_blank', 'width=1,height=1,left=-9999,top=-9999');
                if (testPopup && !testPopup.closed) {
                    testPopup.close();
                    localStorage.setItem('popupsAllowed', 'true');
                    return true;
                }
            } catch (e) {
                console.error(e);
            }
            return false;
        }

        function showOverlayIfBlocked() {
            if (checkPopupStatus()) return;
            const overlay = document.getElementById('overlay');
            const content = document.getElementById('overlay-content');

            if (!testPopups()) {
                overlay.style.display = 'flex';
                // Trigger animation
                setTimeout(() => {
                    content.classList.remove('opacity-0', 'translate-y-[-1rem]');
                    content.classList.add('opacity-100', 'translate-y-0');
                }, 10);
            } else {
                overlay.style.display = 'none';
            }
        }

        function enablePopups() {
            if (testPopups()) {
                const content = document.getElementById('overlay-content');
                content.classList.add('opacity-0', 'translate-y-[-1rem]');
                setTimeout(() => {
                    document.getElementById('overlay').style.display = 'none';
                }, 500);
            } else {
                alert("Pop-ups are still blocked in your settings.");
            }
        }

        window.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            if (!checkPopupStatus()) {
                setTimeout(showOverlayIfBlocked, 500);
            }
        });
    </script>
@endpush

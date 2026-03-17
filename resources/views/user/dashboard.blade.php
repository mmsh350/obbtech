@extends('layouts.dashboard')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .service-hover {
            transition: all 0.3s ease;
        }

        .service-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
@endpush

@section('content')
    <div x-data="{ showWalletModal: false, showKycModal: {{ $kycPending ?? false ? 'true' : 'false' }} }">
        <div class="animate-fade-in mx-auto max-w-7xl px-4 py-4 sm:py-8 sm:px-6 lg:px-8">
            <!-- Wallets Section (Moved to top for mobile visibility) -->
            <div class="mb-6 grid grid-cols-2 gap-3 border-0 lg:grid-cols-2 lg:gap-8">
                <!-- Main Wallet -->
                <div
                    class="service-hover group relative flex flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-brand-deep p-3 text-center shadow-2xl shadow-brand-vibrant/20 lg:rounded-[2rem] lg:p-10">
                    <!-- Premium Glow Accents -->
                    <div
                        class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-brand-vibrant/20 blur-3xl transition-transform duration-1000 group-hover:scale-150 lg:-right-20 lg:-top-20 lg:h-64 lg:w-64">
                    </div>
                    <div
                        class="absolute -bottom-10 -left-10 h-32 w-32 rounded-full bg-brand-accent/10 blur-3xl transition-transform duration-1000 group-hover:scale-150 lg:-bottom-24 lg:-left-24 lg:h-64 lg:w-64">
                    </div>

                    <div class="relative z-10 flex flex-col items-center w-full">
                        <div
                            class="mb-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 backdrop-blur-xl border border-white/10 text-white shadow-inner lg:mb-6 lg:h-16 lg:w-16 lg:rounded-2xl">
                            <i data-lucide="wallet" class="h-4 w-4 lg:h-8 lg:w-8"></i>
                        </div>
                        <p
                            class="mb-0.5 text-[8px] font-black uppercase tracking-[0.2em] text-brand-vibrant/60 lg:mb-2 lg:text-xs">
                            Total Balance</p>
                        <h2 class="font-heading mb-3 text-lg font-black text-white lg:mb-8 lg:text-5xl">
                            <span
                                class="text-white/70">₦</span>{{ auth()->user()->wallet ? number_format(auth()->user()->wallet->balance, 2) : '0.00' }}
                        </h2>
                        <button type="button" @click.prevent="showWalletModal = true"
                            class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-white py-2 text-[9px] font-bold text-brand-deep shadow-xl transition-all hover:bg-slate-50 active:scale-95 lg:w-auto lg:px-10 lg:py-4 lg:text-sm lg:rounded-xl">
                            <i data-lucide="plus" class="h-2.5 w-2.5 lg:h-4 lg:w-4"></i> Fund Wallet
                        </button>
                    </div>
                </div>

                <!-- Bonus Wallet -->
                <div
                    class="service-hover group relative flex flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-brand-accent p-3 text-center shadow-lg shadow-brand-accent/20 lg:rounded-[2rem] lg:p-10">
                    <div
                        class="absolute right-0 top-0 -mr-10 -mt-10 h-20 w-20 rounded-full bg-white/10 opacity-30 blur-2xl transition-transform group-hover:scale-110 lg:h-48 lg:w-48">
                    </div>

                    <div class="relative z-10 flex flex-col items-center w-full">
                        <div
                            class="mb-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white shadow-sm lg:mb-6 lg:h-16 lg:w-16 lg:rounded-2xl">
                            <i data-lucide="gift" class="h-4 w-4 lg:h-8 lg:w-8"></i>
                        </div>
                        <p
                            class="mb-0.5 text-[8px] font-black uppercase tracking-widest text-white/70 lg:mb-2 lg:text-xs">
                            Bonus</p>
                        <h2 class="font-heading mb-3 text-lg font-black text-white lg:mb-8 lg:text-5xl">
                            <span
                                class="text-white/70">₦</span>{{ auth()->user()->wallet ? number_format(auth()->user()->wallet->bonus, 2) : '0.00' }}
                        </h2>
                        <a href="{{ route('user.wallet') }}"
                            class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-white py-2 text-[9px] font-bold text-brand-accent shadow-md transition-all hover:bg-slate-50 active:scale-95 lg:w-auto lg:px-8 lg:py-4 lg:text-sm lg:rounded-xl">
                            <i data-lucide="sparkles" class="h-2.5 w-2.5 lg:h-4 lg:w-4"></i> Claim
                        </a>
                    </div>
                </div>
            </div>

            <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <!-- Welcome Section -->
                <div>
                    <h1 class="font-heading mb-1 text-2xl font-bold text-brand-deep md:text-3xl">Welcome back,
                        {{ auth()->user()->name ?? 'User' }} 👋</h1>
                    <p class="text-xs font-medium text-slate-500 md:text-sm">Manage your identity services with OBBTech.</p>
                </div>
            </div>

            @include('common.message')

            <!-- Services Section -->
            <div class="mb-12">
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h3 class="font-heading text-2xl font-black text-brand-deep">Premium Services</h3>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Identity Verification Registry
                        </p>
                    </div>
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-vibrant/5 text-brand-vibrant shadow-sm">
                        <i data-lucide="layout-grid" class="h-5 w-5"></i>
                    </div>
                </div>

                <div class="grid border-0 grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 lg:gap-8">
                    @php
                        $services = [
                            [
                                'route' => 'user.verify-nin',
                                'title' => 'NIN Search',
                                'desc' => 'Verified record retrieval',
                                'icon' => 'nimc.png',
                                'color' => 'bg-emerald-50',
                                'iconColor' => 'text-emerald-600',
                            ],
                            [
                                'route' => 'user.verify-nin-phone',
                                'title' => 'Phone Link',
                                'desc' => 'Check NIN via mobile',
                                'icon' => 'nimc.png',
                                'color' => 'bg-indigo-50',
                                'iconColor' => 'text-indigo-600',
                            ],
                            [
                                'route' => 'user.verify-demo',
                                'title' => 'Demographic',
                                'desc' => 'Detail-based search',
                                'icon' => 'nimc.png',
                                'color' => 'bg-amber-50',
                                'iconColor' => 'text-amber-600',
                            ],
                            [
                                'route' => 'user.ipe',
                                'title' => 'Instant IPE',
                                'desc' => 'High-speed retrieval',
                                'icon' => 'nimc.png',
                                'color' => 'bg-rose-50',
                                'iconColor' => 'text-rose-600',
                            ],
                            [
                                'route' => 'user.verify-bvn',
                                'title' => 'BVN Verify',
                                'desc' => 'Bank details lookup',
                                'icon' => 'bvn.png',
                                'color' => 'bg-blue-50',
                                'iconColor' => 'text-blue-600',
                            ],
                            [
                                'route' => 'user.bvn-phone-search',
                                'title' => 'BVN Phone',
                                'desc' => 'Search BVN by phone',
                                'icon' => 'bvn.png',
                                'color' => 'bg-sky-50',
                                'iconColor' => 'text-sky-600',
                            ],
                            [
                                'route' => 'user.personalize-nin',
                                'title' => 'Personalize',
                                'desc' => 'Custom identity doc',
                                'icon' => 'nimc.png',
                                'color' => 'bg-purple-50',
                                'iconColor' => 'text-purple-600',
                            ],
                            [
                                'route' => 'user.nin-validation',
                                'title' => 'NIN Validate',
                                'desc' => 'NIMC record sync',
                                'icon' => 'nimc.png',
                                'color' => 'bg-teal-50',
                                'iconColor' => 'text-teal-600',
                            ],
                        ];
                    @endphp

                    @foreach ($services as $service)
                        <a href="{{ $service['route'] !== '#' ? route($service['route']) : '#' }}"
                            class="service-hover group relative block overflow-hidden rounded-2xl border border-slate-100 bg-white p-6 transition-all hover:border-brand-vibrant/20 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_20px_40px_rgba(59,130,246,0.1)]">
                            <!-- Background Decor -->
                            <div
                                class="absolute -right-4 -top-4 h-24 w-24 rounded-full {{ $service['color'] }} opacity-20 blur-2xl transition-transform duration-500 group-hover:scale-150">
                            </div>

                            <div class="relative z-10 flex flex-col h-full items-start">
                                <div
                                    class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 p-3 shadow-sm transition-all group-hover:bg-brand-vibrant group-hover:text-white">
                                    <img src="{{ asset('assets/images/' . $service['icon']) }}"
                                        alt="{{ $service['title'] }}" class="max-h-full max-w-full object-contain group-hover:brightness-200 group-hover:contrast-200">
                                </div>
                                <h5 class="mb-1 text-sm font-black text-brand-deep sm:text-base">{{ $service['title'] }}
                                </h5>
                                <p
                                    class="text-[10px] font-medium text-slate-400 group-hover:text-brand-vibrant/70 transition-colors">
                                    {{ $service['desc'] }}</p>

                                <div
                                    class="mt-4 flex items-center gap-1 text-[10px] font-bold uppercase tracking-widest text-brand-vibrant opacity-0 transition-all group-hover:opacity-100 translate-y-2 group-hover:translate-y-0">
                                    Launch Service <i data-lucide="arrow-right" class="h-3 w-3"></i>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Transactions Section -->
            <h3 class="font-heading mb-6 text-2xl font-bold text-indigo-950">Recent Transactions</h3>
            <div
                class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="p-6">
                    <!-- Desktop Table (Hidden on Mobile) -->
                    <div class="hidden md:block">
                        <div class="relative overflow-x-auto">
                            <table class="w-full whitespace-nowrap text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-slate-50 font-semibold text-slate-500">
                                        <th class="rounded-tl-xl px-6 py-4">ID</th>
                                        <th class="px-6 py-4">Reference No.</th>
                                        <th class="px-6 py-4">Transaction Details</th>
                                        <th class="px-6 py-4">Amount</th>
                                        <th class="px-6 py-4 text-center">Status</th>
                                        <th class="rounded-tr-xl px-6 py-4 text-center">Receipt</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @php
                                        $transactions = auth()->user()->transactions()->latest()->paginate(5);
                                        $serialNumber =
                                            ($transactions->currentPage() - 1) * $transactions->perPage() + 1;
                                    @endphp

                                    @forelse ($transactions as $data)
                                        <tr class="transition-colors hover:bg-slate-50/50">
                                            <td class="px-6 py-4 font-medium text-slate-600">{{ $serialNumber++ }}</td>
                                            <td class="px-6 py-4">
                                                <a target="_blank" href="{{ route('user.reciept', $data->referenceId) }}"
                                                    class="font-semibold text-indigo-600 hover:underline">
                                                    {{ strtoupper($data->referenceId) }}
                                                </a>
                                            </td>
                                            <td class="px-6 py-4">
                                                <p class="font-medium text-slate-700">{{ $data->service_type }}</p>
                                                <p class="mt-0.5 text-xs text-slate-500">
                                                    {{ Str::limit($data->service_description, 40) }}</p>
                                            </td>
                                            <td class="px-6 py-4 font-bold text-slate-800">
                                                &#8358;{{ number_format($data->amount, 2) }}</td>
                                            <td class="px-6 py-4 text-center">
                                                @php
                                                    $statusClass = match (strtolower($data->status)) {
                                                        'approved',
                                                        'successful'
                                                            => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                                        'rejected',
                                                        'failed'
                                                            => 'bg-red-100 text-red-700 border-red-200',
                                                        default => 'bg-amber-100 text-amber-700 border-amber-200',
                                                    };
                                                @endphp
                                                <span
                                                    class="{{ $statusClass }} rounded-full border px-3 py-1 text-xs font-bold">
                                                    {{ strtoupper($data->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <a target="_blank" href="{{ route('user.reciept', $data->referenceId) }}"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:border-indigo-200 hover:bg-slate-50 hover:text-indigo-600">
                                                    <i data-lucide="download" class="h-4 w-4"></i> Receipt
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-12 text-center font-medium text-slate-400">
                                                <div class="flex flex-col items-center justify-center">
                                                    <div
                                                        class="mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-slate-50">
                                                        <i data-lucide="inbox" class="h-8 w-8 text-slate-300"></i>
                                                    </div>
                                                    <p>No Transactions Available!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Mobile Cards (Visible only on Mobile) -->
                    <div class="space-y-4 md:hidden">
                        @forelse ($transactions as $data)
                            <div
                                class="rounded-2xl border border-slate-100 bg-slate-50/50 p-4 transition-all active:scale-[0.98]">
                                <div class="mb-3 flex items-start justify-between">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-white shadow-sm">
                                            <i data-lucide="activity" class="h-5 w-5 text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-black uppercase tracking-widest text-slate-400">
                                                #{{ $data->referenceId }}</p>
                                            <h4 class="font-heading text-sm font-bold text-indigo-950">
                                                {{ $data->service_type }}</h4>
                                        </div>
                                    </div>
                                    @php
                                        $statusClass = match (strtolower($data->status)) {
                                            'approved', 'successful' => 'bg-emerald-500',
                                            'rejected', 'failed' => 'bg-rose-500',
                                            default => 'bg-amber-500',
                                        };
                                    @endphp
                                    <span class="h-2 w-2 rounded-full {{ $statusClass }} animate-pulse"></span>
                                </div>

                                <div class="mb-4 text-xs font-medium text-slate-500">
                                    {{ Str::limit($data->service_description, 60) }}
                                </div>

                                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                                    <div>
                                        <p class="text-[10px] font-black uppercase tracking-tight text-slate-400">Amount
                                            Paid</p>
                                        <p class="font-heading text-lg font-black text-indigo-950">
                                            ₦{{ number_format($data->amount, 2) }}</p>
                                    </div>
                                    <a target="_blank" href="{{ route('user.reciept', $data->referenceId) }}"
                                        class="flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-100 transition-all hover:bg-indigo-700">
                                        <i data-lucide="download" class="h-3.5 w-3.5"></i> Receipt
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <i data-lucide="inbox" class="mx-auto mb-3 h-12 w-12 text-slate-200"></i>
                                <p class="text-sm font-medium text-slate-400">No transactions yet</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($transactions->hasPages())
                        <div class="mt-6 border-t border-slate-100 pt-6">
                            {{ $transactions->appends(request()->query())->links('vendor.pagination.bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modals -->
        <!-- KYC Modal -->
        <div x-show="showKycModal"
            class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto px-4 py-8"
            style="display: none;" x-cloak>

            <!-- Backdrop Focus Capture -->
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" x-show="showKycModal"
                x-transition.opacity></div>

            <!-- Panel -->
            <div class="relative m-auto w-full max-w-lg overflow-hidden rounded-[2rem] bg-white shadow-[0_20px_50px_rgba(0,0,0,0.2)]"
                x-show="showKycModal" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div class="relative p-8 text-center sm:p-10">
                    <!-- Decor -->
                    <div
                        class="absolute right-0 top-0 -mr-16 -mt-16 h-32 w-32 rounded-full bg-indigo-50 opacity-50 blur-3xl">
                    </div>

                    <div
                        class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                        <i data-lucide="shield-check" class="h-10 w-10"></i>
                    </div>

                    <h4 class="font-heading mb-3 text-2xl font-bold text-indigo-950">Verify Account</h4>
                    <p class="mb-8 text-sm font-medium text-slate-500">We're excited to have you on board! However, we need
                        to verify your identity before activating your account. Provide your BVN below.</p>

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl bg-red-50 p-4 text-left text-sm font-medium text-red-600">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 rounded-xl bg-red-50 p-4 text-left text-sm font-medium text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="verify" method="POST" action="{{ route('user.verify-user') }}" class="space-y-4">
                        @csrf
                        <div class="group relative text-left">
                            <label for="bvn"
                                class="ml-1 text-xs font-bold uppercase tracking-wider text-slate-700">Enter your BVN
                                No.</label>
                            <input type="text" id="bvn" name="bvn" maxlength="11" required
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-center text-lg font-bold tracking-widest text-indigo-950 outline-none transition-all placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-600"
                                placeholder="00000000000">
                        </div>

                        <button type="submit" id="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 py-4 text-lg font-bold text-white shadow-lg shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-indigo-300 active:scale-[0.98]">
                            <i data-lucide="check-circle" class="h-5 w-5"></i> Verify Now
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white py-3 font-semibold text-slate-500 transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            <i data-lucide="log-out" class="h-4 w-4"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Wallet Modal -->
        <div x-show="showWalletModal"
            class="fixed inset-0 z-[101] flex items-center justify-center overflow-y-auto px-4 py-8"
            style="display: none;" x-cloak>

            <!-- Backdrop Focus Capture -->
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
                @click="showWalletModal = false" x-show="showWalletModal" x-transition.opacity></div>

            <!-- Panel -->
            <div class="relative m-auto w-full max-w-lg overflow-hidden rounded-[2rem] bg-white shadow-[0_20px_50px_rgba(0,0,0,0.2)]"
                x-show="showWalletModal" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div class="relative">
                    <!-- Premium Header -->
                    <div class="bg-indigo-950 p-8 text-white relative overflow-hidden">
                        <!-- Decorative Bloom -->
                        <div class="absolute -right-16 -top-16 h-32 w-32 rounded-full bg-indigo-500/20 blur-2xl"></div>

                        <button type="button" @click="showWalletModal = false"
                            class="absolute right-6 top-6 z-20 rounded-full bg-white/10 p-2 text-white/60 transition-colors hover:bg-white/20 hover:text-white">
                            <i data-lucide="x" class="h-5 w-5"></i>
                        </button>

                        <div class="relative z-10 flex items-center gap-5">
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-xl border border-white/10">
                                <i data-lucide="landmark" class="h-7 w-7 text-indigo-400"></i>
                            </div>
                            <div>
                                <h4 class="font-heading text-xl font-black tracking-tight">Virtual Accounts</h4>
                                <p class="text-[10px] font-black uppercase tracking-widest text-indigo-300">Instant
                                    Automated Funding</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <p class="mb-8 text-sm font-medium leading-relaxed text-slate-500">Fund your wallet instantly by
                            making a transfer to any of the virtual account numbers listed below.</p>

                        <div class="space-y-4">
                            @if (auth()->user()->virtualAccount != null)
                                @foreach (auth()->user()->virtualAccount as $data)
                                    <div
                                        class="group flex items-center gap-4 rounded-[1.5rem] border border-slate-100 bg-slate-50 p-4 transition-all hover:border-indigo-200 hover:bg-indigo-50/30">
                                        <div
                                            class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white p-2 shadow-sm">
                                            <img src="{{ asset('assets/images/' . strtolower($data->bankName) . '.png') }}"
                                                alt="{{ $data->bankName }}" class="max-h-full max-w-full object-contain"
                                                onerror="this.src='/assets/images/bank-placeholder.png'">
                                        </div>
                                        <div class="flex-grow">
                                            <p
                                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-0.5">
                                                {{ $data->bankName }}</p>
                                            <p class="font-heading text-xl font-black tracking-widest text-indigo-950">
                                                {{ $data->accountNo }}</p>
                                            <p class="text-xs font-bold text-slate-600">
                                                {{ $data->accountName }}</p>
                                        </div>
                                        <button
                                            class="copy-account-number flex flex-shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white p-3 text-slate-600 shadow-sm transition-all hover:border-indigo-600 hover:text-indigo-600 active:scale-90"
                                            data-account="{{ $data->accountNo }}">
                                            <i data-lucide="copy" class="h-5 w-5"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div
                                    class="rounded-[2rem] border-2 border-dashed border-slate-200 bg-slate-50 p-10 text-center">
                                    <div
                                        class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-slate-300 shadow-sm">
                                        <i data-lucide="credit-card" class="h-8 w-8"></i>
                                    </div>
                                    <p class="mb-6 font-bold text-slate-600">No virtual accounts assigned yet.</p>
                                    @if (!auth()->user()->vwallet_is_created)
                                        <a href="{{ route('user.verify-user') }}"
                                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition-all hover:bg-indigo-700 shadow-lg shadow-indigo-100">
                                            <i data-lucide="refresh-cw" class="h-4 w-4"></i> Generate Permanent Account
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="mt-10 flex flex-col items-center gap-4 border-t border-slate-100 pt-8">
                            <a href="{{ route('user.wallet') }}"
                                class="flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white py-4 font-black uppercase tracking-widest text-xs text-indigo-600 transition-all hover:border-indigo-200 hover:bg-indigo-50">
                                <i data-lucide="external-link" class="h-4 w-4"></i> Full Wallet Statement
                            </a>

                            <div
                                class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                <i data-lucide="shield-check" class="h-3 w-3 text-emerald-500"></i> Secure Payment Gateway
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // KYC form submission
            const form = document.getElementById('verify');
            const submitButton = document.getElementById('submit');

            if (form && submitButton) {
                form.addEventListener('submit', function() {
                    const originalContent = submitButton.innerHTML;
                    submitButton.disabled = true;
                    submitButton.innerHTML =
                        '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Verifying...';
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                });
            }

            // Clipboard copy functionality
            document.querySelectorAll('.copy-account-number').forEach(button => {
                button.addEventListener('click', function() {
                    const acctNo = this.getAttribute('data-account');
                    const iconEl = this.querySelector('i');

                    navigator.clipboard.writeText(acctNo);

                    // Show success state
                    this.classList.replace('text-slate-600', 'text-emerald-600');
                    this.classList.replace('border-slate-200', 'border-emerald-200');
                    this.classList.add('bg-emerald-50');

                    if (iconEl) {
                        iconEl.setAttribute('data-lucide', 'check');
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }

                    setTimeout(() => {
                        // Revert to default state
                        this.classList.replace('text-emerald-600', 'text-slate-600');
                        this.classList.replace('border-emerald-200', 'border-slate-200');
                        this.classList.remove('bg-emerald-50');

                        if (iconEl) {
                            iconEl.setAttribute('data-lucide', 'copy');
                            if (typeof lucide !== 'undefined') lucide.createIcons();
                        }
                    }, 2000);
                });
            });
        });
    </script>
@endpush

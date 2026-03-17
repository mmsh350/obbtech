@extends('layouts.dashboard')

@section('title', 'Wallet')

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
    <div class="animate-fade-in mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <!-- Welcome Section -->
        <div class="mb-10">
            <h1 class="font-heading mb-2 text-3xl font-black text-brand-deep">Wallet Hub</h1>
            <div class="mt-1 h-1 w-12 rounded-full bg-brand-vibrant"></div>
            <p class="mt-2 text-sm font-medium text-slate-500">Manage your balances and transaction history</p>
        </div>

        @include('common.message')

        <!-- Wallets Hub (Enhanced) -->
        <div class="mb-10 border-0 grid grid-cols-2 gap-4 lg:grid-cols-2 lg:gap-10">
            <!-- Main Wallet -->
            <div
                class="service-hover group relative flex flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-brand-deep p-6 text-center shadow-2xl shadow-brand-vibrant/20 lg:p-12">
                <!-- Premium Glow Accents -->
                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-brand-vibrant/20 blur-3xl transition-transform duration-1000 group-hover:scale-150 lg:-right-20 lg:-top-20 lg:h-80 lg:w-80"></div>
                <div class="absolute -bottom-10 -left-10 h-32 w-32 rounded-full bg-brand-accent/10 blur-3xl transition-transform duration-1000 group-hover:scale-150 lg:-bottom-24 lg:-left-24 lg:h-80 lg:w-80"></div>

                <div class="relative z-10 flex flex-col items-center w-full">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-xl border border-white/10 text-white shadow-inner lg:mb-8 lg:h-20 lg:w-20 lg:rounded-3xl">
                        <i data-lucide="wallet" class="h-6 w-6 lg:h-10 lg:w-10"></i>
                    </div>
                    <p class="mb-1 text-[8px] font-black uppercase tracking-[0.2em] text-brand-vibrant/60 lg:mb-2 lg:text-xs text-white">Main Balance</p>
                    <h2 class="font-heading mb-6 text-2xl font-black text-white lg:mb-12 lg:text-6xl">
                        <span class="text-white/50">₦</span>{{ auth()->user()->wallet ? number_format(auth()->user()->wallet->balance, 2) : '0.00' }}
                    </h2>
                    <button data-bs-toggle="modal" data-bs-target="#walletModal"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-white py-3 text-[10px] font-black uppercase tracking-widest text-brand-deep shadow-xl transition-all hover:bg-brand-vibrant hover:text-white active:scale-95 lg:w-auto lg:px-12 lg:py-5 lg:text-sm lg:rounded-2xl">
                        <i data-lucide="plus-circle" class="h-4 w-4"></i> Fund Wallet
                    </button>
                </div>
            </div>

            <!-- Bonus Wallet -->
            <div
                class="service-hover group relative flex flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-brand-accent p-6 text-center shadow-2xl shadow-brand-accent/20 lg:p-12">
                <!-- Reward Glow -->
                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/20 blur-3xl transition-transform duration-1000 group-hover:scale-150 lg:-right-20 lg:-top-20 lg:h-80 lg:w-80"></div>

                <div class="relative z-10 flex flex-col items-center w-full">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-md border border-white/10 text-white shadow-inner lg:mb-8 lg:h-20 lg:w-20 lg:rounded-3xl">
                        <i data-lucide="gift" class="h-6 w-6 lg:h-10 lg:w-10"></i>
                    </div>
                    <p class="mb-1 text-[8px] font-black uppercase tracking-[0.2em] text-white/60 lg:mb-2 lg:text-xs">Reward Points</p>
                    <h2 class="font-heading mb-6 text-2xl font-black text-white lg:mb-12 lg:text-6xl">
                        <span class="text-white/50">₦</span>{{ auth()->user()->wallet ? number_format(auth()->user()->wallet->bonus, 2) : '0.00' }}
                    </h2>
                    <a href="{{ route('user.wallet') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-white/10 py-3 text-[10px] font-black uppercase tracking-widest text-white backdrop-blur-md border border-white/20 transition-all hover:bg-white/30 active:scale-95 shadow-xl lg:w-auto lg:px-12 lg:py-5 lg:text-sm lg:rounded-2xl">
                        <i data-lucide="sparkles" class="h-4 w-4"></i> Claim Bonus
                    </a>
                </div>
            </div>
        </div>

        <!-- Wallet Options Section (Tabbed approach with Alpine.js) -->
        <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.02)]"
            x-data="{ activeTab: 'transaction' }">
            <div class="border-b border-slate-100 px-8 pb-0 pt-8">
                <h4 class="font-heading mb-6 text-xl font-black text-brand-deep">Wallet Operations</h4>

                <!-- Tab Headers -->
                <div class="hide-scrollbar flex gap-4 overflow-x-auto sm:gap-10">
                    <button @click="activeTab = 'transaction'"
                        :class="{ 'border-brand-vibrant text-brand-vibrant': activeTab === 'transaction', 'border-transparent text-slate-400 hover:text-slate-600': activeTab !== 'transaction' }"
                        class="whitespace-nowrap border-b-2 px-2 py-4 text-xs font-black uppercase tracking-widest transition-all">
                        Recent Activity
                    </button>
                    <button @click="activeTab = 'vwallet'"
                        :class="{ 'border-brand-vibrant text-brand-vibrant': activeTab === 'vwallet', 'border-transparent text-slate-400 hover:text-slate-600': activeTab !== 'vwallet' }"
                        class="whitespace-nowrap border-b-2 px-2 py-4 text-xs font-black uppercase tracking-widest transition-all">
                        Funding Channels
                    </button>
                    <button @click="activeTab = 'claim'"
                        :class="{ 'border-brand-vibrant text-brand-vibrant': activeTab === 'claim', 'border-transparent text-slate-400 hover:text-slate-600': activeTab !== 'claim' }"
                        class="whitespace-nowrap border-b-2 px-2 py-4 text-xs font-black uppercase tracking-widest transition-all">
                        Reward Center
                    </button>
                </div>
            </div>

            <div class="p-6">
                <!-- Transactions Tab -->
                <div x-show="activeTab === 'transaction'" x-transition:enter="transition ease-out duration-300 delay-100"
                    x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                    style="display: none;">
                    <!-- Desktop Table (Hidden on Mobile) -->
                    <div class="hidden md:block">
                        <div class="relative overflow-x-auto">
                            <table class="w-full whitespace-nowrap text-left text-sm">
                                <thead>
                                        <tr class="bg-slate-50 font-black text-[10px] uppercase tracking-widest text-slate-400">
                                            <th class="px-6 py-4">Ref. ID</th>
                                            <th class="px-6 py-4">Transaction Details</th>
                                            <th class="px-6 py-4">Gateway</th>
                                            <th class="px-6 py-4">Amount</th>
                                            <th class="px-6 py-4 text-center">Status</th>
                                            <th class="px-6 py-4 text-right">Receipt</th>
                                        </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @php
                                        $transactions = auth()->user()->transactions()->latest()->paginate(10);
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
                                                <td class="px-6 py-5">
                                                    <p class="font-black text-brand-deep leading-tight">{{ $data->service_type }}</p>
                                                    <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                                                        {{ Str::limit($data->service_description, 40) }}</p>
                                                </td>
                                                <td class="px-6 py-5 text-xs font-bold text-slate-500 lowercase tracking-widest">{{ $data->gateway }}</td>
                                                <td class="px-6 py-5 font-black text-brand-deep">
                                                    ₦{{ number_format($data->amount, 2) }}</td>
                                                <td class="px-6 py-5 text-center">
                                                    @php
                                                        $statusClass = match (strtolower($data->status)) {
                                                            'approved', 'successful' => 'bg-emerald-100 text-emerald-600',
                                                            'rejected', 'failed' => 'bg-rose-100 text-rose-600',
                                                            default => 'bg-amber-100 text-amber-600',
                                                        };
                                                    @endphp
                                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[10px] font-black uppercase {{ $statusClass }}">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                        {{ $data->status }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-5 text-right">
                                                    <a target="_blank" href="{{ route('user.reciept', $data->referenceId) }}"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-100 bg-white text-slate-400 shadow-sm transition-all hover:border-brand-vibrant/20 hover:bg-brand-vibrant/5 hover:text-brand-vibrant">
                                                        <i data-lucide="file-text" class="h-4 w-4"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-6 py-12 text-center font-medium text-slate-400">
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
                                            <i data-lucide="activity" class="h-5 w-5 text-brand-vibrant"></i>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                                                #{{ $data->referenceId }}</p>
                                            <h4 class="font-heading text-sm font-black text-brand-deep">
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

                                <div class="mb-4 text-xs font-medium text-slate-500 leading-relaxed">
                                    <p>{{ Str::limit($data->service_description, 60) }}</p>
                                    <p class="mt-1 font-bold text-brand-vibrant/80 uppercase tracking-tighter text-[10px]">Via
                                        {{ $data->gateway }}</p>
                                </div>

                                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                                    <div>
                                        <p class="text-[10px] font-black uppercase tracking-tight text-slate-400">Amount
                                            Processed</p>
                                        <p class="font-heading text-lg font-black text-brand-deep">
                                            ₦{{ number_format($data->amount, 2) }}</p>
                                    </div>
                                    <a target="_blank" href="{{ route('user.reciept', $data->referenceId) }}"
                                        class="flex items-center gap-2 rounded-xl bg-brand-vibrant px-4 py-2 text-xs font-black text-white shadow-lg shadow-brand-vibrant/20 active:scale-95">
                                        <i data-lucide="download" class="h-3.5 w-3.5"></i> Receipt
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <i data-lucide="inbox" class="mx-auto mb-3 h-12 w-12 text-slate-200"></i>
                                <p class="text-sm font-medium text-slate-400">No transactions recorded yet</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($transactions->hasPages())
                        <div class="mt-6 border-t border-slate-100 pt-6">
                            {{ $transactions->appends(request()->query())->links('vendor.pagination.bootstrap-4') }}
                        </div>
                    @endif
                </div>

                <!-- Payments Channel Tab -->
                <div x-show="activeTab === 'vwallet'" x-transition:enter="transition ease-out duration-300 delay-100"
                    x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                    style="display: none;">
                    <div class="max-w-3xl">
                        <div class="mb-6 rounded-2xl border border-slate-100 bg-slate-50 p-6">
                            <h5 class="mb-2 font-bold text-slate-800">Fund Wallet Instantly</h5>
                            <p class="text-sm text-slate-600">Transfer funds to any of your dedicated virtual accounts
                                below
                                to fund your wallet instantly.</p>
                        </div>

                        <div class="space-y-4">
                            @if (auth()->user()->virtualAccount != null)
                                @foreach (auth()->user()->virtualAccount as $data)
                                    <div
                                        class="group flex items-center gap-5 rounded-2xl border border-slate-200 bg-white p-5 transition-all hover:border-brand-vibrant/20 hover:shadow-md">
                                        <div
                                            class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-slate-50 p-2 shadow-sm">
                                            <img src="{{ asset('assets/images/' . strtolower($data->bankName) . '.png') }}"
                                                alt="{{ $data->bankName }}" class="max-h-full max-w-full object-contain">
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-0.5">
                                                {{ $data->bankName }}</p>
                                            <p class="font-heading text-xl font-black tracking-widest text-brand-deep">
                                                {{ $data->accountNo }}</p>
                                            <p class="text-xs font-bold text-slate-600">
                                                {{ $data->accountName }}</p>
                                        </div>
                                        <button
                                            class="copy-account-number flex flex-shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white p-3 text-slate-600 shadow-sm transition-all hover:border-brand-vibrant hover:text-brand-vibrant active:scale-90"
                                            data-account="{{ $data->accountNo }}">
                                            <i data-lucide="copy" class="h-5 w-5"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-8 text-center">
                                    <i data-lucide="credit-card" class="mx-auto mb-4 h-12 w-12 text-slate-300"></i>
                                    <p class="mb-4 font-medium text-slate-600">You have not generated any virtual accounts
                                        yet.</p>
                                    @if (!auth()->user()->vwallet_is_created)
                                        <a href="{{ route('user.verify-user') }}"
                                            class="inline-flex items-center gap-2 rounded-xl bg-brand-vibrant px-8 py-4 text-xs font-black uppercase tracking-widest text-white transition-all hover:bg-brand-deep shadow-xl shadow-brand-vibrant/20 active:scale-95">
                                            <i data-lucide="plus-circle" class="h-5 w-5"></i> Generate My Account
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Bonus Claim Tab -->
                <div x-show="activeTab === 'claim'" x-transition:enter="transition ease-out duration-300 delay-100"
                    x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                    style="display: none;">
                    @if (!$users->isEmpty())
                        @php
                            $currentPage = $users->currentPage();
                            $perPage = $users->perPage();
                            $serialNumber = ($currentPage - 1) * $perPage + 1;
                        @endphp
                        <div class="relative overflow-x-auto">
                            <table class="w-full whitespace-nowrap text-left text-sm">
                                <thead>
                                    <tr class="border-b border-indigo-100 bg-indigo-50 font-semibold text-indigo-900">
                                        <th class="w-16 rounded-tl-xl px-6 py-4">ID</th>
                                        <th class="px-6 py-4">Referred Email Address</th>
                                        <th class="px-6 py-4">Claim Amount</th>
                                        <th class="rounded-tr-xl px-6 py-4 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($users as $data)
                                        <tr class="transition-colors hover:bg-slate-50/50">
                                            <td class="px-6 py-4 font-medium text-slate-600">{{ $serialNumber++ }}</td>
                                            <td class="px-6 py-4 font-medium text-slate-800">{{ $data->email }}</td>
                                            <td class="px-6 py-4 font-bold text-emerald-600">
                                                &#8358;{{ number_format($data->total_bonus_amount, 2) }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if ($data->transactions_count >= ($transaction_count ?? 1) && $data->claim_id == 0)
                                                    <a href="{{ route('user.claim-bonus', $data->id) }}"
                                                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-600">
                                                        <i data-lucide="coins" class="h-4 w-4"></i> Claim Now
                                                    </a>
                                                @elseif ($data->claim_id == 1)
                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                                                        <i data-lucide="check" class="h-3 w-3"></i> Claimed
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                                                        <i data-lucide="clock" class="h-3 w-3"></i> Pending
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-6">
                            {{ $users->links('vendor.pagination.tailwind') }}
                        </div>
                    @else
                        <div class="mx-auto max-w-lg py-12 text-center">
                            <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-slate-50">
                                <i data-lucide="users" class="h-12 w-12 text-slate-300"></i>
                            </div>
                            <h5 class="mb-3 text-xl font-bold text-slate-800">No Referrals Yet!</h5>
                            <p class="font-medium leading-relaxed text-slate-500"> You have not referred any accounts yet.
                                Invite friends and family to join and earn rewards when they complete the required number of
                                transactions!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Modal -->
    <div class="modal fade" id="walletModal" tabindex="-1" aria-labelledby="walletModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered relative max-w-lg">
            <div
                class="modal-content overflow-hidden rounded-[2rem] border-0 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.1)]">
                <div class="relative p-6 sm:p-8">
                    <!-- Close button for modal -->
                    <button type="button"
                        class="absolute right-6 top-6 text-slate-400 transition-colors hover:text-slate-600"
                        data-bs-dismiss="modal" aria-label="Close">
                        <i data-lucide="x" class="h-6 w-6"></i>
                    </button>

                    <h4 class="font-heading mb-2 text-2xl font-bold text-indigo-950">Fund Wallet</h4>
                    <p class="mb-6 text-sm font-medium text-slate-500">Fund your wallet instantly by depositing into your
                        virtual account number.</p>

                    <div class="space-y-4">
                        @if (auth()->user()->virtualAccount != null)
                            @foreach (auth()->user()->virtualAccount as $data)
                                <div
                                    class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-colors hover:border-indigo-200 hover:bg-indigo-50/50">
                                    <div
                                        class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white p-2 shadow-sm">
                                        <img src="{{ asset('assets/images/' . strtolower($data->bankName) . '.png') }}"
                                            alt="{{ $data->bankName }}" class="max-h-full max-w-full object-contain">
                                    </div>
                                    <div class="flex-grow">
                                        <p class="text-sm font-bold text-slate-800">{{ $data->accountName }}</p>
                                        <p class="font-heading text-lg font-bold tracking-wider text-indigo-600">
                                            {{ $data->accountNo }}</p>
                                        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">
                                            {{ $data->bankName }}</p>
                                    </div>
                                    <button
                                        class="copy-account-number tooltip flex flex-shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white p-2.5 text-slate-600 shadow-sm transition-colors hover:border-indigo-200 hover:text-indigo-600"
                                        data-account="{{ $data->accountNo }}" title="Copy Account">
                                        <i data-lucide="copy" class="h-5 w-5"></i>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-6 text-center">
                                <i data-lucide="credit-card" class="mx-auto mb-3 h-10 w-10 text-slate-400"></i>
                                <p class="mb-4 font-medium text-slate-600">No virtual account found.</p>
                                @if (!auth()->user()->vwallet_is_created)
                                    <a href="{{ route('user.verify-user') }}"
                                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white transition-colors hover:bg-indigo-700">
                                        <i data-lucide="refresh-cw" class="h-4 w-4"></i> Generate Account
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-col items-center gap-4 border-t border-slate-100 pt-8">
                        <a href="{{ route('user.support') }}"
                            class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 transition-colors hover:text-rose-500">
                            <i data-lucide="help-circle" class="h-4 w-4"></i> Funds not received? Contact OBBTech Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Clipboard copy functionality
            document.querySelectorAll('.copy-account-number').forEach(button => {
                button.addEventListener('click', function() {
                    const acctNo = this.getAttribute('data-account');
                    const iconEl = this.querySelector('i');
                    const isIconOnly = !this.textContent.trim().includes('Copy');

                    navigator.clipboard.writeText(acctNo);

                    // Show success state
                    this.classList.replace('text-slate-600', 'text-emerald-600');
                    this.classList.replace('border-slate-200', 'border-emerald-200');
                    if (this.classList.contains('bg-white')) {
                        this.classList.replace('bg-white', 'bg-emerald-50');
                    } else if (this.classList.contains('bg-slate-50')) {
                        this.classList.replace('bg-slate-50', 'bg-emerald-50');
                    }

                    if (iconEl) {
                        iconEl.setAttribute('data-lucide', 'check-check');
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }

                    if (!isIconOnly) {
                        this.innerHTML =
                            `<i data-lucide="check-check" class="w-4 h-4"></i> Copied!`;
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }

                    setTimeout(() => {
                        // Revert to default state
                        this.classList.replace('text-emerald-600', 'text-slate-600');
                        this.classList.replace('border-emerald-200', 'border-slate-200');
                        if (this.classList.contains('bg-emerald-50')) {
                            this.classList.replace('bg-emerald-50', isIconOnly ?
                                'bg-white' : 'bg-slate-50');
                        }

                        if (iconEl) {
                            iconEl.setAttribute('data-lucide', 'copy');
                            if (typeof lucide !== 'undefined') lucide.createIcons();
                        }

                        if (!isIconOnly) {
                            this.innerHTML =
                                `<i data-lucide="copy" class="w-4 h-4"></i> Copy`;
                            if (typeof lucide !== 'undefined') lucide.createIcons();
                        }
                    }, 2000);
                });
            });

            // Re-render lucide icons if alpine changes tab DOM slightly
            document.addEventListener('alpine:initialized', () => {
                Alpine.effect(() => {
                    const tab = Alpine.store('activeTab');
                    setTimeout(() => {
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }, 50);
                })
            })
        });
    </script>
@endpush

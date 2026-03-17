@extends('layouts.dashboard')

@section('title', 'User Details')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-heading text-2xl font-bold text-indigo-950">User Details</h2>
            <p class="mt-1 text-sm text-slate-500">View comprehensive account details, history, and records</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-600 shadow-sm transition-all hover:bg-slate-50 hover:text-indigo-600">
                <i data-lucide="arrow-left"
                   class="h-4 w-4"></i>
                Back
            </a>
            <a href="{{ route('admin.user.edit', $user) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-transparent bg-indigo-600 px-4 py-2 font-semibold text-white shadow-sm transition-all hover:bg-indigo-700">
                <i data-lucide="edit"
                   class="h-4 w-4"></i>
                Edit User
            </a>
        </div>
    </div>

    @include('common.message')

    <!-- Tabs Navigation -->
    <div class="mb-6 flex w-full max-w-md space-x-1 rounded-xl bg-slate-100 p-1">
        <button onclick="switchTab('profile')"
                id="tab-btn-profile"
                class="w-full rounded-lg bg-white px-3 py-2.5 text-sm font-semibold text-indigo-700 shadow transition-all focus:outline-none">
            <div class="flex items-center justify-center gap-2">
                <i data-lucide="user"
                   class="h-4 w-4"></i> Profile Details
            </div>
        </button>
        <button onclick="switchTab('transaction')"
                id="tab-btn-transaction"
                class="w-full rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-600 transition-all hover:bg-white/60 focus:outline-none">
            <div class="flex items-center justify-center gap-2">
                <i data-lucide="history"
                   class="h-4 w-4"></i> Transactions
            </div>
        </button>
    </div>

    <!-- Tab Content -->
    <div>
        <!-- Profile Tab -->
        <div id="tab-content-profile"
             class="animate-fade-in block">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left Profile Card -->
                <div
                     class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div class="relative h-32 bg-gradient-to-r from-indigo-500 to-indigo-700">
                        <div
                             class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20">
                        </div>
                    </div>
                    <div class="-mt-16 flex flex-col items-center p-6">
                        <div
                             class="relative mb-6 h-32 w-32 overflow-hidden rounded-[2.5rem] border-8 border-white bg-white shadow-xl">
                            @if ($user->profile_pic)
                                <img src="data:image/jpeg;base64,{{ $user->profile_pic }}"
                                     alt="Profile Picture"
                                     class="h-full w-full object-cover">
                            @else
                                @php
                                    $initials = collect(explode(' ', $user->name))
                                        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                        ->join('');
                                @endphp
                                <div
                                     class="flex h-full w-full items-center justify-center bg-indigo-100 bg-gradient-to-br from-indigo-100 to-indigo-200 text-4xl font-bold text-indigo-600">
                                    {{ $initials }}
                                </div>
                            @endif
                        </div>

                        <h3 class="font-heading text-xl font-bold text-slate-800">{{ $user->name }}</h3>
                        <p class="mb-4 text-sm font-medium text-slate-500">{{ $user->email }}</p>

                        <span
                              class="{{ $user->is_active ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-rose-600/10' }} mb-6 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset">
                            <span
                                  class="{{ $user->is_active ? 'bg-emerald-600' : 'bg-rose-600' }} h-1.5 w-1.5 rounded-full"></span>
                            {{ $user->is_active ? 'Active Account' : 'Inactive Account' }}
                        </span>

                        @if ($user->referred_by && ($referrer = \App\Models\User::find($user->referred_by)))
                            <div class="w-full rounded-2xl border border-slate-100 bg-slate-50 p-4 text-left">
                                <h6 class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Referred By
                                </h6>
                                <div class="flex items-center gap-3">
                                    <div
                                         class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-indigo-500 shadow-sm">
                                        <i data-lucide="link"
                                           class="h-5 w-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $referrer->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $referrer->email }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Profile Content -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Main Account Details -->
                    <div
                         class="rounded-[2rem] border border-slate-100 bg-white p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:p-8">
                        <h3 class="font-heading mb-6 flex items-center gap-2 text-lg font-bold text-slate-800">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                                <i data-lucide="info"
                                   class="h-4 w-4"></i>
                            </div>
                            Account Details
                        </h3>

                        <div class="grid grid-cols-1 gap-x-8 gap-y-6 border-0 md:grid-cols-2">
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Email Address</p>
                                <p class="text-base font-medium text-slate-800">{{ $user->email }}</p>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Phone Number</p>
                                <p class="text-base font-medium text-slate-800">{{ $user->phone_number ?: 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Access Role</p>
                                <span
                                      class="inline-flex items-center rounded-lg border border-indigo-100 bg-indigo-50 px-2.5 py-1 text-sm font-semibold text-indigo-700">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Wallet Balance</p>
                                <p class="text-lg font-bold text-emerald-600">
                                    ₦{{ number_format(optional($user->wallet)->balance, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Secondary Info -->
                    <div
                         class="rounded-[2rem] border border-slate-100 bg-white p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:p-8">
                        <h3 class="font-heading mb-6 flex items-center gap-2 text-lg font-bold text-slate-800">
                            <div
                                 class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                                <i data-lucide="tag"
                                   class="h-4 w-4"></i>
                            </div>
                            Additional Information
                        </h3>

                        <div class="grid grid-cols-1 gap-x-8 gap-y-6 border-0 md:grid-cols-2">
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Primary Wallet</p>
                                <p
                                   class="{{ $user->wallet_is_created ? 'text-emerald-600' : 'text-slate-400' }} text-sm font-medium">
                                    <i data-lucide="{{ $user->wallet_is_created ? 'check-circle' : 'x-circle' }}"
                                       class="mr-1 inline h-4 w-4"></i>
                                    {{ $user->wallet_is_created ? 'Created & Active' : 'Not Created' }}
                                </p>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Virtual Wallet</p>
                                <p
                                   class="{{ $user->vwallet_is_created ? 'text-emerald-600' : 'text-slate-400' }} text-sm font-medium">
                                    <i data-lucide="{{ $user->vwallet_is_created ? 'check-circle' : 'x-circle' }}"
                                       class="mr-1 inline h-4 w-4"></i>
                                    {{ $user->vwallet_is_created ? 'Created & Active' : 'Not Created' }}
                                </p>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-semibold text-slate-500">Referral Code / Bonus</p>
                                <p class="text-base font-medium text-slate-800">
                                    <span
                                          class="mr-2 rounded border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-indigo-700">{{ strtoupper($user->referral_code) }}</span>
                                    <span
                                          class="font-bold text-emerald-600">₦{{ number_format($user->referral_bonus, 2) }}</span>
                                </p>
                            </div>
                            <div></div> <!-- empty placeholder grid item -->

                            <div class="border-t border-slate-100 pt-4">
                                <p class="mb-1 text-sm font-semibold text-slate-500">Account Created At</p>
                                <p class="text-base font-medium text-slate-800">
                                    {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</p>
                            </div>
                            <div class="border-t border-slate-100 pt-4">
                                <p class="mb-1 text-sm font-semibold text-slate-500">Last Updated</p>
                                <p class="text-base font-medium text-slate-800">
                                    {{ $user->updated_at ? $user->updated_at->format('M d, Y') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transactions Tab -->
        <div id="tab-content-transaction"
             class="animate-fade-in hidden">
            <div
                 class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/50 p-6 sm:p-8">
                    <div>
                        <h3 class="font-heading text-lg font-bold text-slate-800">Latest Transactions</h3>
                        <p class="mt-1 text-sm text-slate-500">Showing the last 20 records. <span
                                  class="text-rose-500">Click a receipt button to view or download.</span></p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    @if ($transactions->count())
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr
                                    class="border-b border-slate-100 bg-slate-50/50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="px-6 py-4">#</th>
                                    <th class="px-6 py-4">Reference No.</th>
                                    <th class="px-6 py-4">Service Details</th>
                                    <th class="px-6 py-4">Amount</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Receipt</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($transactions as $data)
                                    <tr class="transition-colors hover:bg-slate-50/50">
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-500">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4">
                                            <a target="_blank"
                                               href="{{ route('admin.reciept', $data->referenceId) }}"
                                               class="font-mono text-sm font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                {{ strtoupper($data->referenceId) }}
                                            </a>
                                        </td>
                                        <td class="max-w-xs px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-slate-800">{{ $data->service_type }}</span>
                                                <span
                                                      class="truncate text-xs font-medium text-slate-500">{{ $data->service_description }}</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4">
                                            <span
                                                  class="font-bold text-slate-800">₦{{ number_format($data->amount, 2) }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4">
                                            @if ($data->status == 'Approved')
                                                <span
                                                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Approved
                                                </span>
                                            @elseif($data->status == 'Rejected')
                                                <span
                                                      class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/10">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span> Rejected
                                                </span>
                                            @else
                                                <span
                                                      class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span>
                                                    {{ ucfirst($data->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right">
                                            <a target="_blank"
                                               href="{{ route('admin.reciept', $data->referenceId) }}"
                                               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-indigo-50 hover:text-indigo-600">
                                                <i data-lucide="download"
                                                   class="h-4 w-4"></i> Download
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-16 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <img class="mb-6 w-48 opacity-75"
                                     src="{{ asset('assets/images/no-transaction.gif') }}"
                                     alt="No Data">
                                <h4 class="mb-1 text-lg font-bold text-slate-700">No Transactions Found</h4>
                                <p class="text-sm font-medium">This user hasn't made any transactions yet.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function switchTab(tabId) {
            // Handle content switching
            document.getElementById('tab-content-profile').classList.add('hidden');
            document.getElementById('tab-content-profile').classList.remove('block');

            document.getElementById('tab-content-transaction').classList.add('hidden');
            document.getElementById('tab-content-transaction').classList.remove('block');

            document.getElementById('tab-content-' + tabId).classList.add('block');
            document.getElementById('tab-content-' + tabId).classList.remove('hidden');

            // Handle button styling
            const activeClasses = ['bg-white', 'text-indigo-700', 'shadow'];
            const inactiveClasses = ['text-slate-600', 'hover:bg-white/60'];

            const btnProfile = document.getElementById('tab-btn-profile');
            const btnTransaction = document.getElementById('tab-btn-transaction');

            if (tabId === 'profile') {
                btnProfile.classList.add(...activeClasses);
                btnProfile.classList.remove(...inactiveClasses);

                btnTransaction.classList.add(...inactiveClasses);
                btnTransaction.classList.remove(...activeClasses);
            } else {
                btnTransaction.classList.add(...activeClasses);
                btnTransaction.classList.remove(...inactiveClasses);

                btnProfile.classList.add(...inactiveClasses);
                btnProfile.classList.remove(...activeClasses);
            }
        }
    </script>
@endpush

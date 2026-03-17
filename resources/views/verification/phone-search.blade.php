@extends('layouts.dashboard')

@section('title', 'BVN Phone Search')

@section('content')
    <div class="space-y-8">
        <!-- Header Section -->
        <div class="relative overflow-hidden rounded-[2.5rem] bg-brand-deep p-8 shadow-2xl shadow-brand-vibrant/10">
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
                        <h1 class="font-heading text-3xl font-black tracking-tight text-white">BVN Phone Search</h1>
                        <p class="mt-1 font-medium text-white/60">Identify the phone numbers linked to a specific BVN
                            record</p>
                    </div>
                </div>
                <div class="flex flex-col items-end">
                    <div class="rounded-2xl bg-white/5 px-4 py-2 backdrop-blur-md border border-white/10">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-brand-vibrant/60">Service Fee</p>
                        <p class="text-xl font-black text-white">₦ {{ number_format($ServiceFee->amount, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        @include('common.message')

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Form Section -->
            <div class="lg:col-span-4">
                <div class="sticky top-8 rounded-[2.5rem] border border-slate-200/60 bg-white p-8 shadow-sm">
                    <div class="mb-8 flex items-center justify-between">
                        <h2 class="font-heading text-xl font-bold text-brand-deep">New Request</h2>
                        <span
                            class="inline-flex items-center rounded-full bg-brand-vibrant/5 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-vibrant">Premium</span>
                    </div>

                    <form id="validation-form" method="POST" action="{{ route('user.bvn-phone-request') }}"
                        class="space-y-4">
                        @csrf

                        <div>
                            <label for="phone_number"
                                class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">Phone
                                Number</label>
                            <div class="group relative">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                                    <i data-lucide="smartphone" class="h-4 w-4"></i>
                                </div>
                                <input type="text" id="phone_number" name="phone_number" maxlength="11" required
                                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-bold text-brand-deep"
                                    placeholder="Enter 11-digit Phone">
                            </div>
                        </div>

                        <div>
                            <label for="name"
                                class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">Full
                                Name</label>
                            <div class="group relative">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                                    <i data-lucide="user" class="h-4 w-4"></i>
                                </div>
                                <input type="text" id="name" name="name" required
                                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-bold text-brand-deep"
                                    placeholder="Enter Full Name">
                            </div>
                        </div>

                        <div class="rounded-2xl bg-indigo-50 p-4 border border-indigo-100/50">
                            <div class="flex gap-3">
                                <i data-lucide="clock" class="h-5 w-5 text-indigo-600 shrink-0"></i>
                                <p class="text-xs font-medium leading-relaxed text-indigo-800">
                                    <span class="font-black uppercase tracking-wider">Note:</span> Results are typically
                                    processed within <span class="font-bold underline decoration-indigo-300">6-24
                                        hours</span>.
                                </p>
                            </div>
                        </div>

                        <button type="submit" id="submit"
                            class="group relative flex w-full items-center justify-center gap-3 overflow-hidden rounded-2xl bg-brand-vibrant py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-brand-vibrant/20 transition-all hover:bg-brand-deep active:scale-[0.98]">
                            <i data-lucide="search" class="h-5 w-5"></i>
                            Initiate Search
                        </button>
                    </form>
                </div>
            </div>

            <!-- History Section -->
            <div class="lg:col-span-8">
                <div
                    class="rounded-[2.5rem] border border-slate-200/60 bg-white shadow-sm overflow-hidden min-h-[600px] flex flex-col">
                    <div class="border-b border-slate-100 bg-slate-50/50 p-8 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-heading text-xl font-bold text-slate-800">Search History</h2>
                            <p class="mt-1 text-sm text-slate-500">Track and view your previous phone search results</p>
                        </div>
                    </div>

                    <div class="flex-1 overflow-x-auto p-4 sm:p-8">
                        @if (!$bvns->isEmpty())
                            @php
                                $currentPage = $bvns->currentPage();
                                $perPage = $bvns->perPage();
                                $serialNumber = ($currentPage - 1) * $perPage + 1;
                            @endphp
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                        <th class="pb-6 pl-4">SN</th>
                                        <th class="pb-6">Identification</th>
                                        <th class="pb-6 text-center">Status</th>
                                        <th class="pb-6 text-right pr-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach ($bvns as $data)
                                        <tr class="group transition-colors hover:bg-slate-50/50">
                                            <td class="py-5 pl-4">
                                                <span
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-[10px] font-bold text-slate-500 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors">
                                                    {{ $serialNumber++ }}
                                                </span>
                                            </td>
                                            <td class="py-5">
                                                <div class="flex flex-col gap-1">
                                                    <span
                                                        class="text-sm font-bold text-slate-700">{{ $data->phone_number }}</span>
                                                    <div
                                                        class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                                        REF: {{ $data->refno }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-5">
                                                <div class="flex justify-center">
                                                    @if ($data->status == 'resolved')
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-600 ring-1 ring-inset ring-emerald-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-emerald-600"></span>
                                                            Resolved
                                                        </span>
                                                    @elseif($data->status == 'rejected')
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-600 ring-1 ring-inset ring-rose-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-rose-600"></span> Rejected
                                                        </span>
                                                    @elseif($data->status == 'pending')
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-600 ring-1 ring-inset ring-amber-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-amber-600"></span> Pending
                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full bg-slate-50 px-3 py-1 text-xs font-bold text-slate-600 ring-1 ring-inset ring-slate-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-slate-600"></span>
                                                            {{ Str::title($data->status) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-5 pr-4 text-right">
                                                <button type="button" data-bs-toggle="modal"
                                                    data-reason="{{ $data->reason }}" data-bs-target="#reason"
                                                    class="inline-flex h-9 items-center gap-2 rounded-xl bg-slate-50 px-4 text-xs font-bold text-slate-600 transition-all hover:bg-indigo-600 hover:text-white group/btn">
                                                    <i data-lucide="eye"
                                                        class="h-4 w-4 transition-transform group-hover/btn:scale-110"></i>
                                                    View Result
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-8 px-4 pb-8">
                                {{ $bvns->links('vendor.pagination.bootstrap-4') }}
                            </div>
                        @else
                            <div class="flex h-full flex-col items-center justify-center py-20">
                                <div class="relative mb-6">
                                    <div class="absolute inset-0 animate-pulse rounded-full bg-indigo-50 blur-3xl"></div>
                                    <div
                                        class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-white shadow-xl shadow-indigo-100">
                                        <i data-lucide="search-x" class="h-10 w-10 text-slate-300"></i>
                                    </div>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">No searches yet</h3>
                                <p class="mt-1 text-sm text-slate-400 text-center max-w-[250px]">Your BVN phone search
                                    history will appear here once you initiate a request.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <!-- Result / Query Modal -->
    <div class="modal fade" id="reason" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden rounded-[2.5rem] border-0 shadow-2xl">
                <div class="relative h-2 bg-indigo-600"></div>
                <div class="px-8 pb-8 pt-10">
                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                            <i data-lucide="file-text" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="font-heading text-xl font-bold text-slate-800">Search Result</h3>
                            <p class="text-xs font-medium text-slate-400">Verified details from system records</p>
                        </div>
                        <button type="button"
                            class="ml-auto flex h-8 w-8 items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-slate-100 transition-colors"
                            data-bs-dismiss="modal">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/50 p-6">
                        <div id="message"
                            class="prose prose-slate max-w-none text-sm font-medium leading-relaxed text-slate-600">
                            No result available yet.
                        </div>
                    </div>

                    <button type="button"
                        class="mt-8 w-full rounded-xl bg-slate-900 py-4 text-sm font-bold text-white shadow-lg transition-all hover:bg-indigo-950 active:scale-95"
                        data-bs-dismiss="modal">
                        Close Window
                    </button>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal Logic
            const reasonModal = document.getElementById('reason');
            if (reasonModal) {
                reasonModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const reason = button.getAttribute('data-reason');
                    const messageEl = document.getElementById('message');

                    if (reason && reason.trim() !== '') {
                        messageEl.innerHTML = reason;
                    } else {
                        messageEl.innerHTML =
                            '<div class="flex items-center gap-3 text-slate-400 italic"><i data-lucide="clock-3" class="h-4 w-4"></i> <span>Search is still being processed. Please check back later.</span></div>';
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }
                });
            }

            // Form Loading State
            const form = document.getElementById('validation-form');
            const submitButton = document.getElementById('submit');

            if (form && submitButton) {
                form.addEventListener('submit', function() {
                    submitButton.disabled = true;
                    submitButton.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    `;
                });
            }

            // Re-initialize Lucide Icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush

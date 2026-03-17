@extends('layouts.dashboard')

@section('title', 'NIN IPE Request')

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
                        <i data-lucide="send" class="h-8 w-8 text-brand-vibrant"></i>
                    </div>
                    <div>
                        <h1 class="font-heading text-3xl font-black tracking-tight text-white">NIN IPE Request</h1>
                        <p class="mt-1 font-medium text-white/60">Submit your IPE request to retrieve your identity
                            tracking number</p>
                    </div>
                </div>
            </div>
        </div>

        @include('common.message')

        <div class="grid grid-cols-1 border-0 gap-8 lg:grid-cols-12">
            <!-- Form Section -->
            <div class="lg:col-span-4">
                <div class="sticky top-8 rounded-[2rem] border border-slate-200/60 bg-white p-8 shadow-sm">
                    <div class="mb-8 flex items-center justify-between">
                        <h2 class="font-heading text-xl font-bold text-brand-deep">New Request</h2>
                        <span
                            class="inline-flex items-center rounded-full bg-brand-vibrant/5 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-vibrant">Automated</span>
                    </div>

                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl bg-rose-50 p-4 border border-rose-100">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="text-[10px] font-bold text-rose-700">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form name="ipe-form" id="ipe-form" method="POST" action="{{ route('user.ipe-request') }}"
                        class="space-y-4">
                        @csrf
                        <div>
                            <label for="trackingId"
                                class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">Tracking
                                Number</label>
                            <div class="group relative">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-brand-vibrant transition-colors">
                                    <i data-lucide="hash" class="h-4 w-4"></i>
                                </div>
                                <input type="text" id="trackingId" name="trackingId" maxlength="15" required
                                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 placeholder:text-slate-300 font-bold text-brand-deep"
                                    placeholder="Enter tracking ID">
                            </div>
                        </div>

                        <div class="rounded-2xl bg-brand-vibrant/5 p-5 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Service
                                    Fee</span>
                                <span
                                    class="text-sm font-black text-brand-deep">₦{{ number_format($ServiceFee->amount, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" id="submit"
                            class="group relative flex w-full items-center justify-center gap-3 overflow-hidden rounded-2xl bg-brand-vibrant py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-brand-vibrant/20 transition-all hover:bg-brand-deep active:scale-[0.98]">
                            <i data-lucide="send" class="h-5 w-5 transition-transform group-hover:translate-x-1"></i>
                            Submit Request
                        </button>
                    </form>

                    <p class="mt-6 text-center text-[10px] font-medium leading-relaxed text-slate-400 italic">
                        Process is fully automated. Track status using the table action buttons.
                    </p>
                </div>
            </div>

            <!-- History Section -->
            <div class="lg:col-span-8">
                <div class="rounded-[2rem] border border-slate-200/60 bg-white shadow-sm overflow-hidden min-h-[500px]">
                    <div class="border-b border-slate-100 bg-slate-50/50 p-8 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-heading text-xl font-bold text-slate-800">Request History</h2>
                            <p class="mt-1 text-sm text-slate-500">History of your IPE requests and their status</p>
                        </div>
                    </div>

                    <div class="p-0">
                        @if (!$ipes->isEmpty())
                            @php
                                $currentPage = $ipes->currentPage();
                                $perPage = $ipes->perPage();
                                $serialNumber = ($currentPage - 1) * $perPage + 1;
                            @endphp
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr
                                            class="bg-brand-vibrant/5 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">
                                            <th class="px-8 py-5">SN</th>
                                            <th class="px-6 py-5">Tracking Info</th>
                                            <th class="px-6 py-5">Reply / Action</th>
                                            {{-- <th class="px-8 py-5 text-right">Status</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($ipes as $data)
                                            <tr class="group transition-colors hover:bg-slate-50/50">
                                                <td class="px-8 py-6">
                                                    <span
                                                        class="text-xs font-bold text-slate-400">{{ $serialNumber++ }}</span>
                                                </td>
                                                <td class="px-6 py-6">
                                                    <div class="flex items-center gap-3">

                                                        <div>
                                                            <p class="text-sm font-bold text-slate-700 leading-none mb-1">
                                                                {{ $data->trackingId }}</p>
                                                            <p
                                                                class="text-[10px] font-medium text-slate-400 lowercase tracking-wider">
                                                                Tracking Reference</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-6">
                                                    @if ($data->reply)
                                                        <div class="space-y-2">
                                                            <p
                                                                class="text-xs font-bold text-slate-600 truncate max-w-[150px]">
                                                                {!! $data->reply !!}</p>
                                                        </div>
                                                    @else
                                                        <span class="text-[10px] font-bold italic text-slate-400">Waiting
                                                            for reply...</span>
                                                    @endif
                                                </td>
                                                {{-- <td class="px-8 py-6 text-right">
                                                    @if (is_null($data->reply))
                                                        <a href="{{ route('user.ipeStatus', [$data->trackingId]) }}"
                                                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition-all hover:bg-indigo-700 active:scale-95">
                                                            <i data-lucide="refresh-cw" class="h-3 w-3"></i>
                                                            Check Status
                                                        </a>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                            Completed
                                                        </span>
                                                    @endif
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Pagination -->
                            <div class="border-t border-slate-100 p-8">
                                {{ $ipes->links('vendor.pagination.bootstrap-4') }}
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-20 px-8 text-center">
                                <div class="relative mb-6">
                                    <div class="absolute inset-0 animate-pulse rounded-full bg-slate-50 blur-3xl"></div>
                                    <div
                                        class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-white shadow-xl shadow-slate-100 text-slate-200">
                                        <i data-lucide="clipboard-list" class="h-12 w-12"></i>
                                    </div>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">No requests found</h3>
                                <p class="mt-1 text-sm text-slate-400 max-w-[280px]">You haven't submitted any IPE requests
                                    yet. Start by filling the form on the left.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('ipe-form');
            const submitButton = document.getElementById('submit');

            if (form && submitButton) {
                form.addEventListener('submit', function() {
                    submitButton.disabled = true;
                    submitButton.innerHTML = `
                        <span class="flex items-center gap-2">
                            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                    `;
                });
            }

            // Initialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush

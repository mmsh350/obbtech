@extends('layouts.dashboard')

@section('title', 'BVN Phone Search')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    <style>
        .form-check .form-check-input {
            margin-left: 0;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-10 pb-12">
        <!-- Header Section -->
        <div class="relative overflow-hidden rounded-3xl bg-indigo-900 p-8 shadow-2xl sm:p-12">
            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div class="space-y-4">
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-indigo-500/20 px-4 py-2 text-xs font-bold uppercase tracking-widest text-indigo-100 backdrop-blur-md">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                        </span>
                        Search Management
                    </div>
                    <h1 class="font-heading text-4xl font-black tracking-tight text-white sm:text-5xl">
                        BVN Phone <span class="text-emerald-400">Search</span>
                    </h1>
                    <p class="max-w-xl text-lg font-medium leading-relaxed text-indigo-100/80">
                        Manage and process BVN phone search validation requests with precision and efficiency.
                    </p>
                </div>
            </div>
        </div>

        @include('common.message')

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 border-0 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Requests -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-8 transition-all hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-500/5">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-indigo-50 transition-all group-hover:bg-indigo-100/50">
                </div>
                <div class="relative flex flex-col gap-4">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                        <i data-lucide="layers" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-400">Total Requests</p>
                        <h3 class="font-heading mt-1 text-3xl font-black text-slate-800">{{ $total_request }}</h3>
                    </div>
                </div>
            </div>

            <!-- Resolved -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-8 transition-all hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-500/5">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-emerald-50 transition-all group-hover:bg-emerald-100/50">
                </div>
                <div class="relative flex flex-col gap-4">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-lg shadow-emerald-200">
                        <i data-lucide="check-circle" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-400">Resolved</p>
                        <h3 class="font-heading mt-1 text-3xl font-black text-slate-800">{{ $resolved }}</h3>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-8 transition-all hover:border-amber-200 hover:shadow-xl hover:shadow-amber-500/5">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-amber-50 transition-all group-hover:bg-amber-100/50">
                </div>
                <div class="relative flex flex-col gap-4">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-lg shadow-amber-200">
                        <i data-lucide="clock" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-400">Pending</p>
                        <h3 class="font-heading mt-1 text-3xl font-black text-slate-800">{{ $pending }}</h3>
                    </div>
                </div>
            </div>

            <!-- Rejected -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-8 transition-all hover:border-rose-200 hover:shadow-xl hover:shadow-rose-500/5">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-rose-50 transition-all group-hover:bg-rose-100/50">
                </div>
                <div class="relative flex flex-col gap-4">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-500 text-white shadow-lg shadow-rose-200">
                        <i data-lucide="x-circle" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-400">Rejected</p>
                        <h3 class="font-heading mt-1 text-3xl font-black text-slate-800">{{ $rejected }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Table Section -->
        <div class="rounded-3xl border border-slate-200/60 bg-white shadow-sm overflow-hidden">
            <!-- Filter Header -->
            <div class="border-b border-slate-100 bg-slate-50/50 p-6">
                <form method="GET" action="{{ route('admin.bvn.services.list') }}"
                    class="grid border-0  grid-cols-1 gap-4 md:grid-cols-4">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search Reference or Phone..."
                            class="w-full rounded-xl border-slate-200 bg-white pl-11 pr-4 py-2.5 text-sm font-medium transition-all focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10">
                    </div>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm font-medium transition-all focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10">
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full rounded-xl border-slate-200 bg-white px-4 py-2.5 text-sm font-medium transition-all focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10">
                    <button type="submit"
                        class="flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-bold text-white transition-all hover:bg-slate-800">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        Filter Results
                    </button>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-indigo-950/2 text-xs font-bold uppercase tracking-widest text-slate-500">
                            <th class="px-8 py-5">SN</th>
                            <th class="px-6 py-5">Identification</th>
                            <th class="px-6 py-5">Search Details</th>
                            <th class="px-6 py-5 text-center">Amount</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($bvn_services as $service)
                            <tr class="group transition-all hover:bg-indigo-50/30">
                                <td class="px-8 py-5">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600 group-hover:bg-indigo-100 group-hover:text-indigo-600">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-mono text-sm font-bold text-slate-700 group-hover:text-indigo-700">{{ $service->refno }}</span>
                                        <div
                                            class="mt-1 flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                            <i data-lucide="phone" class="h-3 w-3"></i>
                                            {{ $service->phone_number }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex flex-col">
                                        <span
                                            class="text-sm font-bold text-slate-700 group-hover:text-indigo-700">{{ $service->name }}</span>
                                        <span
                                            class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">BVN
                                            Search Validation</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span
                                        class="text-sm font-black text-slate-800">₦{{ number_format($service->transactions->amount, 2) }}</span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex justify-center">
                                        @if ($service->status == 'pending')
                                            <span
                                                class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-600 ring-1 ring-inset ring-amber-500/10">Pending</span>
                                        @elseif($service->status == 'resolved')
                                            <span
                                                class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-600 ring-1 ring-inset ring-emerald-500/10">Resolved</span>
                                        @elseif($service->status == 'processing')
                                            <span
                                                class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-600 ring-1 ring-inset ring-indigo-500/10">Processing</span>
                                        @else
                                            <span
                                                class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-600 ring-1 ring-inset ring-rose-600/10">Rejected</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <div class="flex justify-end gap-2">
                                        @if ($service->user && $service->status !== 'rejected')
                                            <a href="{{ route('admin.bvn-view-request', [$service->id, $request_type]) }}"
                                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-indigo-600 transition-all hover:bg-indigo-600 hover:text-white hover:shadow-lg hover:shadow-indigo-200">
                                                <i data-lucide="eye" class="h-4 w-4"></i>
                                            </a>
                                            <button type="button" data-bs-toggle="modal" data-id="{{ $service->id }}"
                                                data-trxamount="{{ $service->transactions->amount }}"
                                                data-bs-target="#reply"
                                                class="inline-flex h-10 px-4 items-center justify-center gap-2 rounded-xl bg-slate-900 text-xs font-bold text-white transition-all hover:bg-slate-800 hover:shadow-lg">
                                                <i data-lucide="message-square" class="h-3.5 w-3.5"></i>
                                                Reply
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-50 text-slate-300">
                                            <i data-lucide="inbox" class="h-8 w-8"></i>
                                        </div>
                                        <p class="text-lg font-bold text-slate-400">No requests found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-slate-100 bg-slate-50/50 px-8 py-5">
                {{ $bvn_services->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    @push('modals')
        <!-- Reply Modal -->
        <div class="modal fade" id="reply" tabindex="-1" aria-labelledby="reply" data-bs-keyboard="true"
            data-bs-backdrop="static" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content overflow-hidden border-0 bg-transparent shadow-none">
                    <div class="relative rounded-[2rem] border border-white/20 bg-white p-8 shadow-2xl">
                        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl"></div>

                        <div class="relative">
                            <div class="mb-8 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                                        <i data-lucide="message-square" class="h-6 w-6"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-heading text-xl font-bold text-indigo-950">Process Request</h3>
                                        <p class="text-sm font-bold text-indigo-600/60 transition-all">#<span
                                                id="sid"></span></p>
                                    </div>
                                </div>
                                <button type="button"
                                    class="group flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-400 ring-1 ring-slate-100 transition-all hover:bg-rose-50 hover:text-rose-500 hover:ring-rose-100"
                                    data-bs-dismiss="modal">
                                    <i data-lucide="x" class="h-5 w-5 transition-transform group-hover:rotate-90"></i>
                                </button>
                            </div>

                            <form method="POST" id="statusForm" class="space-y-6">
                                @csrf
                                <input type="hidden" name="trxAmount" id="trxAmount">

                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">Update Status</label>
                                    <select name="status" id="status"
                                        class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium outline-none transition-all focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10"
                                        required>
                                        <option value="" disabled selected>Select status...</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="processing">Processing</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>

                                <!-- Refund Options (Hidden by default) -->
                                <div class="hidden space-y-4 rounded-2xl bg-rose-50 p-6 border border-rose-100"
                                    id="refundOption">
                                    <label class="block text-sm font-bold text-rose-800">Refund Percentage</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ([10, 20, 30, 50, 100] as $perc)
                                            <label
                                                class="relative flex cursor-pointer items-center justify-center rounded-lg border border-rose-200 bg-white px-3 py-2 transition-all hover:bg-rose-50 has-[:checked]:bg-rose-600">
                                                <input type="radio" name="refund_percentage" value="{{ $perc }}"
                                                    class="refund-percentage peer absolute opacity-0">
                                                <span class="text-xs font-bold">{{ $perc }}%</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div>
                                        <label
                                            class="mb-2 block text-xs font-bold uppercase tracking-wider text-rose-600 opacity-70">Refund
                                            Amount (₦)</label>
                                        <input type="text" id="refundAmount" name="refundAmount"
                                            class="w-full rounded-xl border-rose-200 bg-white px-4 py-3 text-sm font-bold text-rose-900 outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">Internal Comment</label>
                                    <div id="editor"
                                        class="min-h-[150px] rounded-xl border-slate-200 bg-white transition-all focus-within:ring-4 focus-within:ring-indigo-600/10">
                                    </div>
                                    <input type="hidden" name="comment" id="commentInput">
                                </div>

                                <button type="submit"
                                    class="btn-premium flex w-full items-center justify-center rounded-xl bg-indigo-600 py-4 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition-all hover:bg-indigo-700">
                                    Submit Process
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endpush
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var requestId;
            var trxAmount;

            $('#reply').on('shown.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                requestId = button.data('id');
                trxAmount = button.data('trxamount');
                $('#trxAmount').val(trxAmount);
                $("#sid").html(requestId);

                const requestType = 'BVN Phone Search';
                const actionUrl = `/admin/requests/${requestId}/${requestType}/update-bvn-status`;
                document.getElementById('statusForm').setAttribute("action", actionUrl);
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Quill Editor
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Enter your comment...',
            });

            function clear() {
                quill.root.innerHTML = '';
            }

            // Get DOM elements
            const statusSelect = document.getElementById('status');
            const refundOption = document.getElementById('refundOption');
            const refundAmountInput = document.getElementById('refundAmount');
            const refundPercentageRadios = document.querySelectorAll('.refund-percentage');
            const transactionAmountElement = document.getElementById('trxAmount');

            // Toggle Refund Option and handle status changes
            statusSelect.addEventListener('change', function() {
                clear();
                if (this.value === 'rejected') {
                    refundOption.classList.remove('hidden');
                    refundAmountInput.setAttribute('required', 'required');
                } else if (this.value === 'processing') {
                    quill.root.innerHTML =
                        "Thank you for reaching out. Your request has been received and is currently being processed. We will notify you promptly upon resolution.";
                    refundOption.classList.add('hidden');
                    refundAmountInput.removeAttribute('required');
                    refundAmountInput.value = '';
                    refundPercentageRadios.forEach(radio => (radio.checked = false));
                } else {
                    refundOption.classList.add('hidden');
                    refundAmountInput.removeAttribute('required');
                    refundAmountInput.value = '';
                    refundPercentageRadios.forEach(radio => (radio.checked = false));
                }
            });

            // Calculate refund amount based on selected percentage
            refundPercentageRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    const transactionAmount = parseFloat(transactionAmountElement.value) || 0;
                    const percentage = parseInt(this.value, 10);
                    const refundAmount = (transactionAmount * percentage) / 100;
                    refundAmountInput.value = refundAmount.toFixed(2);
                });
            });

            // Handle Form Submission
            const form = document.getElementById('statusForm');
            form.addEventListener('submit', function(event) {
                const commentContent = quill.root.innerHTML;
                document.getElementById('commentInput').value = commentContent;

                if (quill.getText().trim().length === 0) {
                    event.preventDefault();
                    alert('Please add a comment before submitting.');
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@endpush

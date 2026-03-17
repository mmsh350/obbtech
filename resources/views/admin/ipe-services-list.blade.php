@extends('layouts.dashboard')

@section('title', 'IPE Validation')
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    <style>
        .form-check .form-check-input {
            margin-left: 0;
        }
    </style>
@endpush
@section('content')
    <div class="space-y-8">
        <div>
            <h1 class="font-heading text-3xl font-extrabold text-indigo-950">IPE Request Services</h1>
            <p class="mt-1 text-slate-500">Overview of all IPE tracking requests and their status.</p>
        </div>
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 border-0 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- All Requests -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-indigo-50/50 transition-transform group-hover:scale-110">
                </div>
                <div class="relative flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                        <i data-lucide="layers" class="h-7 w-7"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Requests</p>
                        <h3 class="font-heading mt-1 text-3xl font-bold text-indigo-950">{{ $total_request }}</h3>
                    </div>
                </div>
            </div>

            <!-- Resolved -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-emerald-50/50 transition-transform group-hover:scale-110">
                </div>
                <div class="relative flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                        <i data-lucide="check-check" class="h-7 w-7"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Resolved</p>
                        <h3 class="font-heading mt-1 text-3xl font-bold text-slate-900">{{ $resolved }}</h3>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-amber-50/50 transition-transform group-hover:scale-110">
                </div>
                <div class="relative flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                        <i data-lucide="clock" class="h-7 w-7"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Pending</p>
                        <h3 class="font-heading mt-1 text-3xl font-bold text-slate-900">{{ $pending }}</h3>
                    </div>
                </div>
            </div>

            <!-- Rejected -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                <div
                    class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-rose-50/50 transition-transform group-hover:scale-110">
                </div>
                <div class="relative flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-100 text-rose-600">
                        <i data-lucide="alert-circle" class="h-7 w-7"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Rejected</p>
                        <h3 class="font-heading mt-1 text-3xl font-bold text-slate-900">{{ $rejected }}</h3>
                    </div>
                </div>
            </div>
        </div>
        @include('common.message')
        <div class="rounded-[2rem] border border-slate-200/60 bg-white p-8 shadow-sm">
            <!-- Filters -->
            <form method="GET" action="{{ route('admin.ipe.services.list') }}" class="mb-8">
                <div class="grid grid-cols-1 border-0 gap-4 md:grid-cols-4">
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-medium outline-none transition-all focus:ring-2 focus:ring-indigo-600/20 focus:border-indigo-600"
                            placeholder="Search reference, Tracking ID...">
                    </div>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium outline-none transition-all focus:ring-2 focus:ring-indigo-600/20 focus:border-indigo-600">
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium outline-none transition-all focus:ring-2 focus:ring-indigo-600/20 focus:border-indigo-600">
                    <button type="submit"
                        class="flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white transition-all hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        Filter
                    </button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            <th class="pb-4 pl-2">SN</th>
                            <th class="pb-4">Identification</th>
                            <th class="pb-4 text-center">Amount</th>
                            <th class="pb-4 text-center">Status</th>
                            <th class="pb-4 text-right pr-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($ipe_services as $service)
                            <tr class="group transition-colors hover:bg-slate-50/50">
                                <td class="py-4 pl-2 text-sm font-medium text-slate-400">{{ $loop->iteration }}</td>
                                <td class="py-4">
                                    <div class="flex flex-col">
                                        <span
                                            class="text-sm font-bold text-indigo-950">{{ $service->refno ?? 'N/A' }}</span>
                                        <span class="text-[10px] font-bold tracking-wider text-slate-400 mt-0.5">Tracking
                                            ID:
                                            {{ $service->trackingId }}</span>
                                    </div>
                                </td>
                                <td class="py-4 text-center text-sm font-bold text-slate-900">
                                    ₦{{ number_format($service->transactions->amount ?? 0, 2) }}</td>
                                <td class="py-4">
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
                                                class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-600 ring-1 ring-inset ring-rose-500/10">Rejected</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 pr-2 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($service->user && $service->status !== 'rejected')
                                            <a href="{{ route('admin.ipe-view-request', [$service->id, $request_type]) }}"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-all hover:border-indigo-600 hover:text-indigo-600">
                                                <i data-lucide="eye" class="h-4 w-4"></i>
                                            </a>

                                            <button type="button" data-bs-toggle="modal" data-id="{{ $service->id }}"
                                                data-trxamount="{{ $service->transactions->amount ?? 0 }}"
                                                data-bs-target="#reply"
                                                class="flex h-9 items-center gap-2 rounded-lg bg-indigo-50 px-4 text-xs font-bold text-indigo-600 transition-all hover:bg-indigo-600 hover:text-white">
                                                <i data-lucide="message-square" class="h-4 w-4"></i>
                                                Reply
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-8 border-t border-slate-100 pt-6">
                {{ $ipe_services->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    @push('modals')
        <!-- Reply Modal -->
        <div class="modal fade" id="reply" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content overflow-hidden rounded-[2rem] border-0 shadow-2xl">
                    <div class="bg-indigo-600 px-8 py-6 text-white">
                        <div class="flex items-center justify-between">
                            <h6 class="font-heading text-xl font-bold">Reply Validation</h6>
                            <button type="button" class="rounded-lg bg-white/20 p-2 transition-colors hover:bg-white/30"
                                data-bs-dismiss="modal">
                                <i data-lucide="x" class="h-5 w-5"></i>
                            </button>
                        </div>
                        <p class="mt-1 text-sm text-indigo-100 opacity-80">Reference: #<span id="sid"></span></p>
                    </div>
                    <div class="p-8">
                        <form method="POST" id="statusForm" class="space-y-6">
                            @csrf

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Update Status</label>
                                <select name="status" id="status"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium outline-none transition-all focus:ring-2 focus:ring-indigo-600/20 focus:border-indigo-600"
                                    required>
                                    <option value="" disabled selected>Select status...</option>
                                    <option value="resolved">Resolved</option>
                                    <option value="processing">Processing</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>

                            <!-- Refund Options (Hidden by default) -->
                            <div class="hidden space-y-4 rounded-2xl bg-rose-50 p-6 border border-rose-100" id="refundOption">
                                <label class="block text-sm font-bold text-rose-800">Refund Percentage</label>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ([10, 20, 30, 50, 100] as $perc)
                                        <label
                                            class="relative flex cursor-pointer items-center justify-center rounded-lg border border-rose-200 bg-white px-3 py-2 transition-all hover:bg-rose-50 has-[:checked]:bg-rose-600 ">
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
                                        class="w-full rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm font-bold text-rose-900 outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Internal Comment / Tracking
                                    No</label>
                                <div id="editor"
                                    class="min-h-[150px] rounded-xl border border-slate-200 bg-white transition-all focus-within:ring-2 focus-within:ring-indigo-600/20 focus-within:border-indigo-600">
                                </div>
                                <input type="hidden" name="comment" id="commentInput">
                            </div>

                            <input type="hidden" name="trxAmount" id="trxAmount">

                            <button type="submit"
                                class="btn-premium flex w-full items-center justify-center rounded-xl bg-indigo-600 py-4 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition-all hover:bg-indigo-700">
                                Apply Update
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endpush

@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            var requestId; // This will store the ID for later use
            var trxAmount;

            $('#reply').on('shown.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                requestId = button.data('id');
                trxAmount = button.data('trxamount');
                $('#trxAmount').val(trxAmount);
                $("#sid").html(requestId);

                // Update form action when modal is shown
                const requestType = 'ipe-services';
                const actionUrl = `/admin/requests/${requestId}/${requestType}/update-ipe-status`;
                document.getElementById('statusForm').setAttribute("action", actionUrl);
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Quill Editor
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Enter your reply or new tracking number...',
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
                    // Get the current transaction amount value and convert to number
                    const transactionAmount = parseFloat(transactionAmountElement.value) || 0;
                    const percentage = parseInt(this.value, 10);
                    const refundAmount = (transactionAmount * percentage) / 100;
                    refundAmountInput.value = refundAmount.toFixed(2); // Format to 2 decimal places
                });
            });

            // Handle Form Submission
            const form = document.getElementById('statusForm');
            form.addEventListener('submit', function(event) {
                // Get Quill content as HTML
                const commentContent = quill.root.innerHTML;
                // Set it in the hidden input
                document.getElementById('commentInput').value = commentContent;

                // Optionally: Validate the comment is not empty
                if (quill.getText().trim().length === 0) {
                    event.preventDefault();
                    alert('Please add a comment before submitting.');
                }
            });
        });
    </script>

    <!-- Quill Editor JS -->
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@endpush

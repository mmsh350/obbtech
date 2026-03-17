@extends('layouts.dashboard')

@section('title', 'BVN Phone Search')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    <style>
        .form-check .form-check-input {
            margin-left: 0;
        }

        /* Custom scrollbar for better aesthetics */
        .prose::-webkit-scrollbar {
            width: 4px;
        }

        .prose::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .prose::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-3xl font-extrabold text-indigo-950">Request Details</h1>
                <p class="mt-1 text-slate-500">ID: <span
                        class="font-mono font-bold text-indigo-600">#{{ $requests->refno }}</span> • Last modified
                    {{ $requests->updated_at->diffForHumans() }}</p>
            </div>
            <a href="{{ url()->previous() }}"
                class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 transition-all hover:bg-slate-50">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to List
            </a>
        </div>

        @include('common.message')

        <div class="grid grid-cols-1 border-0  gap-8 lg:grid-cols-3">
            <!-- Left Column: Information -->
            <div class="space-y-8 lg:col-span-2">
                <!-- Status Bar -->
                <div
                    class="flex items-center justify-between rounded-3xl border border-slate-200/60 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                            <i data-lucide="info" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Current Status</p>
                            <div class="mt-1">
                                @if ($requests->status == 'pending')
                                    <span
                                        class="inline-flex items-center rounded-full bg-amber-50 px-4 py-1.5 text-sm font-bold text-amber-600 ring-1 ring-inset ring-amber-500/10">Pending</span>
                                @elseif($requests->status == 'resolved')
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-4 py-1.5 text-sm font-bold text-emerald-600 ring-1 ring-inset ring-emerald-500/10">Resolved</span>
                                @elseif($requests->status == 'processing')
                                    <span
                                        class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-1.5 text-sm font-bold text-indigo-600 ring-1 ring-inset ring-indigo-500/10">Processing</span>
                                @else
                                    <span
                                        class="inline-flex items-center rounded-full bg-rose-50 px-4 py-1.5 text-sm font-bold text-rose-600 ring-1 ring-inset ring-rose-500/10">Rejected</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Date Received</p>
                        <p class="mt-1 font-bold text-slate-700">{{ $requests->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Info Cards Grid -->
                <div class="grid grid-cols-1 border-0 gap-6 md:grid-cols-2">
                    <!-- Customer Information -->
                    <div class="rounded-3xl border border-slate-200/60 bg-white p-8 shadow-sm">
                        <div class="mb-6 flex items-center justify-between">
                            <h5 class="font-heading text-lg font-bold text-indigo-950">Customer</h5>
                            <i data-lucide="user" class="h-5 w-5 text-indigo-600"></i>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Full Name</p>
                                <p class="font-bold text-slate-800">{{ $requests->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Email Address</p>
                                <p class="font-medium text-slate-600">{{ $requests->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Phone Number</p>
                                <p class="font-medium text-slate-600">{{ $requests->user->phone_number }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction Summary -->
                    <div class="rounded-3xl border border-slate-200/60 bg-white p-8 shadow-sm">
                        <div class="mb-6 flex items-center justify-between">
                            <h5 class="font-heading text-lg font-bold text-indigo-950">Financials</h5>
                            <i data-lucide="credit-card" class="h-5 w-5 text-emerald-600"></i>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Amount Paid</p>
                                <p class="text-2xl font-black text-slate-900">
                                    ₦{{ number_format($requests->transactions->amount, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Transaction ID</p>
                                <p class="font-mono text-sm font-bold text-indigo-600">{{ $requests->transactions->id }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Service Category</p>
                                <p class="font-medium text-slate-600">BVN Phone Search</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Specific Request Data -->
                <div class="rounded-3xl border border-slate-200/60 bg-white p-8 shadow-sm">
                    <div class="mb-6 flex items-center justify-between">
                        <h5 class="font-heading text-lg font-bold text-indigo-950">Request Information</h5>
                        <i data-lucide="search" class="h-5 w-5 text-indigo-600"></i>
                    </div>

                    <div class="grid grid-cols-1 border-0 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Phone Number</p>
                            <p class="mt-1 text-lg font-bold tracking-widest text-slate-800">{{ $requests->phone_number }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Full Name (Search)</p>
                            <p class="mt-1 font-bold text-slate-700">{{ $requests->name }}</p>
                        </div>
                    </div>

                    @if ($requests->reason)
                        <div class="mt-8 rounded-2xl bg-slate-50 p-6 border border-slate-100">
                            <p class="mb-3 text-xs font-bold uppercase tracking-widest text-slate-400">Previous Comments</p>
                            <div class="prose prose-slate max-w-none text-sm font-medium text-slate-600">
                                {!! $requests->reason !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Action Panel -->
            <div class="space-y-8">
                <div class="rounded-3xl border border-slate-200/60 bg-white p-8 shadow-sm">
                    <h5 class="font-heading mb-6 text-xl font-bold text-indigo-950">Process Request</h5>

                    <form action="{{ route('admin.bvn-update-request-status', [$requests->id, $request_type]) }}"
                        method="POST" id="statusForm" class="space-y-6">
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
                                    class="w-full rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm font-bold text-rose-900 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">Internal Comment</label>
                            <div id="editor"
                                class="min-h-[150px] rounded-xl border border-slate-200 bg-white transition-all focus-within:ring-2 focus-within:ring-indigo-600/20 focus-within:border-indigo-600">
                            </div>
                            <input type="hidden" name="comment" id="commentInput">
                        </div>

                        <button type="submit"
                            class="btn-premium flex w-full items-center justify-center rounded-xl bg-indigo-600 py-4 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition-all hover:bg-indigo-700">
                            Apply Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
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
            const transactionAmount = {{ $requests->transactions->amount }};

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
                    const percentage = parseInt(this.value, 10);
                    const refundAmount = (transactionAmount * percentage) / 100;
                    refundAmountInput.value = refundAmount.toFixed(2);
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

@extends('layouts.dashboard')

@section('title', 'BVN User Request')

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
                        <i data-lucide="user-plus" class="h-8 w-8 text-brand-vibrant"></i>
                    </div>
                    <div>
                        <h1 class="font-heading text-3xl font-black tracking-tight text-white">BVN Agent Request</h1>
                        <p class="mt-1 font-medium text-white/60">Apply to become an Authorized Agent for BVN Support</p>
                    </div>
                </div>
                <div class="flex flex-col items-end">
                    <div class="rounded-2xl bg-white/5 px-4 py-2 backdrop-blur-md border border-white/10">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-brand-vibrant/60">Enrollment Fee</p>
                        <p class="text-xl font-black text-white">₦{{ number_format($ServiceFee->amount, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        @include('common.message')

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12" x-data="{ activeTab: 'new' }">
            <!-- Navigation Sidebar (Desktop) -->
            <div class="lg:col-span-3">
                <div class="sticky top-8 space-y-2 rounded-[2rem] border border-slate-200/60 bg-white p-4 shadow-sm">
                    <button @click="activeTab = 'new'"
                        :class="activeTab === 'new' ? 'bg-brand-vibrant text-white shadow-lg shadow-brand-vibrant/20' : 'text-slate-500 hover:bg-slate-50'"
                        class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold transition-all">
                        <i data-lucide="plus-circle" class="h-4 w-4"></i>
                        New Application
                    </button>
                    <button @click="activeTab = 'history'"
                        :class="activeTab === 'history' ? 'bg-brand-vibrant text-white shadow-lg shadow-brand-vibrant/20' : 'text-slate-500 hover:bg-slate-50'"
                        class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold transition-all">
                        <i data-lucide="history" class="h-4 w-4"></i>
                        Request History
                    </button>
                    
                    <div class="mt-4 border-t border-slate-100 pt-4 px-2">
                        <div class="rounded-xl bg-amber-50 p-4 border border-amber-100/50">
                            <div class="flex gap-2">
                                <i data-lucide="clock" class="h-4 w-4 text-amber-600 shrink-0"></i>
                                <p class="text-[10px] font-bold leading-relaxed text-amber-800 uppercase tracking-tight">
                                    Processing: 5 Working Days
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-9">
                <!-- New Application Tab -->
                <div x-show="activeTab === 'new'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                    class="rounded-[2rem] border border-slate-200/60 bg-white p-8 shadow-sm lg:p-12">
                    
                    <div class="mb-10 text-center">
                        <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-[2rem] bg-brand-vibrant/5 text-brand-vibrant shadow-inner">
                            <i data-lucide="shield-check" class="h-10 w-10"></i>
                        </div>
                        <h2 class="font-heading text-2xl font-black text-brand-deep">Agent Enrollment</h2>
                        <p class="mt-2 text-sm font-medium text-slate-500">Provide accurate details to initiate your application</p>
                    </div>

                    <form name="enroll" id="enroll" method="POST" action="{{ route('user.enroll-bvn') }}" class="space-y-8">
                        @csrf
                        
                        <!-- Personal Info Group -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-vibrant text-[10px] font-black text-white">1</span>
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">Personal Information</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Full Name</label>
                                    <div class="group relative">
                                        <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <div class="w-10 h-10 flex items-center justify-center">
                                                <i data-lucide="user" class="h-4 w-4"></i>
                                            </div>
                                        </div>
                                        <input type="text" id="fullname" name="fullname" required
                                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                            placeholder="Enter legal name">
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Email Address</label>
                                    <div class="group relative">
                                        <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <div class="w-10 h-10 flex items-center justify-center">
                                                <i data-lucide="mail" class="h-4 w-4"></i>
                                            </div>
                                        </div>
                                        <input type="email" id="email" name="email" required
                                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                            placeholder="name@example.com">
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Phone Number</label>
                                    <div class="group relative">
                                        <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <div class="w-10 h-10 flex items-center justify-center">
                                                <i data-lucide="phone" class="h-4 w-4"></i>
                                            </div>
                                        </div>
                                        <input type="tel" id="phone" name="phone" maxlength="11" required
                                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                            placeholder="08000000000">
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Proposed Username</label>
                                    <div class="group relative">
                                        <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-vibrant transition-colors duration-300">
                                            <div class="w-10 h-10 flex items-center justify-center">
                                                <i data-lucide="at-sign" class="h-4 w-4"></i>
                                            </div>
                                        </div>
                                        <input type="text" id="username" name="username"
                                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                            placeholder="Unique username">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location Detail Group -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-vibrant text-[10px] font-black text-white">2</span>
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">Business Location</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">State</label>
                                    <input type="text" id="state" name="state" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                        placeholder="Enter state">
                                </div>
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">City</label>
                                    <input type="text" id="city" name="city" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                        placeholder="Enter city">
                                </div>
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">LGA</label>
                                    <input type="text" id="lga" name="lga" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                        placeholder="Enter LGA">
                                </div>
                            </div>
                            
                            <div>
                                <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Full Business Address</label>
                                <textarea name="address" id="address" required
                                    class="min-h-[100px] w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                    placeholder="Complete street address..."></textarea>
                            </div>
                        </div>

                        <!-- Banking Group -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-vibrant text-[10px] font-black text-white">3</span>
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">Payment & Identity</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">BVN (Personal)</label>
                                    <input type="text" id="bvn" name="bvn" maxlength="11" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep text-center tracking-[0.3em]"
                                        placeholder="00000000000">
                                </div>
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Account Number</label>
                                    <input type="text" id="account_number" name="account_number" maxlength="10" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep text-center tracking-widest"
                                        placeholder="0000000000">
                                </div>
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Bank Name</label>
                                    <input type="text" id="bank_name" name="bank_name" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                        placeholder="Bank name">
                                </div>
                                <div>
                                    <label class="mb-1.5 ml-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Settlement Account Name</label>
                                    <input type="text" id="account_name" name="account_name" required
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant outline-none transition-all duration-300 font-bold text-brand-deep"
                                        placeholder="Account name">
                                </div>
                            </div>
                            
                            <div class="rounded-2xl bg-rose-50 p-4 border border-rose-100">
                                <div class="flex gap-3">
                                    <i data-lucide="alert-triangle" class="h-5 w-5 text-rose-500 shrink-0"></i>
                                    <p class="text-[10px] font-bold leading-relaxed text-rose-800 uppercase tracking-tight">
                                        Note: Account MUST be a traditional bank account (Commercial), not a fintech or digital wallet. Android Access only.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" id="submit"
                            class="group relative flex w-full items-center justify-center gap-3 overflow-hidden rounded-2xl bg-brand-vibrant py-5 text-sm font-black uppercase tracking-[0.2em] text-white shadow-2xl shadow-brand-vibrant/20 transition-all hover:bg-brand-deep active:scale-[0.98]">
                            <i data-lucide="send" class="h-6 w-6 transition-transform group-hover:translate-x-1"></i>
                            Submit Agent Request
                        </button>
                    </form>
                </div>

                <!-- History Tab -->
                <div x-show="activeTab === 'history'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                    class="rounded-[2rem] border border-slate-200/60 bg-white shadow-sm overflow-hidden min-h-[600px] flex flex-col" style="display: none;">
                    
                    <div class="border-b border-slate-100 bg-slate-50/50 p-8">
                        <h2 class="font-heading text-xl font-bold text-slate-800">Application History</h2>
                        <p class="mt-1 text-sm text-slate-500">Track the status of your enrollment requests</p>
                    </div>

                    <div class="flex-1 overflow-x-auto p-4 sm:p-8">
                        @if (!$enrollments->isEmpty())
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                                        <th class="pb-6 pl-4">ID</th>
                                        <th class="pb-6">Reference No.</th>
                                        <th class="pb-6">Applicant Name</th>
                                        <th class="pb-6 text-center">Status</th>
                                        <th class="pb-6 text-right pr-4">Feedback</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @php
                                        $serialNumber = ($enrollments->currentPage() - 1) * $enrollments->perPage() + 1;
                                    @endphp
                                    @foreach ($enrollments as $data)
                                        <tr class="group transition-colors hover:bg-slate-50/50">
                                            <td class="py-5 pl-4">
                                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-[10px] font-black text-slate-400 group-hover:bg-brand-vibrant group-hover:text-white transition-all">
                                                    {{ $serialNumber++ }}
                                                </span>
                                            </td>
                                            <td class="py-5 font-bold text-brand-deep text-sm tracking-tight">{{ $data->refno }}</td>
                                            <td class="py-5 font-bold text-slate-600 text-sm">{{ $data->fullname }}</td>
                                            <td class="py-5">
                                                <div class="flex justify-center">
                                                    @if ($data->status == 'successful')
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-black uppercase text-emerald-600 ring-1 ring-inset ring-emerald-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-emerald-600"></span>
                                                            Approved
                                                        </span>
                                                    @elseif($data->status == 'rejected')
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-[10px] font-black uppercase text-rose-600 ring-1 ring-inset ring-rose-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-rose-600"></span>
                                                            Rejected
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-[10px] font-black uppercase text-amber-600 ring-1 ring-inset ring-amber-500/10">
                                                            <span class="h-1 w-1 rounded-full bg-amber-600 animate-pulse"></span>
                                                            Processing
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-5 text-right pr-4">
                                                <button type="button" data-bs-toggle="modal"
                                                    data-id="2"
                                                    data-reason="{{ $data->reason }}"
                                                    data-bs-target="#reason"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-50 text-slate-400 transition-all hover:bg-brand-vibrant/10 hover:text-brand-vibrant group/btn">
                                                    <i data-lucide="info" class="h-5 w-5 transition-transform group-hover/btn:scale-110"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-8">
                                {{ $enrollments->links('vendor.pagination.bootstrap-4') }}
                            </div>
                        @else
                            <div class="flex h-full flex-col items-center justify-center py-20">
                                <div class="relative mb-6">
                                    <div class="absolute inset-0 animate-pulse rounded-full bg-brand-vibrant/5 blur-3xl"></div>
                                    <div class="relative flex h-20 w-20 items-center justify-center rounded-3xl bg-white shadow-xl shadow-brand-vibrant/10">
                                        <i data-lucide="clipboard-list" class="h-10 w-10 text-slate-200"></i>
                                    </div>
                                </div>
                                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">No Applications</h3>
                                <p class="mt-2 text-xs font-medium text-slate-400">Start your journey today by submitting an application.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div class="modal fade" id="reason" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden rounded-[2rem] border-0 shadow-2xl">
                <div class="relative h-2 bg-brand-vibrant"></div>
                <div class="px-8 pb-8 pt-10">
                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-vibrant/5 text-brand-vibrant">
                            <i data-lucide="message-circle" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="font-heading text-xl font-bold text-slate-800">Support Feedback</h3>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Official status update</p>
                        </div>
                        <button type="button"
                            class="ml-auto flex h-8 w-8 items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-slate-100 transition-colors"
                            data-bs-dismiss="modal">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/50 p-6">
                        <div id="message" class="text-xs font-bold leading-relaxed text-brand-deep">
                            No Message Yet.
                        </div>
                    </div>

                    <button type="button"
                        class="mt-8 w-full rounded-xl bg-brand-deep py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl transition-all hover:bg-black active:scale-[0.98]"
                        data-bs-dismiss="modal">
                        Close Window
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('enroll');
            const submitButton = document.getElementById('submit');

            if(form && submitButton) {
                form.addEventListener('submit', function() {
                    submitButton.disabled = true;
                    submitButton.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing Application...
                    `;
                });
            }

            $("#reason").on("shown.bs.modal", function(event) {
                var button = $(event.relatedTarget);
                var reason = button.data("reason");
                if (reason && reason != "") $("#message").html(reason);
                else $("#message").html("Your application is currently being reviewed by our verification team.");
                
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
            
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
@endpush

@extends('layouts.dashboard')

@section('title', 'All Transactions')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-heading text-2xl font-bold text-indigo-950">Transactions Pipeline</h2>
            <p class="mt-1 text-sm text-slate-500">Monitor all system transactions, verify statuses, and download receipts.
            </p>
        </div>
    </div>

    @include('common.message')

    <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <!-- Filters Header -->
        <div class="border-b border-slate-100 bg-slate-50/50 p-6 sm:px-8">
            <form method="GET"
                  action="{{ url()->current() }}"
                  class="flex flex-col items-center gap-4 sm:flex-row">
                <div class="relative w-full sm:max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                        <i data-lucide="search"
                           class="h-5 w-5 text-slate-400"></i>
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 text-sm shadow-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                           placeholder="Search by reference, email, or name...">
                </div>

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white shadow-md shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                    <i data-lucide="filter"
                       class="h-4 w-4"></i> Filter Results
                </button>

                @if (request()->has('search') && request('search') != '')
                    <a href="{{ url()->current() }}"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-6 py-3 font-semibold text-slate-600 transition-all hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 sm:w-auto">
                        <i data-lucide="x"
                           class="h-4 w-4"></i> Clear
                    </a>
                @endif
            </form>
        </div>

        @if ($transactions->count())
            <div
                 class="flex flex-col gap-2 border-b border-slate-100 px-6 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p class="text-sm font-semibold text-slate-600">
                    Found <span
                          class="rounded bg-indigo-50 px-2 py-0.5 font-bold text-indigo-600">{{ $transactions->total() }}</span>
                    {{ Str::plural('record', $transactions->total()) }}
                </p>
                <p
                   class="flex items-center gap-1.5 rounded-lg border border-amber-100 bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-600">
                    <i data-lucide="info"
                       class="h-4 w-4"></i>
                    Click the reference number to generate a receipt.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr
                            class="border-b border-slate-100 bg-slate-50/50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Transaction Details</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Payer Details</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $data)
                            <tr class="transition-colors hover:bg-slate-50/50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-500">
                                    {{ ($transactions->currentPage() - 1) * $transactions->perPage() + $loop->iteration }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                          class="text-sm font-medium text-slate-700">{{ $data->created_at->format('d M Y') }}</span>
                                </td>
                                <td class="max-w-xs px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <a target="_blank"
                                           href="{{ route('admin.reciept', $data->referenceId) }}"
                                           class="flex items-center gap-1 font-mono text-sm font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            <i data-lucide="hash"
                                               class="h-3 w-3"></i>{{ strtoupper($data->referenceId) }}
                                        </a>
                                        <span class="text-sm font-bold text-slate-800">{{ $data->service_type }}</span>
                                        <span class="truncate text-xs font-medium text-slate-500"
                                              title="{{ $data->service_description }}">
                                            {{ $data->service_description }}
                                        </span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                          class="text-lg font-bold text-emerald-600">₦{{ number_format($data->amount, 2) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span
                                              class="text-sm font-bold text-slate-800">{{ $data->payer_name ?: 'N/A' }}</span>
                                        <span class="mt-0.5 flex items-center gap-1 text-xs text-slate-500"><i
                                               data-lucide="mail"
                                               class="h-3 w-3"></i> {{ $data->payer_email ?: 'N/A' }}</span>
                                        <span class="mt-0.5 flex items-center gap-1 text-xs text-slate-500"><i
                                               data-lucide="phone"
                                               class="h-3 w-3"></i> {{ $data->payer_phone ?: 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if (strtolower($data->status) == 'approved' || strtolower($data->status) == 'success')
                                        <span
                                              class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Approved
                                        </span>
                                    @elseif(strtolower($data->status) == 'rejected' || strtolower($data->status) == 'failed')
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
                                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-indigo-50 hover:text-indigo-600">
                                        <i data-lucide="download"
                                           class="h-4 w-4"></i> Download
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-slate-100 p-6 sm:px-8">
                {{ $transactions->appends(request()->query())->links() }}
            </div>
        @else
            <div class="px-6 py-20 text-center text-slate-500">
                <div class="flex flex-col items-center justify-center">

                    <h4 class="mb-2 text-xl font-bold text-slate-700">No Transactions Found</h4>
                    <p class="max-w-sm text-sm font-medium">We couldn't find any financial records matching your current
                        criteria. Consider adjusting your search filters.</p>

                    @if (request()->has('search') && request('search') != '')
                        <a href="{{ url()->current() }}"
                           class="mt-6 inline-flex items-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-6 py-3 font-semibold text-indigo-700 transition-all hover:bg-indigo-100">
                            <i data-lucide="refresh-cw"
                               class="h-4 w-4"></i>
                            Clear All Filters
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <style>
        /* Optional styling overrides for pagination to match our theme */
        .pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            gap: 0.25rem;
            align-items: center;
        }

        .page-link {
            position: relative;
            display: block;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #4f46e5;
            background-color: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .page-link:hover {
            z-index: 2;
            color: #4338ca;
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }

        .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .page-item.disabled .page-link {
            color: #94a3b8;
            pointer-events: none;
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }
    </style>
@endpush

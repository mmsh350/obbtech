@extends('layouts.dashboard')

@section('title', 'Services Management')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-heading text-2xl font-bold text-indigo-950">Services Management</h2>
            <p class="mt-1 text-sm text-slate-500">Configure verification services, pricing, and availability</p>
        </div>
    </div>

    @include('common.message')

    <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <!-- Header & Filters -->
        <div class="border-b border-slate-100 bg-slate-50/50 p-6 sm:p-8">
            <form method="GET"
                  action="{{ route('admin.services.index') }}"
                  class="flex flex-col items-end gap-4 sm:flex-row">
                <div class="w-full flex-1">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Search
                        Services</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i data-lucide="search"
                               class="h-4 w-4 text-slate-400"></i>
                        </span>
                        <input type="text"
                               name="search"
                               class="block w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                               placeholder="Search by name, category..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="w-full sm:w-48">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Rows per
                        page</label>
                    <div class="relative">
                        <select name="per_page"
                                class="block w-full appearance-none rounded-xl border border-slate-200 bg-white py-2.5 pl-4 pr-10 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                onchange="this.form.submit()">
                            @foreach ([10, 15, 25, 50, 100] as $size)
                                <option value="{{ $size }}"
                                        {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                    Show {{ $size }}
                                </option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <i data-lucide="chevron-down"
                               class="h-4 w-4 text-slate-400"></i>
                        </span>
                    </div>
                </div>

                <div class="w-full sm:w-auto">
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                        <i data-lucide="filter"
                           class="h-4 w-4"></i>
                        Filter Results
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr
                        class="border-b border-slate-100 bg-slate-50/50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4">SN</th>
                        <th class="px-6 py-4">Service Details</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($services as $service)
                        <tr class="transition-colors hover:bg-slate-50/50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-500">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-800">{{ $service->name }}</span>
                                    <span class="text-xs font-medium text-slate-500">{{ $service->category }}</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                      class="inline-flex items-center rounded-lg bg-emerald-50 px-2.5 py-1 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    ₦{{ number_format($service->amount, 2) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($service->status === 'enabled')
                                    <span
                                          class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                        {{ ucfirst($service->status) }}
                                    </span>
                                @else
                                    <span
                                          class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                        Disabled
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('admin.services.edit', $service->id) }}"
                                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-indigo-50 hover:text-indigo-600">
                                    <i data-lucide="edit-3"
                                       class="h-4 w-4"></i>
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-4 rounded-full bg-slate-100 p-3">
                                        <i data-lucide="search-X"
                                           class="h-6 w-6 text-slate-400"></i>
                                    </div>
                                    <p class="text-sm font-medium">No services found matching your criteria.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($services->hasPages())
            <div class="border-t border-slate-100 bg-white p-6">
                {{ $services->links('pagination::tailwind') }}
            </div>
        @endif
    </div>

@endsection

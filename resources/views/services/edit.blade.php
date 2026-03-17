@extends('layouts.dashboard')

@section('title', 'Modify Service')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-heading text-2xl font-bold text-indigo-950">Modify Service</h2>
            <p class="mt-1 text-sm text-slate-500">Update configuration, pricing, and status for <span
                      class="font-bold text-slate-700">{{ $service->name }}</span></p>
        </div>
        <a href="{{ route('admin.services.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-600 shadow-sm transition-all hover:bg-slate-50 hover:text-indigo-600">
            <i data-lucide="arrow-left"
               class="h-4 w-4"></i>
            Back to Services
        </a>
    </div>

    @include('common.message')

    <div
         class="max-w-4xl overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="border-b border-slate-100 bg-slate-50/50 p-6 sm:p-8">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                    <i data-lucide="settings-2"
                       class="h-6 w-6"></i>
                </div>
                <div>
                    <h3 class="font-heading text-lg font-bold text-slate-800">Service Configuration</h3>
                    <p class="text-xs font-medium text-slate-500">Service Code: <span
                              class="badge rounded-md border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-indigo-600">{{ $service->service_code }}</span>
                    </p>
                </div>
            </div>
        </div>

        <form method="POST"
              action="{{ route('admin.services.update', $service->id) }}"
              class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="mb-6 grid grid-cols-1 gap-6 border-0 md:grid-cols-2">
                <!-- Service Name (Disabled) -->
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Service Name</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i data-lucide="tag"
                               class="h-5 w-5 text-slate-400"></i>
                        </span>
                        <input type="text"
                               disabled
                               name="name"
                               class="block w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 py-3 pl-10 pr-4 text-sm font-medium text-slate-500"
                               value="{{ $service->name }}">
                    </div>
                </div>

                <!-- Amount -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Pricing Amount (₦)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="font-bold text-slate-400">₦</span>
                        </span>
                        <input type="number"
                               name="amount"
                               required
                               class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                               value="{{ $service->amount }}">
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Operational Status</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i data-lucide="activity"
                               class="h-5 w-5 text-slate-400"></i>
                        </span>
                        <select name="status"
                                required
                                class="block w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-10 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="enabled"
                                    {{ $service->status == 'enabled' ? 'selected' : '' }}>Enabled</option>
                            <option value="disabled"
                                    {{ $service->status == 'disabled' ? 'selected' : '' }}>Disabled</option>
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <i data-lucide="chevron-down"
                               class="h-4 w-4 text-slate-400"></i>
                        </span>
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea name="description"
                              rows="4"
                              class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ $service->description }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-6">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white shadow-md shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                    <i data-lucide="save"
                       class="h-5 w-5"></i>
                    Save Configuration
                </button>
            </div>
        </form>
    </div>

@endsection

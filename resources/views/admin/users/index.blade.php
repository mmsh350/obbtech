@extends('layouts.dashboard')

@section('title', 'User Management')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-heading text-2xl font-bold text-indigo-950">User Management</h2>
            <p class="mt-1 text-sm text-slate-500">Monitor activity, manage roles, and review accounts</p>
        </div>
    </div>

    @include('common.message')

    <!-- Statistics Cards -->
    <div class="mb-8 grid border-0 grid-cols-1 gap-6 md:grid-cols-3">
        <!-- Total Users -->
        <div
            class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div
                class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-indigo-50 blur-2xl transition-all group-hover:bg-indigo-100">
            </div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-slate-500">Total Users</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800">{{ number_format($allUsers) }}</h3>
                    <span
                        class="mt-2 inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">All
                        Accounts</span>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <i data-lucide="users" class="h-7 w-7"></i>
                </div>
            </div>
        </div>

        <!-- Active Users -->
        <div
            class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div
                class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-emerald-50 blur-2xl transition-all group-hover:bg-emerald-100">
            </div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-slate-500">Active Users</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800">{{ number_format($active) }}</h3>
                    <span
                        class="mt-2 inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-600">Currently
                        Active</span>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="user-check" class="h-7 w-7"></i>
                </div>
            </div>
        </div>

        <!-- Inactive Users -->
        <div
            class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div
                class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-rose-50 blur-2xl transition-all group-hover:bg-rose-100">
            </div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-slate-500">Inactive Users</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800">{{ number_format($notActive) }}</h3>
                    <span
                        class="mt-2 inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-600">Suspended
                        / Draft</span>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                    <i data-lucide="user-x" class="h-7 w-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Users List Component -->
    <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <!-- Header & Filters -->
        <div class="border-b border-slate-100 bg-slate-50/50 p-6 sm:p-8">
            <form method="GET" class="flex flex-col items-end gap-4 sm:flex-row">
                <div class="w-full flex-1">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Search
                        Users</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i data-lucide="search" class="h-4 w-4 text-slate-400"></i>
                        </span>
                        <input type="text" name="search"
                            class="block w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Search by name, email, phone..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="w-full sm:w-48">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Rows per
                        page</label>
                    <div class="relative">
                        <input type="number" name="per_page"
                            class="block w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-4 pr-10 text-sm transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            value="{{ request('per_page', 10) }}" placeholder="Per page">
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <i data-lucide="list" class="h-4 w-4 text-slate-400"></i>
                        </span>
                    </div>
                </div>

                <div class="w-full sm:w-auto">
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        Filter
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
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">User Details</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="transition-colors hover:bg-slate-50/50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-500">
                                #{{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-800">
                                        {!! $user->name
                                            ? e(trim("{$user->name}"))
                                            : '<span class="text-slate-400 italic text-sm"><i data-lucide="info" class="inline w-3 h-3 mr-1"></i>Missing Name</span>' !!}
                                    </span>
                                    <span class="mb-1 text-xs font-medium text-slate-500">{{ $user->email }}</span>
                                    <span class="text-xs font-medium text-slate-400">
                                        {!! $user->phone_number
                                            ? e($user->phone_number)
                                            : '<span class="italic"><i data-lucide="phone-missed" class="inline w-3 h-3 mr-1"></i>No Phone</span>' !!}
                                    </span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-lg border border-indigo-100 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                    {{ ucwords($user->role) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($user->is_active)
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.user.show', $user) }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 transition-colors hover:bg-indigo-100"
                                        title="View">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </a>
                                    <a href="{{ route('admin.user.edit', $user) }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 transition-colors hover:bg-amber-100"
                                        title="Edit">
                                        <i data-lucide="edit" class="h-4 w-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.user.activate', $user) }}"
                                        class="m-0 inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="{{ $user->is_active ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }} inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors"
                                            title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i data-lucide="{{ $user->is_active ? 'user-x' : 'user-check' }}"
                                                class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-4 rounded-full bg-slate-100 p-3">
                                        <i data-lucide="users" class="h-6 w-6 text-slate-400"></i>
                                    </div>
                                    <p class="text-sm font-medium">No users found matching your search.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="border-t border-slate-100 bg-white p-6">
                {{ $users->links('pagination::tailwind') }}
            </div>
        @endif
    </div>

@endsection

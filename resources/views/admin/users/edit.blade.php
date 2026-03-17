@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('content')

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-heading text-2xl font-bold text-indigo-950">Edit User Profile</h2>
            <p class="mt-1 text-sm text-slate-500">Update account details, role, and wallet balance for <span
                      class="font-bold text-slate-700">{{ $user->name }}</span></p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-600 shadow-sm transition-all hover:bg-slate-50 hover:text-indigo-600">
            <i data-lucide="arrow-left"
               class="h-4 w-4"></i>
            Back to Users
        </a>
    </div>

    @include('common.message')

    <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <!-- Header Design -->
        <div class="relative h-32 bg-gradient-to-r from-indigo-500 to-indigo-700">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20">
            </div>
        </div>

        <form action="{{ route('admin.user.update', $user->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="px-6 pb-8 sm:px-10">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-10 md:flex-row">
                <!-- Left Sidebar Avatar -->
                <div class="-mt-16 flex flex-col items-center md:w-1/3">
                    <div
                         class="relative mb-6 h-40 w-40 overflow-hidden rounded-[2.5rem] border-8 border-white bg-white shadow-xl">
                        @if ($user->profile_pic)
                            <img src="data:image/jpeg;base64,{{ $user->profile_pic }}"
                                 alt="Profile Picture"
                                 class="h-full w-full object-cover">
                        @else
                            @php
                                $initials = collect(explode(' ', $user->name))
                                    ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                    ->join('');
                            @endphp
                            <div
                                 class="flex h-full w-full items-center justify-center bg-indigo-100 bg-gradient-to-br from-indigo-100 to-indigo-200 text-5xl font-bold text-indigo-600">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>
                    <div class="w-full rounded-2xl border border-slate-100 bg-slate-50 p-5 text-center">
                        <span
                              class="{{ $user->is_active ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-rose-600/10' }} mb-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset">
                            <span
                                  class="{{ $user->is_active ? 'bg-emerald-600' : 'bg-rose-600' }} h-1.5 w-1.5 rounded-full"></span>
                            {{ $user->is_active ? 'Active Account' : 'Inactive Account' }}
                        </span>
                        <h3 class="font-heading text-lg font-bold text-slate-800">{{ $user->name }}</h3>
                        <p class="mb-4 text-sm font-medium text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Right Content Edit Form -->
                <div class="flex-1 pt-6 md:pt-14">
                    <div class="mb-8">
                        <h3 class="font-heading mb-6 flex items-center gap-2 text-lg font-bold text-slate-800">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                                <i data-lucide="user"
                                   class="h-4 w-4"></i>
                            </div>
                            Base Information
                        </h3>

                        <div class="grid grid-cols-1 gap-6 border-0 md:grid-cols-2">
                            <!-- Full Name -->
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Full Name</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i data-lucide="user-circle"
                                           class="h-5 w-5 text-slate-400"></i>
                                    </span>
                                    <input type="text"
                                           name="name"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm transition-colors hover:bg-white focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                           value="{{ old('name', $user->name) }}">
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Email Address</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i data-lucide="mail"
                                           class="h-5 w-5 text-slate-400"></i>
                                    </span>
                                    <input type="email"
                                           name="email"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm transition-colors hover:bg-white focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                           value="{{ old('email', $user->email) }}">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Phone Number</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i data-lucide="phone"
                                           class="h-5 w-5 text-slate-400"></i>
                                    </span>
                                    <input type="text"
                                           name="phone_number"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm transition-colors hover:bg-white focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                           value="{{ old('phone_number', $user->phone_number) }}">
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Access Role</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i data-lucide="shield"
                                           class="h-5 w-5 text-slate-400"></i>
                                    </span>
                                    <select name="role"
                                            class="block w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-10 text-sm transition-colors hover:bg-white focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                        <option value="admin"
                                                {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                                        <option value="user"
                                                {{ $user->role == 'user' ? 'selected' : '' }}>Standard User</option>
                                    </select>
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <i data-lucide="chevron-down"
                                           class="h-4 w-4 text-slate-400"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="font-heading mb-6 flex items-center gap-2 text-lg font-bold text-slate-800">
                            <div
                                 class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                                <i data-lucide="wallet"
                                   class="h-4 w-4"></i>
                            </div>
                            Wallet & Rewards
                        </h3>

                        <div
                             class="grid grid-cols-1 gap-6 rounded-2xl border border-slate-100 bg-slate-50 p-6 md:grid-cols-2">
                            <!-- Top Up Amount -->
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Fund Wallet <span class="ml-1 text-xs font-normal text-slate-400">(Curr:
                                        ₦{{ number_format(optional($user->wallet)->balance, 2) }})</span>
                                </label>
                                <div class="relative">
                                    <span
                                          class="absolute inset-y-0 left-0 flex items-center pl-3 font-bold text-slate-400">₦</span>
                                    <input type="number"
                                           step="0.01"
                                           name="wallet_balance"
                                           class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm transition-colors focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500"
                                           placeholder="Amount..."
                                           value="">
                                </div>
                            </div>

                            <!-- Top Up Type -->
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Funding Operation</label>
                                <div class="relative">
                                    <select name="topup_type"
                                            class="block w-full appearance-none rounded-xl border border-slate-200 bg-white px-4 py-3 pr-10 text-sm transition-colors focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                        <option value=""
                                                selected>No Change</option>
                                        <option value="1">Credit (+) - Add Balance</option>
                                        <option value="2">Debit (-) - Deduct Balance</option>
                                    </select>
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <i data-lucide="chevron-down"
                                           class="h-4 w-4 text-slate-400"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Referral Code -->
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Referral Code</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i data-lucide="split"
                                           class="h-5 w-5 text-slate-400"></i>
                                    </span>
                                    <input type="text"
                                           maxlength="6"
                                           name="referral_code"
                                           class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm transition-colors focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500"
                                           value="{{ old('referral_code', $user->referral_code) }}">
                                </div>
                            </div>

                            <!-- Referral Bonus -->
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Referral Bonus (₦)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i data-lucide="gift"
                                           class="h-5 w-5 text-slate-400"></i>
                                    </span>
                                    <input type="number"
                                           step="0.01"
                                           name="referral_bonus"
                                           class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm transition-colors focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500"
                                           value="{{ old('referral_bonus', $user->referral_bonus) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-6">
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-8 py-3 font-semibold text-white shadow-md shadow-indigo-200 transition-all hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                            <i data-lucide="save"
                               class="h-5 w-5"></i>
                            Update User Settings
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

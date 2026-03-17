<nav
    class="fixed left-0 right-0 top-0 z-50 border-b border-slate-100 bg-white/80 shadow-sm backdrop-blur-md transition-all duration-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            <!-- Left Side: Toggler & Logo -->
            <div class="flex items-center gap-4">
                <button type="button" @click="sidebarOpen = !sidebarOpen"
                    class="rounded-xl p-2 text-slate-500 transition-colors hover:bg-brand-vibrant/5 hover:text-brand-vibrant md:hidden">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <button type="button" @click="sidebarCollapsed = !sidebarCollapsed"
                    class="hidden rounded-xl p-2 text-slate-500 transition-colors hover:bg-brand-vibrant/5 hover:text-brand-vibrant md:flex">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <a href="{{ route('user.dashboard') }}" class="group flex items-center gap-3">
                    <div class="flex items-baseline tracking-tighter">
                        <span class="text-2xl font-black text-brand-deep group-hover:text-brand-vibrant transition-colors duration-500">OBB</span>
                        <span class="text-2xl font-light text-brand-vibrant group-hover:text-brand-deep transition-colors duration-500">Tech</span>
                    </div>
                </a>
            </div>

            <!-- Middle: Search Box (Desktop) -->
            <div class="group relative mx-8 hidden max-w-md flex-1 lg:flex">
                <div
                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition-colors group-focus-within:text-brand-vibrant">
                    <i data-lucide="search" class="h-5 w-5"></i>
                </div>
                <input type="text"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-2.5 pl-12 pr-4 text-sm font-medium outline-none transition-all placeholder:text-slate-400 focus:ring-4 focus:ring-brand-vibrant/5 focus:border-brand-vibrant"
                    placeholder="Search for services...">
            </div>

            <!-- Right Side: Profile & Actions -->
            <div class="flex items-center gap-3 sm:gap-6">
                <!-- Referral Code (Desktop) -->
                <div class="hidden items-center gap-2 rounded-xl border border-rose-100 bg-rose-50 px-4 py-2 md:flex">
                    <span class="text-xs font-bold uppercase tracking-widest text-rose-500">Referral</span>
                    <span
                        class="font-heading text-sm font-bold tracking-wider text-rose-700">{{ ucwords(auth()->user()->referral_code) }}</span>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ profileOpen: false }" @click.outside="profileOpen = false">
                    <div @click="profileOpen = !profileOpen"
                        class="relative flex cursor-pointer select-none items-center gap-3 rounded-full border border-slate-100 p-1.5 pr-3 transition-colors hover:border-slate-200 hover:bg-slate-50">
                        <div
                            class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-brand-vibrant/10 text-brand-vibrant shadow-sm">
                            @if (auth()->user()->profile_pic)
                                <img src="{{ 'data:image/jpeg;base64,' . auth()->user()->profile_pic }}" alt="Profile"
                                    class="h-full w-full object-cover" />
                            @else
                                <i data-lucide="user" class="h-5 w-5"></i>
                            @endif
                        </div>
                        <div class="hidden text-left sm:block">
                            <p class="text-sm font-bold leading-none text-slate-800">{{ auth()->user()->name }}</p>
                        </div>
                        <i data-lucide="chevron-down"
                            class="hidden h-4 w-4 text-slate-400 transition-transform duration-200 sm:block"
                            :class="{ 'rotate-180': profileOpen }"></i>
                    </div>

                    <!-- Dropdown Menu -->
                    <div x-show="profileOpen" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-48 origin-top-right rounded-2xl border border-slate-100 bg-white py-2 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                        x-cloak style="display: none;">
                        <div class="border-b border-slate-100 px-4 py-3 sm:hidden">
                            <p class="truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs font-medium text-slate-500">{{ auth()->user()->email }}</p>
                        </div>

                        <a href="{{ route('user.profile') }}"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant transition-colors">
                            <i data-lucide="user" class="h-4 w-4"></i>
                            Profile
                        </a>

                        <div class="my-1 border-t border-slate-100"></div>

                        <!-- Logout inside dropdown -->
                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>

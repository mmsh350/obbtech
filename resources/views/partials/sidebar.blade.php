<nav class="sidebar fixed bottom-0 left-0 top-20 z-40 transform overflow-y-auto border-r border-slate-100 bg-white px-4 py-6 transition-all duration-300"
    :class="{
        '-translate-x-full md:translate-x-0 w-64': !sidebarOpen && !sidebarCollapsed,
        'translate-x-0 w-64': sidebarOpen && !sidebarCollapsed,
        '-translate-x-full md:translate-x-0 md:w-20': sidebarCollapsed
    }"
    id="sidebar">
    <!-- User Profile Section -->
    <div class="group relative mb-8 flex flex-col items-center border-b border-slate-100 pb-8 transition-all duration-300"
        :class="{ 'opacity-0 h-0 overflow-hidden mb-0 pb-0 border-0': sidebarCollapsed }">
        <div
            class="relative mb-4 flex h-20 w-20 items-center justify-center overflow-hidden rounded-2xl border-4 border-slate-50 bg-slate-50 text-brand-vibrant shadow-sm transition-all duration-300">
            @if (auth()->user()->profile_pic)
                <img src="{{ 'data:image/jpeg;base64,' . auth()->user()->profile_pic }}"
                     alt="Profile Picture"
                    class="h-full w-full object-cover">
            @else
                <i data-lucide="user"
                   class="h-10 w-10"></i>
            @endif
            <div class="absolute bottom-0 right-0 h-4 w-4 rounded-full border-2 border-white bg-brand-accent animate-pulse"></div>
        </div>

        <div class="w-full text-center transition-all duration-300">
            <h5 class="truncate font-bold text-brand-deep">{{ auth()->user()->name }}</h5>
            <p class="truncate text-sm font-medium text-slate-400 font-outfit">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <!-- Navigation Area -->
    <ul class="space-y-1">
        <li class="mb-2 px-3 text-xs font-bold uppercase tracking-widest text-slate-400 transition-all duration-300"
            x-show="!sidebarCollapsed"
            x-transition>
            <span>Main Navigation</span>
        </li>

        <!-- Dashboard Category -->
        <li class="group">
            <a href="{{ route('user.dashboard') }}"
                class="{{ Route::is('user.dashboard') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Dashboard">
                <i data-lucide="layout-dashboard"
                    class="{{ Route::is('user.dashboard') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0 transition-colors"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Dashboard</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.wallet') }}"
                class="{{ Route::is('user.wallet') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Fund Wallet">
                <i data-lucide="wallet"
                    class="{{ Route::is('user.wallet') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Fund Wallet</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.profile') }}"
                class="{{ Route::is('user.profile') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Profile">
                <i data-lucide="user"
                    class="{{ Route::is('user.profile') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Profile</span>
            </a>
        </li>

        <!-- Services Section -->
        <li class="mb-2 mt-6 px-3 text-xs font-bold uppercase tracking-widest text-slate-400 transition-all duration-300"
            x-show="!sidebarCollapsed"
            x-transition>
            <span>Identity Services</span>
        </li>

        <li class="group">
            <a href="{{ route('user.verify-nin') }}"
                class="{{ Route::is('user.verify-nin') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Verify NIN">
                <i data-lucide="scan-line"
                    class="{{ Route::is('user.verify-nin') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Verify NIN</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.verify-bvn') }}"
                class="{{ Route::is('user.verify-bvn') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Verify BVN">
                <i data-lucide="fingerprint"
                    class="{{ Route::is('user.verify-bvn') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Verify BVN</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.bvn-phone-search') }}"
                class="{{ Route::is('user.bvn-phone-search') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="BVN Search">
                <i data-lucide="book-user"
                    class="{{ Route::is('user.bvn-phone-search') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">BVN Search</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.ipe') }}"
                class="{{ Route::is('user.ipe') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Instant IPE">
                <i data-lucide="zap"
                    class="{{ Route::is('user.ipe') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Instant IPE</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.nin-validation') }}"
                class="{{ Route::is('user.nin-validation') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="NIN Validation">
                <i data-lucide="check-square"
                    class="{{ Route::is('user.nin-validation') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">NIN Validation</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.verify-nin-phone') }}"
                class="{{ Route::is('user.verify-nin-phone') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Verify NIN PHONE">
                <i data-lucide="phone"
                    class="{{ Route::is('user.verify-nin-phone') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Verify NIN PHONE</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.verify-demo') }}"
                class="{{ Route::is('user.verify-demo') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="NIN Demographic">
                <i data-lucide="users"
                    class="{{ Route::is('user.verify-demo') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">NIN Demographic</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.personalize-nin') }}"
                class="{{ Route::is('user.personalize-nin') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="NIN Personalize">
                <i data-lucide="pen-tool"
                    class="{{ Route::is('user.personalize-nin') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">NIN Personalize</span>
            </a>
        </li>

        <li class="group">
            <a href="{{ route('user.support') }}"
                class="{{ Route::is('user.support') ? 'bg-brand-vibrant/10 text-brand-vibrant shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-vibrant shadow-none' }} relative flex items-center gap-3 rounded-2xl px-4 py-3 font-bold transition-all duration-300 group"
               :class="{ 'justify-center': sidebarCollapsed }"
               title="Support">
                <i data-lucide="life-buoy"
                    class="{{ Route::is('user.support') ? 'text-brand-vibrant' : 'text-slate-400 group-hover:text-brand-vibrant' }} h-5 w-5 flex-shrink-0"></i>
                <span x-show="!sidebarCollapsed"
                      class="whitespace-nowrap transition-all duration-300">Support</span>
            </a>
        </li>

        <!-- Admin Section -->
        @if (in_array(auth()->user()->role, ['admin', 'super admin']))
            <li class="mb-2 mt-6 px-3 text-xs font-bold uppercase tracking-widest text-slate-400 transition-all duration-300"
                x-show="!sidebarCollapsed"
                x-transition>
                <span>Administration</span>
            </li>

            <li x-data="{ open: false }"
                class="group"
                @click.outside="if (sidebarCollapsed) open = false">
                <button @click="open = !open"
                    class="relative flex w-full items-center rounded-2xl px-4 py-3 font-bold text-slate-600 outline-none transition-all duration-300 hover:bg-slate-50 hover:text-brand-vibrant group"
                    :class="{ 'justify-center': sidebarCollapsed, 'justify-between': !sidebarCollapsed, 'bg-slate-50 text-brand-vibrant shadow-sm': open }"
                    title="Manage">
                    <div class="flex items-center gap-3">
                        <i data-lucide="settings"
                            class="h-5 w-5 flex-shrink-0 text-slate-400 group-hover:text-brand-vibrant transition-colors"
                            :class="{ 'text-brand-vibrant': open }"></i>
                        <span x-show="!sidebarCollapsed"
                            class="whitespace-nowrap transition-all duration-300">Manage</span>
                    </div>
                    <i x-show="!sidebarCollapsed"
                       data-lucide="chevron-down"
                        class="h-4 w-4 text-slate-400 transition-transform duration-300"
                        :class="{ 'rotate-180': open, 'text-brand-vibrant': open }"></i>
                </button>

                <ul x-show="open"
                    x-collapse
                    x-cloak
                    class="space-y-1 py-2"
                    :class="{
                        'pl-11 pr-4': !
                            sidebarCollapsed,
                        'absolute left-20 bg-white border border-slate-100 shadow-xl rounded-xl w-48 py-2 z-50': sidebarCollapsed
                    }">
                    @if (in_array(auth()->user()->role, ['super admin']))
                        <li>
                            <a href="{{ route('admin.services.index') }}"
                                class="{{ Route::is('admin.services.index') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                                Services
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}"
                                class="{{ Route::is('admin.users.index') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                                Users
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('admin.nin.services.list') }}"
                            class="{{ Route::is('admin.nin.services.list') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                            NIN Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.bvn.services.list') }}"
                            class="{{ Route::is('admin.bvn.services.list') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                            BVN Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.ipe.services.list') }}"
                            class="{{ Route::is('admin.ipe.services.list') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                            IPE Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.transactions') }}"
                            class="{{ Route::is('admin.transactions') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                            Transactions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.site-settings.edit') }}"
                            class="{{ Route::is('site-settings.edit') ? 'text-brand-vibrant font-bold' : '' }} block py-2 text-sm font-medium text-slate-500 hover:text-brand-vibrant transition-colors">
                            Site Settings
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        <li class="group">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="relative flex w-full items-center gap-3 rounded-2xl px-4 py-3 font-medium text-red-500 outline-none transition-colors hover:bg-red-50 hover:text-red-600"
                    :class="{ 'justify-center': sidebarCollapsed }" title="Logout">
                    <i data-lucide="log-out" class="h-5 w-5 flex-shrink-0"></i>
                    <span x-show="!sidebarCollapsed"
                        class="whitespace-nowrap transition-all duration-300">Logout</span>
                </button>
            </form>
        </li>
        <!-- Bottom padding spacer -->
        <!-- Bottom padding spacer -->
        <li class="h-10"></li>
    </ul>
</nav>

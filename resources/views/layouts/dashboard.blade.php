<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', $settings->site_name ?? config('app.name'))</title>

    <!-- SEO & Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Scripts & Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor.bundle.base.css') }}">
    <!-- endinject -->

    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}">
    <!-- End plugin css for this page -->
    <link rel="shortcut icon" href="{{ asset('assets/images/' . ($settings->favicon ?? 'img/logo.png')) }}">
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <!-- endinject -->
    <link rel="stylesheet" href="{{ asset('assets/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        brand: {
                            deep: '#1e293b',
                            vibrant: '#3b82f6',
                            accent: '#10b981'
                        }
                    },
                    fontFamily: {
                        outfit: ['Outfit', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    @stack('styles')
    <style>
        /* Sidebar base styling */
        .sidebar {
            background-color: #082851;
            /* Your brand navy */
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            /* Matching your main font */
            padding-top: 7px;
            padding-bottom: 10px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-item {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            /* Subtle divider */
            margin: 0 10px;
        }

        .sidebar .nav-link {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            font-size: 15px;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            font-weight: 500;
            transition: all 0.2s ease;
            border-radius: 4px;
            margin: 2px 0;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-weight: 600;
            border-left: 3px solid #ffffff;
        }

        .sidebar .nav .nav-item .nav-link .menu-title {
            color: inherit;
        }

        .sidebar .menu-icon {
            margin-right: 12px;
            font-size: 18px;
            color: rgba(255, 255, 255, 0.8);
        }

        .sidebar .menu-title {
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* Sub-menu styling */
        .sidebar .sub-menu {
            display: none;
            padding-left: 1.5rem;
            background-color: rgba(8, 40, 81, 0.8);
            /* Darker navy */
            border-left: 2px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .sub-menu.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .sidebar .sub-menu .nav-link {
            padding: 12px 20px;
            font-size: 14px;
            text-transform: none;
            color: rgba(255, 255, 255, 0.8);
        }

        .sidebar .sub-menu .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Profile section */
        .sidebar-profile {
            background-color: rgba(0, 0, 0, 0.15);
            padding: 15px;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-profile-info {
            color: #ffffff;
        }

        .sidebar-profile-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .sidebar-profile-email small {
            opacity: 0.8;
            font-size: 0.85rem;
        }

        /* Collapsed state */
        .sidebar.collapsed .sidebar-profile-info,
        .sidebar.collapsed .sidebar-profile {
            display: none !important;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 15px 10px;
        }

        .sidebar.collapsed .menu-title {
            display: none;
        }

        .sidebar.collapsed .menu-icon {
            margin-right: 0;
            font-size: 20px;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Layout Offsets */
        .content-wrapper {
            padding-top: 5rem;
            /* 80px for the new tailwind navbar */
        }

        @media (min-width: 768px) {
            .main-panel {
                width: calc(100% - 16rem);
                margin-left: 16rem;
                /* 256px / 16rem (Tailwind sidebar width) */
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                padding-top: 5px;
            }

            .sidebar .nav-link {
                padding: 12px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body class="font-inter bg-[#fafafc] text-slate-800 antialiased" x-data="{ sidebarOpen: false, sidebarCollapsed: false }">
    <!-- Stylish Custom Loader -->
    <div id="loader" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white transition-opacity duration-500">
        <div class="flex flex-col items-center justify-center">
            <div class="relative w-24 h-24 mb-8">
                <!-- Outer Glow -->
                <div class="absolute inset-0 bg-brand-vibrant/20 blur-3xl rounded-full animate-pulse"></div>
                
                <!-- Main Core -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-2xl border-2 border-slate-50 flex items-center justify-center transform rotate-45 animate-[bounce_2s_infinite]">
                        <div class="w-6 h-6 bg-brand-vibrant rounded-lg animate-ping opacity-25"></div>
                        <div class="absolute w-4 h-4 bg-brand-vibrant rounded-md"></div>
                    </div>
                </div>

                <!-- Orbiting Rings -->
                <div class="absolute inset-0 border-4 border-brand-vibrant/10 rounded-full animate-[spin_3s_linear_infinite]">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-2 h-2 bg-brand-vibrant rounded-full shadow-[0_0_15px_rgba(59,130,246,0.8)]"></div>
                </div>
                
                <div class="absolute inset-3 border-2 border-brand-accent/20 rounded-full animate-[spin_2s_linear_infinite_reverse]">
                    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1.5 h-1.5 bg-brand-accent rounded-full shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                </div>
            </div>

            <!-- Brand Identity -->
            <div class="flex flex-col items-center space-y-3">
                <div class="flex items-baseline tracking-tighter scale-75">
                    <span class="text-3xl font-black text-brand-deep">OBB</span>
                    <span class="text-3xl font-light text-brand-vibrant">Tech</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="flex space-x-1">
                        <div class="w-1.5 h-1.5 bg-brand-vibrant rounded-full animate-bounce"></div>
                        <div class="w-1.5 h-1.5 bg-brand-vibrant rounded-full animate-bounce [animation-delay:-0.15s]"></div>
                        <div class="w-1.5 h-1.5 bg-brand-vibrant rounded-full animate-bounce [animation-delay:-0.3s]"></div>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em] font-heading">Securing Space</span>
                </div>
            </div>
        </div>
    </div>
    <div class="relative flex min-h-screen flex-col">
        @include('partials.navbar')

        <div class="flex flex-1 flex-row overflow-hidden pt-20"> <!-- 20 = 5rem / 80px for standard navbar height -->

            @include('partials.sidebar')

            <!-- Mobile Overlay -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
                class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm md:hidden" style="display: none;"></div>

            <!-- Main Panel Content Bound -->
            <div class="flex min-h-0 min-w-0 flex-1 transform flex-col transition-all duration-300"
                :class="{ 'md:ml-64': !sidebarCollapsed, 'md:ml-20': sidebarCollapsed }">

                <main class="flex-1 overflow-y-auto">
                    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                        @yield('content')
                    </div>
                </main>

                <div class="mx-auto mt-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                    @include('partials.footer')
                </div>
            </div>
        </div>
    </div>
    @stack('modals')

    <!-- plugins:js -->
    <script src="{{ asset('assets/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->

    <!-- Plugin js for this page -->
    <script src="{{ asset('assets/js/chart.umd.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-datepicker.min.js') }}"></script>
    <!-- End plugin js for this page -->

    <!-- inject:js -->
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('assets/js/template.js') }}"></script>
    <script src="{{ asset('assets/js/settings.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script>
        function toggleSubmenu(e, id) {
            e.preventDefault();
            const submenu = document.getElementById(id);
            submenu.classList.toggle('show');
        }
    </script>
    <!-- endinject -->

    <!-- Custom js for this page-->

    @stack('scripts')
    <script>
        // Initialize Lucide Icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Loader removal
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            if (loader) {
                setTimeout(() => {
                    loader.style.opacity = '0';
                    setTimeout(() => {
                        loader.style.display = 'none';
                    }, 500);
                }, 1000); // 1s delay for smooth feel
            }
        });
    </script>
</body>

</html>

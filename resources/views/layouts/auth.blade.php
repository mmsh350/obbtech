<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'OBBTech') | Identity & Verification</title>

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

    <link rel="shortcut icon" href="{{ asset('assets/images/img/logo.png') }}">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        brand: {
                            deep: '#1e293b',
                            vibrant: '#3b82f6', // Professional blue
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

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        #loader-wrapper {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease-out;
        }

        .auth-gradient {
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.1), transparent),
                radial-gradient(circle at bottom left, rgba(16, 185, 129, 0.05), transparent);
        }
    </style>
    @stack('styles')
</head>

<body class="auth-gradient overflow-x-hidden antialiased">
    <!-- Loader -->
    <!-- Stylish Custom Loader -->
    <div id="loader-wrapper" class="bg-white">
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

    <div class="flex min-h-screen flex-col">
        @yield('content')
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Loader removal
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader-wrapper');
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }, 1500); 
        });
    </script>
    @stack('scripts')
</body>

</html>
